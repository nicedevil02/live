package ir.talalive.tv_legacy;

import android.content.Context;
import android.graphics.Bitmap;
import android.graphics.BitmapFactory;
import android.os.Build;
import java.io.BufferedReader;
import java.io.ByteArrayOutputStream;
import java.io.InputStream;
import java.io.InputStreamReader;
import java.io.OutputStream;
import java.net.HttpURLConnection;
import java.net.URL;
import java.net.URLEncoder;
import org.json.JSONObject;

public final class ApiClient {
    public static final String BASE_URL = "https://talalive.ir";
    private static final String USER_AGENT = "TalaLiveTV-Legacy/1.0.0";

    public static final class SnapshotResp {
        public static final int STATUS_OK = 200;
        public static final int STATUS_EXPIRED = 402;
        public static final int STATUS_UNAPPROVED = 403;
        public static final int STATUS_OFFLINE_CACHE = -2;
        public static final int STATUS_ERROR = -1;

        public final int status;
        public final JSONObject data;
        public final String message;

        public SnapshotResp(int status, JSONObject data, String message) {
            this.status = status;
            this.data = data;
            this.message = message;
        }
    }

    private static final class HttpResult {
        final int code;
        final String body;
        HttpResult(int code, String body) {
            this.code = code;
            this.body = body;
        }
    }

    private ApiClient() {}

    public static JSONObject createPairingSession(Context ctx) {
        try {
            HttpResult res = request(ctx, BASE_URL + "/api/tv/register-session", "POST", "{}", 10000);
            if (res.code >= 200 && res.code < 300) {
                return new JSONObject(res.body);
            }
        } catch (Throwable ignored) {}
        return null;
    }

    public static JSONObject checkPairingStatus(Context ctx, String sessionCode) {
        try {
            String url = BASE_URL + "/api/tv/check/" + URLEncoder.encode(sessionCode, "UTF-8");
            HttpResult res = request(ctx, url, "GET", null, 8000);
            if (res.code >= 200 && res.code < 300) {
                return new JSONObject(res.body);
            }
        } catch (Throwable ignored) {}
        return null;
    }

    public static SnapshotResp fetchSnapshot(Context ctx, String username) {
        try {
            String url = BASE_URL + "/api/display/snapshot/" + URLEncoder.encode(username, "UTF-8")
                + "?t=" + System.currentTimeMillis();
            HttpResult res = request(ctx, url, "GET", null, 10000);
            if (res.code == 402) {
                return new SnapshotResp(
                    SnapshotResp.STATUS_EXPIRED,
                    null,
                    extractMessage(res.body, "اعتبار اشتراک تابلوی این گالری به پایان رسیده است. لطفاً جهت تمدید به پنل مدیریت مراجعه فرمایید.")
                );
            }
            if (res.code == 403) {
                return new SnapshotResp(
                    SnapshotResp.STATUS_UNAPPROVED,
                    null,
                    extractMessage(res.body, "حساب کاربری این گالری در انتظار تایید مدیریت است.")
                );
            }
            if (res.code == 200 && res.body != null && res.body.length() > 2) {
                JSONObject obj = new JSONObject(res.body);
                Prefs.saveLastSnapshot(ctx, res.body);
                return new SnapshotResp(SnapshotResp.STATUS_OK, obj, null);
            }
        } catch (Throwable ignored) {}

        // Offline cache is used only on network/server errors, never on 402/403.
        String cached = Prefs.getLastSnapshot(ctx);
        if (cached != null && cached.length() > 2) {
            try {
                JSONObject obj = new JSONObject(cached);
                obj.put("isStale", true);
                return new SnapshotResp(SnapshotResp.STATUS_OFFLINE_CACHE, obj, null);
            } catch (Throwable ignored) {}
        }
        return new SnapshotResp(SnapshotResp.STATUS_ERROR, null, "خطا در برقراری ارتباط با سرور طلالایو.");
    }

    public static JSONObject fetchChartSeries(Context ctx, String username, String symbol, String range) {
        try {
            String url = BASE_URL + "/api/display/chart/"
                + URLEncoder.encode(username, "UTF-8") + "/"
                + URLEncoder.encode(symbol, "UTF-8")
                + "?range=" + URLEncoder.encode(range, "UTF-8");
            HttpResult res = request(ctx, url, "GET", null, 10000);
            if (res.code == 200) {
                return new JSONObject(res.body);
            }
        } catch (Throwable ignored) {}
        return null;
    }

    public static JSONObject sendHeartbeat(Context ctx) {
        String token = Prefs.getToken(ctx);
        if (token.length() == 0) return null;
        try {
            JSONObject body = new JSONObject();
            body.put("device_token", token);
            body.put("app_version", "1.0.0-legacy");
            body.put("app_version_code", 1);
            body.put("android_release", Build.VERSION.RELEASE == null ? "unknown" : Build.VERSION.RELEASE);
            body.put("webview_version", "legacy-native");
            body.put("render_mode", "legacy-native");
            body.put("fallback_reason", "legacy_sdk_" + Build.VERSION.SDK_INT);

            HttpResult res = request(ctx, BASE_URL + "/api/tv/heartbeat", "POST", body.toString(), 8000);
            if (res.code >= 200 && res.code < 500 && res.body != null && res.body.length() > 2) {
                return new JSONObject(res.body);
            }
        } catch (Throwable ignored) {}
        return null;
    }

    public static Bitmap fetchBitmap(Context ctx, String rawUrl, int maxDim) {
        HttpURLConnection conn = null;
        try {
            String fullUrl = rawUrl.startsWith("/") ? (BASE_URL + rawUrl) : rawUrl;
            URL url = new URL(fullUrl);
            conn = (HttpURLConnection) url.openConnection();
            SslHelper.apply(conn, ctx);
            conn.setConnectTimeout(8000);
            conn.setReadTimeout(10000);
            conn.setRequestProperty("User-Agent", USER_AGENT);
            conn.connect();
            if (conn.getResponseCode() != 200) return null;

            InputStream is = conn.getInputStream();
            ByteArrayOutputStream bos = new ByteArrayOutputStream();
            byte[] buf = new byte[4096];
            int n;
            int total = 0;
            while ((n = is.read(buf)) != -1) {
                total += n;
                if (total > 3 * 1024 * 1024) break;
                bos.write(buf, 0, n);
            }
            is.close();
            byte[] data = bos.toByteArray();

            BitmapFactory.Options bounds = new BitmapFactory.Options();
            bounds.inJustDecodeBounds = true;
            BitmapFactory.decodeByteArray(data, 0, data.length, bounds);

            int sample = 1;
            int max = Math.max(bounds.outWidth, bounds.outHeight);
            while (max / sample > maxDim) {
                sample *= 2;
            }

            BitmapFactory.Options opts = new BitmapFactory.Options();
            opts.inSampleSize = sample;
            opts.inPreferredConfig = Bitmap.Config.RGB_565;
            return BitmapFactory.decodeByteArray(data, 0, data.length, opts);
        } catch (Throwable ignored) {
            return null;
        } finally {
            if (conn != null) conn.disconnect();
        }
    }

    private static String extractMessage(String body, String fallback) {
        try {
            JSONObject obj = new JSONObject(body);
            String m = obj.optString("message", "").trim();
            if (m.length() > 0) return m;
        } catch (Throwable ignored) {}
        return fallback;
    }

    private static HttpResult request(Context ctx, String urlStr, String method, String jsonBody, int timeoutMs) throws Exception {
        HttpURLConnection conn = null;
        try {
            URL url = new URL(urlStr);
            conn = (HttpURLConnection) url.openConnection();
            SslHelper.apply(conn, ctx);
            conn.setRequestMethod(method);
            conn.setConnectTimeout(timeoutMs);
            conn.setReadTimeout(timeoutMs);
            conn.setUseCaches(false);
            conn.setRequestProperty("Accept", "application/json");
            conn.setRequestProperty("Cache-Control", "no-cache");
            conn.setRequestProperty("User-Agent", USER_AGENT);
            if (jsonBody != null) {
                conn.setDoOutput(true);
                conn.setRequestProperty("Content-Type", "application/json; charset=UTF-8");
                byte[] bytes = jsonBody.getBytes("UTF-8");
                OutputStream os = conn.getOutputStream();
                os.write(bytes);
                os.flush();
                os.close();
            }
            int code = conn.getResponseCode();
            InputStream stream = (code >= 200 && code < 400) ? conn.getInputStream() : conn.getErrorStream();
            if (stream == null) return new HttpResult(code, "");
            BufferedReader reader = new BufferedReader(new InputStreamReader(stream, "UTF-8"));
            StringBuilder sb = new StringBuilder();
            String line;
            while ((line = reader.readLine()) != null) {
                sb.append(line).append('\n');
            }
            reader.close();
            return new HttpResult(code, sb.toString());
        } finally {
            if (conn != null) conn.disconnect();
        }
    }
}
