package ir.talalive.tv_legacy;

import java.text.DecimalFormat;
import java.text.DecimalFormatSymbols;
import java.util.Calendar;
import java.util.Locale;
import java.util.TimeZone;

public final class PersianFmt {
    private static final char[] FA_DIGITS = {'۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'};
    private static final String[] J_MONTHS = {
        "فروردین", "اردیبهشت", "خرداد", "تیر", "مرداد", "شهریور",
        "مهر", "آبان", "آذر", "دی", "بهمن", "اسفند"
    };
    private static final String[] WEEKDAYS = {
        "یکشنبه", "دوشنبه", "سه‌شنبه", "چهارشنبه", "پنجشنبه", "جمعه", "شنبه"
    };

    private PersianFmt() {}

    public static String toFa(String s) {
        if (s == null) return "";
        StringBuilder sb = new StringBuilder(s.length());
        for (int i = 0; i < s.length(); i++) {
            char c = s.charAt(i);
            if (c >= '0' && c <= '9') {
                sb.append(FA_DIGITS[c - '0']);
            } else {
                sb.append(c);
            }
        }
        return sb.toString();
    }

    public static String formatNumber(double val, int decimals) {
        DecimalFormatSymbols sym = new DecimalFormatSymbols(Locale.US);
        sym.setGroupingSeparator(',');
        sym.setDecimalSeparator('/');
        String pattern = decimals <= 0 ? "#,##0" : (decimals == 1 ? "#,##0.0" : "#,##0.00");
        DecimalFormat df = new DecimalFormat(pattern, sym);
        return toFa(df.format(val));
    }

    public static String formatPrice(String raw, String symbol) {
        if (raw == null || raw.trim().length() == 0) return "۰";
        double val = parseDouble(raw);
        int dec = isDecimalSymbol(symbol) ? 2 : 0;
        return formatNumber(val, dec);
    }

    public static boolean isDecimalSymbol(String symbol) {
        return "ounce".equals(symbol) || "bitcoin".equals(symbol)
            || "oil_brent".equals(symbol) || "silver_ounce".equals(symbol);
    }

    public static double parseDouble(String raw) {
        if (raw == null) return 0;
        String s = raw.trim().replace(",", "").replace(" ", "");
        if (s.length() == 0) return 0;
        try {
            return Double.parseDouble(s);
        } catch (Exception e) {
            return 0;
        }
    }

    public static String formatSignedPct(double val) {
        String sign = val > 0.0001 ? "+" : (val < -0.0001 ? "-" : "");
        return toFa(sign + formatNumber(Math.abs(val), 2) + "%");
    }

    public static String formatSignedNum(double val, int decimals) {
        String sign = val > 0.0001 ? "+" : (val < -0.0001 ? "-" : "");
        return toFa(sign + formatNumber(Math.abs(val), decimals));
    }

    public static String tehranClockNow() {
        Calendar cal = Calendar.getInstance(TimeZone.getTimeZone("Asia/Tehran"));
        int h = cal.get(Calendar.HOUR_OF_DAY);
        int m = cal.get(Calendar.MINUTE);
        int s = cal.get(Calendar.SECOND);
        return toFa(String.format(Locale.US, "%02d:%02d:%02d", h, m, s));
    }

    public static int tehranMinutesNow() {
        Calendar cal = Calendar.getInstance(TimeZone.getTimeZone("Asia/Tehran"));
        return cal.get(Calendar.HOUR_OF_DAY) * 60 + cal.get(Calendar.MINUTE);
    }

    public static String tehranJalaliDateNow() {
        Calendar cal = Calendar.getInstance(TimeZone.getTimeZone("Asia/Tehran"));
        int gy = cal.get(Calendar.YEAR);
        int gm = cal.get(Calendar.MONTH) + 1;
        int gd = cal.get(Calendar.DAY_OF_MONTH);
        int dow = cal.get(Calendar.DAY_OF_WEEK); // 1=Sun .. 7=Sat
        int[] j = gregorianToJalali(gy, gm, gd);
        String wd = (dow >= 1 && dow <= 7) ? WEEKDAYS[dow - 1] : "";
        String mName = (j[1] >= 1 && j[1] <= 12) ? J_MONTHS[j[1] - 1] : "";
        return wd + " " + toFa(String.valueOf(j[2])) + " " + mName + " " + toFa(String.valueOf(j[0]));
    }

    public static int[] gregorianToJalali(int gy, int gm, int gd) {
        int[] gdm = {0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334};
        int gy2 = (gm > 2) ? (gy + 1) : gy;
        int days = 355666 + (365 * gy) + ((gy2 + 3) / 4) - ((gy2 + 99) / 100) + ((gy2 + 399) / 400) + gd + gdm[gm - 1];
        int jy = -1595 + (33 * (days / 12053));
        days %= 12053;
        jy += 4 * (days / 1461);
        days %= 1461;
        if (days > 365) {
            jy += (days - 1) / 365;
            days = (days - 1) % 365;
        }
        int jm;
        int jd;
        if (days < 186) {
            jm = 1 + (days / 31);
            jd = 1 + (days % 31);
        } else {
            jm = 7 + ((days - 186) / 30);
            jd = 1 + ((days - 186) % 30);
        }
        return new int[] {jy, jm, jd};
    }
}
