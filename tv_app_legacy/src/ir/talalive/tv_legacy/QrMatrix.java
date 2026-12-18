package ir.talalive.tv_legacy;

import android.graphics.Bitmap;
import android.graphics.Color;
import java.nio.charset.StandardCharsets;

/**
 * Minimal pure-Java ISO/IEC 18004 QR Code encoder (Byte mode, ECC level M, versions 1..6).
 * Supports payloads up to 106 UTF-8 bytes with zero external dependencies.
 */
public final class QrMatrix {
    // Total data codewords, ECC codewords per block, blocks count (group 1) for ECC level M, versions 1..6
    private static final int[] TOTAL_DATA_CW = {0, 16, 28, 44, 64, 86, 108};
    private static final int[] ECC_CW_PER_BLOCK = {0, 10, 16, 26, 18, 24, 16};
    private static final int[] NUM_BLOCKS = {0, 1, 1, 1, 2, 2, 4};
    private static final int[] DATA_CW_PER_BLOCK = {0, 16, 28, 44, 32, 43, 27};
    private static final int[] ALIGN_POS = {0, 0, 18, 22, 26, 30, 34};

    // Format info bits (ECC level M = 00) precomputed with BCH(15,5) + mask 101010000010010 for masks 0..7
    private static final int[] FORMAT_BITS_M = {
        0x5412, 0x5125, 0x5E7C, 0x5B4B, 0x45F9, 0x40CE, 0x4F97, 0x4AA0
    };

    private static final int[] GF_EXP = new int[512];
    private static final int[] GF_LOG = new int[256];

    static {
        int x = 1;
        for (int i = 0; i < 255; i++) {
            GF_EXP[i] = x;
            GF_LOG[x] = i;
            x <<= 1;
            if ((x & 0x100) != 0) {
                x ^= 0x11D;
            }
        }
        for (int i = 255; i < 512; i++) {
            GF_EXP[i] = GF_EXP[i - 255];
        }
    }

    private QrMatrix() {}

    public static Bitmap encodeToBitmap(String text, int targetPx) {
        boolean[][] modules = encode(text);
        int size = modules.length;
        int quiet = 4;
        int full = size + quiet * 2;
        int scale = Math.max(1, targetPx / full);
        int bmpSize = full * scale;
        int[] pixels = new int[bmpSize * bmpSize];
        for (int i = 0; i < pixels.length; i++) {
            pixels[i] = Color.WHITE;
        }
        for (int y = 0; y < size; y++) {
            for (int x = 0; x < size; x++) {
                if (modules[y][x]) {
                    int py0 = (y + quiet) * scale;
                    int px0 = (x + quiet) * scale;
                    for (int dy = 0; dy < scale; dy++) {
                        int rowOffset = (py0 + dy) * bmpSize + px0;
                        for (int dx = 0; dx < scale; dx++) {
                            pixels[rowOffset + dx] = Color.BLACK;
                        }
                    }
                }
            }
        }
        Bitmap bmp = Bitmap.createBitmap(bmpSize, bmpSize, Bitmap.Config.RGB_565);
        bmp.setPixels(pixels, 0, bmpSize, 0, 0, bmpSize, bmpSize);
        return bmp;
    }

    public static boolean[][] encode(String text) {
        byte[] raw = text.getBytes(StandardCharsets.UTF_8);
        int version = pickVersion(raw.length);
        int dataCap = TOTAL_DATA_CW[version];
        byte[] data = buildDataCodewords(raw, dataCap);
        byte[] allCodewords = interleaveWithEcc(data, version);

        int size = version * 4 + 17;
        boolean[][] best = null;
        int bestPenalty = Integer.MAX_VALUE;

        for (int mask = 0; mask < 8; mask++) {
            boolean[][] m = new boolean[size][size];
            boolean[][] fn = new boolean[size][size];
            placeFunctionPatterns(m, fn, version, size);
            placeDataBits(m, fn, allCodewords, size, mask);
            placeFormatBits(m, fn, size, mask);
            int penalty = computePenalty(m, size);
            if (penalty < bestPenalty) {
                bestPenalty = penalty;
                best = m;
            }
        }
        return best;
    }

    private static int pickVersion(int byteLen) {
        // Byte mode header: 4 bits mode + 8 bits length = 12 bits -> ceil((12 + 8*byteLen)/8) = byteLen + 2
        int needed = byteLen + 2;
        for (int v = 1; v <= 6; v++) {
            if (needed <= TOTAL_DATA_CW[v]) {
                return v;
            }
        }
        throw new IllegalArgumentException("QR payload too long: " + byteLen + " bytes");
    }

    private static byte[] buildDataCodewords(byte[] raw, int dataCap) {
        int totalBits = dataCap * 8;
        int[] bits = new int[totalBits];
        int pos = 0;
        pos = appendBits(bits, pos, 0x4, 4); // Byte mode
        pos = appendBits(bits, pos, raw.length, 8);
        for (byte b : raw) {
            pos = appendBits(bits, pos, b & 0xFF, 8);
        }
        int term = Math.min(4, totalBits - pos);
        pos = appendBits(bits, pos, 0, term);
        while ((pos & 7) != 0) {
            bits[pos++] = 0;
        }
        byte[] out = new byte[dataCap];
        int cwIdx = 0;
        for (int i = 0; i < pos && cwIdx < dataCap; i += 8) {
            int val = 0;
            for (int b = 0; b < 8; b++) {
                val = (val << 1) | bits[i + b];
            }
            out[cwIdx++] = (byte) val;
        }
        boolean padAlt = true;
        while (cwIdx < dataCap) {
            out[cwIdx++] = (byte) (padAlt ? 0xEC : 0x11);
            padAlt = !padAlt;
        }
        return out;
    }

    private static int appendBits(int[] bits, int pos, int val, int len) {
        for (int i = len - 1; i >= 0; i--) {
            bits[pos++] = (val >>> i) & 1;
        }
        return pos;
    }

    private static byte[] interleaveWithEcc(byte[] data, int version) {
        int blocks = NUM_BLOCKS[version];
        int dataPerBlock = DATA_CW_PER_BLOCK[version];
        int eccPerBlock = ECC_CW_PER_BLOCK[version];

        byte[][] dataBlocks = new byte[blocks][dataPerBlock];
        byte[][] eccBlocks = new byte[blocks][eccPerBlock];
        int[] gen = rsGenerator(eccPerBlock);

        for (int b = 0; b < blocks; b++) {
            System.arraycopy(data, b * dataPerBlock, dataBlocks[b], 0, dataPerBlock);
            eccBlocks[b] = rsRemainder(dataBlocks[b], gen, eccPerBlock);
        }

        byte[] out = new byte[blocks * (dataPerBlock + eccPerBlock)];
        int idx = 0;
        for (int i = 0; i < dataPerBlock; i++) {
            for (int b = 0; b < blocks; b++) {
                out[idx++] = dataBlocks[b][i];
            }
        }
        for (int i = 0; i < eccPerBlock; i++) {
            for (int b = 0; b < blocks; b++) {
                out[idx++] = eccBlocks[b][i];
            }
        }
        return out;
    }

    private static int[] rsGenerator(int degree) {
        int[] poly = new int[degree];
        poly[degree - 1] = 1;
        int root = 1;
        for (int i = 0; i < degree; i++) {
            for (int j = 0; j < degree; j++) {
                poly[j] = gfMul(poly[j], root);
                if (j + 1 < degree) {
                    poly[j] ^= poly[j + 1];
                }
            }
            root = gfMul(root, 2);
        }
        return poly;
    }

    private static byte[] rsRemainder(byte[] data, int[] gen, int degree) {
        int[] rem = new int[degree];
        for (byte raw : data) {
            int factor = (raw & 0xFF) ^ rem[0];
            System.arraycopy(rem, 1, rem, 0, degree - 1);
            rem[degree - 1] = 0;
            if (factor != 0) {
                for (int j = 0; j < degree; j++) {
                    rem[j] ^= gfMul(gen[j], factor);
                }
            }
        }
        byte[] out = new byte[degree];
        for (int i = 0; i < degree; i++) {
            out[i] = (byte) rem[i];
        }
        return out;
    }

    private static int gfMul(int a, int b) {
        if (a == 0 || b == 0) return 0;
        return GF_EXP[GF_LOG[a] + GF_LOG[b]];
    }

    private static void placeFunctionPatterns(boolean[][] m, boolean[][] fn, int version, int size) {
        placeFinder(m, fn, size, 0, 0);
        placeFinder(m, fn, size, size - 7, 0);
        placeFinder(m, fn, size, 0, size - 7);

        // Timing patterns
        for (int i = 8; i < size - 8; i++) {
            boolean dark = (i % 2 == 0);
            setFn(m, fn, i, 6, dark);
            setFn(m, fn, 6, i, dark);
        }

        // Alignment pattern (versions 2..6 each have a single non-overlapping one at (pos, pos))
        if (version >= 2) {
            int c = ALIGN_POS[version];
            for (int dy = -2; dy <= 2; dy++) {
                for (int dx = -2; dx <= 2; dx++) {
                    boolean dark = (Math.max(Math.abs(dx), Math.abs(dy)) != 1);
                    setFn(m, fn, c + dx, c + dy, dark);
                }
            }
        }

        // Dark module
        setFn(m, fn, 8, size - 8, true);

        // Reserve format info areas
        for (int i = 0; i <= 8; i++) {
            if (i != 6) {
                fn[8][i] = true;
                fn[i][8] = true;
            }
        }
        for (int i = 0; i < 8; i++) {
            fn[8][size - 1 - i] = true;
        }
        for (int i = 0; i < 7; i++) {
            fn[size - 1 - i][8] = true;
        }
    }

    private static void placeFinder(boolean[][] m, boolean[][] fn, int size, int x0, int y0) {
        for (int dy = -1; dy <= 7; dy++) {
            int y = y0 + dy;
            if (y < 0 || y >= size) continue;
            for (int dx = -1; dx <= 7; dx++) {
                int x = x0 + dx;
                if (x < 0 || x >= size) continue;
                boolean dark = false;
                if (dx >= 0 && dx <= 6 && dy >= 0 && dy <= 6) {
                    int dist = Math.max(Math.abs(dx - 3), Math.abs(dy - 3));
                    dark = (dist != 2);
                }
                setFn(m, fn, x, y, dark);
            }
        }
    }

    private static void setFn(boolean[][] m, boolean[][] fn, int x, int y, boolean dark) {
        m[y][x] = dark;
        fn[y][x] = true;
    }

    private static void placeDataBits(boolean[][] m, boolean[][] fn, byte[] allCw, int size, int mask) {
        int bitIdx = 0;
        int totalBits = allCw.length * 8;
        int dir = -1;
        int x = size - 1;
        while (x > 0) {
            if (x == 6) x--; // Skip vertical timing pattern
            for (int step = 0; step < size; step++) {
                int y = (dir == -1) ? (size - 1 - step) : step;
                for (int colOffset = 0; colOffset < 2; colOffset++) {
                    int cx = x - colOffset;
                    if (!fn[y][cx]) {
                        boolean dark = false;
                        if (bitIdx < totalBits) {
                            dark = (((allCw[bitIdx >>> 3] & 0xFF) >>> (7 - (bitIdx & 7))) & 1) != 0;
                            bitIdx++;
                        }
                        if (shouldInvert(mask, cx, y)) {
                            dark = !dark;
                        }
                        m[y][cx] = dark;
                    }
                }
            }
            dir = -dir;
            x -= 2;
        }
    }

    private static boolean shouldInvert(int mask, int x, int y) {
        switch (mask) {
            case 0: return ((x + y) & 1) == 0;
            case 1: return (y & 1) == 0;
            case 2: return (x % 3) == 0;
            case 3: return ((x + y) % 3) == 0;
            case 4: return (((y / 2) + (x / 3)) & 1) == 0;
            case 5: return ((x * y) % 2) + ((x * y) % 3) == 0;
            case 6: return ((((x * y) % 2) + ((x * y) % 3)) & 1) == 0;
            case 7: return ((((x + y) % 2) + ((x * y) % 3)) & 1) == 0;
            default: return false;
        }
    }

    private static void placeFormatBits(boolean[][] m, boolean[][] fn, int size, int mask) {
        int bits = FORMAT_BITS_M[mask];
        // Around top-left finder
        for (int i = 0; i <= 5; i++) {
            m[i][8] = ((bits >>> i) & 1) != 0;
        }
        m[7][8] = ((bits >>> 6) & 1) != 0;
        m[8][8] = ((bits >>> 7) & 1) != 0;
        m[8][7] = ((bits >>> 8) & 1) != 0;
        for (int i = 9; i < 15; i++) {
            m[8][14 - i] = ((bits >>> i) & 1) != 0;
        }
        // Bottom-left and top-right copies
        for (int i = 0; i < 8; i++) {
            m[8][size - 1 - i] = ((bits >>> i) & 1) != 0;
        }
        for (int i = 8; i < 15; i++) {
            m[size - 15 + i][8] = ((bits >>> i) & 1) != 0;
        }
    }

    private static int computePenalty(boolean[][] m, int size) {
        int penalty = 0;
        // Rule 1: runs of same color >= 5 in rows and columns
        for (int y = 0; y < size; y++) {
            int run = 1;
            for (int x = 1; x < size; x++) {
                if (m[y][x] == m[y][x - 1]) {
                    run++;
                } else {
                    if (run >= 5) penalty += 3 + (run - 5);
                    run = 1;
                }
            }
            if (run >= 5) penalty += 3 + (run - 5);
        }
        for (int x = 0; x < size; x++) {
            int run = 1;
            for (int y = 1; y < size; y++) {
                if (m[y][x] == m[y - 1][x]) {
                    run++;
                } else {
                    if (run >= 5) penalty += 3 + (run - 5);
                    run = 1;
                }
            }
            if (run >= 5) penalty += 3 + (run - 5);
        }
        // Rule 2: 2x2 blocks of same color
        for (int y = 0; y < size - 1; y++) {
            for (int x = 0; x < size - 1; x++) {
                boolean c = m[y][x];
                if (c == m[y][x + 1] && c == m[y + 1][x] && c == m[y + 1][x + 1]) {
                    penalty += 3;
                }
            }
        }
        // Rule 4: dark ratio deviation from 50%
        int dark = 0;
        for (int y = 0; y < size; y++) {
            for (int x = 0; x < size; x++) {
                if (m[y][x]) dark++;
            }
        }
        int total = size * size;
        int pct = (dark * 100) / total;
        int diff = Math.abs(pct - 50) / 5;
        penalty += diff * 10;
        return penalty;
    }
}
