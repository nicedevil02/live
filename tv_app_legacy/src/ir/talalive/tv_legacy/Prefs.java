package ir.talalive.tv_legacy;

import android.content.Context;
import android.content.SharedPreferences;

public final class Prefs {
    private static final String NAME = "talalive_legacy_prefs";
    private static final String KEY_USERNAME = "username";
    private static final String KEY_TOKEN = "device_token";
    private static final String KEY_SNAPSHOT = "last_snapshot";
    private static final String KEY_ZOOM = "zoom_percent";
    private static final String KEY_AUTO_BOOT = "auto_boot";

    private Prefs() {}

    private static SharedPreferences get(Context ctx) {
        return ctx.getApplicationContext().getSharedPreferences(NAME, Context.MODE_PRIVATE);
    }

    public static String getUsername(Context ctx) {
        String v = get(ctx).getString(KEY_USERNAME, "");
        return v == null ? "" : v.trim();
    }

    public static String getToken(Context ctx) {
        String v = get(ctx).getString(KEY_TOKEN, "");
        return v == null ? "" : v.trim();
    }

    public static void savePairing(Context ctx, String username, String token) {
        SharedPreferences.Editor ed = get(ctx).edit().putString(KEY_USERNAME, username);
        if (token != null && token.trim().length() > 0) {
            ed.putString(KEY_TOKEN, token.trim());
        }
        ed.apply();
    }

    public static void clearPairing(Context ctx) {
        get(ctx).edit()
            .remove(KEY_USERNAME)
            .remove(KEY_TOKEN)
            .apply();
    }

    public static String getLastSnapshot(Context ctx) {
        return get(ctx).getString(KEY_SNAPSHOT, "");
    }

    public static void saveLastSnapshot(Context ctx, String json) {
        get(ctx).edit().putString(KEY_SNAPSHOT, json).apply();
    }

    public static int getZoomPercent(Context ctx) {
        return get(ctx).getInt(KEY_ZOOM, 100);
    }

    public static void setZoomPercent(Context ctx, int pct) {
        if (pct < 80) pct = 80;
        if (pct > 120) pct = 120;
        get(ctx).edit().putInt(KEY_ZOOM, pct).apply();
    }

    public static boolean isAutoBootEnabled(Context ctx) {
        return get(ctx).getBoolean(KEY_AUTO_BOOT, false);
    }

    public static void setAutoBootEnabled(Context ctx, boolean enabled) {
        get(ctx).edit().putBoolean(KEY_AUTO_BOOT, enabled).apply();
    }
}
