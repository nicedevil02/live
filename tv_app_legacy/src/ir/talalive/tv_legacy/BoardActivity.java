package ir.talalive.tv_legacy;

import android.app.Activity;
import android.app.AlertDialog;
import android.app.Dialog;
import android.content.DialogInterface;
import android.content.Intent;
import android.graphics.Bitmap;
import android.graphics.Color;
import android.graphics.Typeface;
import android.graphics.drawable.GradientDrawable;
import android.graphics.drawable.StateListDrawable;
import android.os.Bundle;
import android.os.Handler;
import android.os.Looper;
import android.text.TextUtils;
import android.util.TypedValue;
import android.view.Gravity;
import android.view.KeyEvent;
import android.view.View;
import android.view.ViewGroup;
import android.view.Window;
import android.view.WindowManager;
import android.widget.Button;
import android.widget.FrameLayout;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.ScrollView;
import android.widget.TextView;
import android.widget.Toast;
import java.util.ArrayList;
import java.util.Collections;
import java.util.Comparator;
import java.util.HashMap;
import java.util.List;
import java.util.Map;
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;
import org.json.JSONArray;
import org.json.JSONObject;

public class BoardActivity extends Activity {
    private static final String RENEW_URL = "https://talalive.ir/admin/subscription";
    private static final String ADMIN_URL = "https://talalive.ir/admin";

    private final Handler ui = new Handler(Looper.getMainLooper());
    private final ExecutorService bg = Executors.newFixedThreadPool(2);

    private Typeface fontRegular;
    private Typeface fontBold;

    private FrameLayout rootFrame;
    private LinearLayout boardRoot;
    private LinearLayout noticeOverlay;

    private TextView shopNameTv;
    private TextView cityTv;
    private TextView contactTv;
    private ImageView headerQrIv;
    private TextView clockTv;
    private TextView dateTv;
    private TextView statusPillTv;
    private TextView weatherTv;
    private TextView warningBannerTv;
    private Button settingsBtn;

    private LinearLayout pricesCol;
    private LinearLayout showcaseCol;
    private ImageView productIv;
    private TextView productBadgeTv;
    private TextView productTitleTv;
    private TextView productMetaTv;
    private TextView productPriceTv;
    private TextView emptyTitleTv;
    private TextView emptyBodyTv;
    private ImageView emptyQrIv;
    private LinearLayout productPanel;
    private LinearLayout emptyPanel;
    private TextView tickerTv;

    private TextView noticeBadgeTv;
    private TextView noticeTitleTv;
    private TextView noticeBodyTv;
    private TextView noticeUrlTv;
    private ImageView noticeQrIv;
    private Button noticeRecheckBtn;
    private Button noticeUnpairBtn;

    private String username = "";
    private volatile boolean destroyed = false;
    private boolean isOffline = false;
    private boolean isStale = false;
    private boolean isDarkTheme = true;
    private String activeThemeKey = "imperial-onyx";
    private String noticeMode = ""; // "", "expired", "unapproved"
    private String noticeMessage = "";

    private int refreshIntervalSec = 30;
    private int heartbeatIntervalSec = 30;
    private int sliderIntervalSec = 8;
    private int zoomPct = 100;
    private long lastBackPressMs = 0L;

    private JSONObject lastSnapshotObj;
    private final List<JSONObject> visibleRows = new ArrayList<JSONObject>();
    private final List<JSONObject> products = new ArrayList<JSONObject>();
    private int currentProductIdx = 0;
    private double gold18Numeric = 0;
    private boolean showWeight = true;
    private boolean showLabor = true;
    private boolean showProfit = true;
    private String lastHeaderQrData = "";
    private String lastNoticeQrData = "";
    private String lastProductImgUrl = "";

    private Bitmap headerQrBmp;
    private Bitmap emptyQrBmp;
    private Bitmap noticeQrBmp;
    private Bitmap currentProductBmp;

    private Dialog activeChartDialog;
    private Dialog activeSettingsDialog;

    private final class ThemePalette {
        final String bg;
        final String card;
        final String cardAlt;
        final String border;
        final String text;
        final String muted;
        final String accent;
        final String accentText;
        final String up;
        final String down;
        final boolean dark;

        ThemePalette(String bg, String card, String cardAlt, String border, String text, String muted,
                     String accent, String accentText, String up, String down, boolean dark) {
            this.bg = bg;
            this.card = card;
            this.cardAlt = cardAlt;
            this.border = border;
            this.text = text;
            this.muted = muted;
            this.accent = accent;
            this.accentText = accentText;
            this.up = up;
            this.down = down;
            this.dark = dark;
        }
    }

    private ThemePalette palette = new ThemePalette(
        "#020617", "#0F172A", "#162033", "#334155", "#F8FAFC", "#94A3B8",
        "#F59E0B", "#020617", "#10B981", "#F43F5E", true
    );

    private final Runnable clockTask = new Runnable() {
        @Override
        public void run() {
            if (destroyed) return;
            if (clockTv != null) {
                clockTv.setText(PersianFmt.tehranClockNow());
            }
            if (dateTv != null) {
                dateTv.setText(PersianFmt.tehranJalaliDateNow());
            }
            ui.postDelayed(this, 1000);
        }
    };

    private final Runnable refreshTask = new Runnable() {
        @Override
        public void run() {
            if (destroyed) return;
            fetchSnapshotAsync();
        }
    };

    private final Runnable heartbeatTask = new Runnable() {
        @Override
        public void run() {
            if (destroyed) return;
            sendHeartbeatAsync();
        }
    };

    private final Runnable sliderTask = new Runnable() {
        @Override
        public void run() {
            if (destroyed) return;
            if (products.size() > 1 && noticeMode.length() == 0) {
                currentProductIdx = (currentProductIdx + 1) % products.size();
                renderCurrentProduct();
            }
            ui.postDelayed(this, sliderIntervalSec * 1000L);
        }
    };

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        getWindow().addFlags(WindowManager.LayoutParams.FLAG_KEEP_SCREEN_ON);

        username = Prefs.getUsername(this);
        if (username.length() == 0) {
            goToPairing();
            return;
        }
        zoomPct = Prefs.getZoomPercent(this);

        fontRegular = loadFont("fonts/Vazirmatn-Regular.ttf", Typeface.NORMAL);
        fontBold = loadFont("fonts/Vazirmatn-Bold.ttf", Typeface.BOLD);

        setContentView(buildRootView());
        applyPalette();

        ui.post(clockTask);
        ui.postDelayed(heartbeatTask, 4000);
        ui.postDelayed(sliderTask, sliderIntervalSec * 1000L);
        fetchSnapshotAsync();
    }

    private void goToPairing() {
        Intent i = new Intent(this, PairingActivity.class);
        i.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
        startActivity(i);
        finish();
    }

    private Typeface loadFont(String path, int fallbackStyle) {
        try {
            return Typeface.createFromAsset(getAssets(), path);
        } catch (Throwable ignored) {
            return Typeface.defaultFromStyle(fallbackStyle);
        }
    }

    private float z(float sp) {
        return sp * (zoomPct / 100f);
    }

    private int dp(int v) {
        return Math.round(v * getResources().getDisplayMetrics().density);
    }

    private View buildRootView() {
        rootFrame = new FrameLayout(this);

        boardRoot = new LinearLayout(this);
        boardRoot.setOrientation(LinearLayout.VERTICAL);
        boardRoot.setPadding(dp(18), dp(12), dp(18), dp(10));

        // 1. Header
        LinearLayout header = new LinearLayout(this);
        header.setOrientation(LinearLayout.HORIZONTAL);
        header.setGravity(Gravity.CENTER_VERTICAL);
        header.setPadding(dp(14), dp(10), dp(14), dp(10));
        header.setTag("header");

        // Header Left: Weather + Settings
        LinearLayout headerLeft = new LinearLayout(this);
        headerLeft.setOrientation(LinearLayout.HORIZONTAL);
        headerLeft.setGravity(Gravity.LEFT | Gravity.CENTER_VERTICAL);

        settingsBtn = makeButton("تنظیمات", 12, false);
        settingsBtn.setPadding(dp(14), dp(8), dp(14), dp(8));
        settingsBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                showSettingsDialog();
            }
        });
        headerLeft.addView(settingsBtn, new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT));

        weatherTv = makeText("", z(13), true);
        weatherTv.setPadding(dp(12), dp(6), dp(12), dp(6));
        LinearLayout.LayoutParams wLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        wLp.leftMargin = dp(10);
        headerLeft.addView(weatherTv, wLp);

        header.addView(headerLeft, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 0.28f));

        // Header Center: Clock, Date, Status
        LinearLayout headerCenter = new LinearLayout(this);
        headerCenter.setOrientation(LinearLayout.VERTICAL);
        headerCenter.setGravity(Gravity.CENTER);

        LinearLayout clockRow = new LinearLayout(this);
        clockRow.setOrientation(LinearLayout.HORIZONTAL);
        clockRow.setGravity(Gravity.CENTER);

        clockTv = makeText(PersianFmt.tehranClockNow(), z(20), true);
        clockRow.addView(clockTv);

        statusPillTv = makeText("در حال اتصال", z(11), true);
        statusPillTv.setPadding(dp(10), dp(3), dp(10), dp(3));
        LinearLayout.LayoutParams spLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        spLp.leftMargin = dp(10);
        clockRow.addView(statusPillTv, spLp);

        headerCenter.addView(clockRow);

        dateTv = makeText(PersianFmt.tehranJalaliDateNow(), z(12), false);
        dateTv.setGravity(Gravity.CENTER);
        LinearLayout.LayoutParams dLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        dLp.topMargin = dp(2);
        headerCenter.addView(dateTv, dLp);

        header.addView(headerCenter, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 0.30f));

        // Header Right: Shop Identity + QR
        LinearLayout headerRight = new LinearLayout(this);
        headerRight.setOrientation(LinearLayout.HORIZONTAL);
        headerRight.setGravity(Gravity.RIGHT | Gravity.CENTER_VERTICAL);

        LinearLayout shopMeta = new LinearLayout(this);
        shopMeta.setOrientation(LinearLayout.VERTICAL);
        shopMeta.setGravity(Gravity.RIGHT);

        shopNameTv = makeText("طلالایو", z(20), true);
        shopNameTv.setSingleLine(true);
        shopNameTv.setEllipsize(TextUtils.TruncateAt.END);
        shopMeta.addView(shopNameTv);

        LinearLayout subRow = new LinearLayout(this);
        subRow.setOrientation(LinearLayout.HORIZONTAL);
        subRow.setGravity(Gravity.RIGHT);

        contactTv = makeText("", z(11), false);
        contactTv.setSingleLine(true);
        subRow.addView(contactTv);

        cityTv = makeText("", z(11), true);
        cityTv.setSingleLine(true);
        LinearLayout.LayoutParams cLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        cLp.leftMargin = dp(10);
        subRow.addView(cityTv, cLp);

        LinearLayout.LayoutParams subLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        subLp.topMargin = dp(2);
        shopMeta.addView(subRow, subLp);

        LinearLayout.LayoutParams smLp = new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f);
        smLp.rightMargin = dp(10);
        headerRight.addView(shopMeta, smLp);

        headerQrIv = new ImageView(this);
        headerQrIv.setBackgroundColor(Color.WHITE);
        headerQrIv.setPadding(dp(4), dp(4), dp(4), dp(4));
        headerRight.addView(headerQrIv, new LinearLayout.LayoutParams(dp(54), dp(54)));

        header.addView(headerRight, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 0.42f));

        boardRoot.addView(header, new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT));

        // 2. Pre-expiry warning banner
        warningBannerTv = makeText("", z(12), true);
        warningBannerTv.setGravity(Gravity.CENTER);
        warningBannerTv.setPadding(dp(12), dp(6), dp(12), dp(6));
        warningBannerTv.setVisibility(View.GONE);
        LinearLayout.LayoutParams warnLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        warnLp.topMargin = dp(8);
        boardRoot.addView(warningBannerTv, warnLp);

        // 3. Main Content: Left = Showcase, Right = Prices
        LinearLayout mainRow = new LinearLayout(this);
        mainRow.setOrientation(LinearLayout.HORIZONTAL);
        LinearLayout.LayoutParams mainLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, 0, 1f);
        mainLp.topMargin = dp(10);
        mainLp.bottomMargin = dp(8);

        showcaseCol = new LinearLayout(this);
        showcaseCol.setOrientation(LinearLayout.VERTICAL);
        showcaseCol.setPadding(dp(14), dp(14), dp(14), dp(14));
        showcaseCol.setTag("showcase");

        productPanel = new LinearLayout(this);
        productPanel.setOrientation(LinearLayout.VERTICAL);
        productPanel.setGravity(Gravity.CENTER_HORIZONTAL);

        FrameLayout imgBox = new FrameLayout(this);
        productIv = new ImageView(this);
        productIv.setScaleType(ImageView.ScaleType.CENTER_CROP);
        imgBox.addView(productIv, new FrameLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT));

        productBadgeTv = makeText("", z(11), true);
        productBadgeTv.setPadding(dp(10), dp(4), dp(10), dp(4));
        productBadgeTv.setVisibility(View.GONE);
        FrameLayout.LayoutParams pbLp = new FrameLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT, Gravity.TOP | Gravity.RIGHT);
        pbLp.setMargins(dp(10), dp(10), dp(10), dp(10));
        imgBox.addView(productBadgeTv, pbLp);

        productPanel.addView(imgBox, new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, 0, 1f));

        productTitleTv = makeText("", z(17), true);
        productTitleTv.setGravity(Gravity.RIGHT);
        productTitleTv.setMaxLines(2);
        productTitleTv.setEllipsize(TextUtils.TruncateAt.END);
        LinearLayout.LayoutParams ptLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        ptLp.topMargin = dp(10);
        productPanel.addView(productTitleTv, ptLp);

        productMetaTv = makeText("", z(12), false);
        productMetaTv.setGravity(Gravity.RIGHT);
        LinearLayout.LayoutParams pmLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        pmLp.topMargin = dp(4);
        productPanel.addView(productMetaTv, pmLp);

        productPriceTv = makeText("", z(20), true);
        productPriceTv.setGravity(Gravity.RIGHT);
        LinearLayout.LayoutParams ppLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        ppLp.topMargin = dp(6);
        productPanel.addView(productPriceTv, ppLp);

        showcaseCol.addView(productPanel, new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT));

        emptyPanel = new LinearLayout(this);
        emptyPanel.setOrientation(LinearLayout.VERTICAL);
        emptyPanel.setGravity(Gravity.CENTER);
        emptyPanel.setVisibility(View.GONE);
        emptyPanel.setPadding(dp(16), dp(16), dp(16), dp(16));

        emptyQrIv = new ImageView(this);
        emptyQrIv.setBackgroundColor(Color.WHITE);
        emptyQrIv.setPadding(dp(8), dp(8), dp(8), dp(8));
        emptyPanel.addView(emptyQrIv, new LinearLayout.LayoutParams(dp(150), dp(150)));

        emptyTitleTv = makeText("ویترین آنلاین گالری", z(18), true);
        emptyTitleTv.setGravity(Gravity.CENTER);
        LinearLayout.LayoutParams etLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        etLp.topMargin = dp(14);
        emptyPanel.addView(emptyTitleTv, etLp);

        emptyBodyTv = makeText("برای مشاهده آخرین نرخ‌ها، بارکد بالا را با دوربین گوشی اسکن کنید.", z(13), false);
        emptyBodyTv.setGravity(Gravity.CENTER);
        LinearLayout.LayoutParams ebLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        ebLp.topMargin = dp(8);
        emptyPanel.addView(emptyBodyTv, ebLp);

        showcaseCol.addView(emptyPanel, new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT));

        LinearLayout.LayoutParams scLp = new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.MATCH_PARENT, 0.37f);
        scLp.rightMargin = dp(12);
        mainRow.addView(showcaseCol, scLp);

        ScrollView pricesScroll = new ScrollView(this);
        pricesScroll.setFillViewport(true);
        pricesScroll.setVerticalScrollBarEnabled(false);

        pricesCol = new LinearLayout(this);
        pricesCol.setOrientation(LinearLayout.VERTICAL);
        pricesScroll.addView(pricesCol, new ViewGroup.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT));

        mainRow.addView(pricesScroll, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.MATCH_PARENT, 0.63f));
        boardRoot.addView(mainRow, mainLp);

        // 4. Footer ticker
        LinearLayout footer = new LinearLayout(this);
        footer.setOrientation(LinearLayout.HORIZONTAL);
        footer.setGravity(Gravity.CENTER_VERTICAL);
        footer.setPadding(dp(14), dp(8), dp(14), dp(8));
        footer.setTag("footer");

        TextView hintTv = makeText("طلالایو TV (سبک) · برای تنظیمات کلید MENU یا دکمه بالا", z(10), false);
        hintTv.setSingleLine(true);
        footer.addView(hintTv);

        tickerTv = makeText("در حال بارگذاری نرخ‌های لحظه‌ای طلا و سکه...", z(12), true);
        tickerTv.setGravity(Gravity.RIGHT);
        tickerTv.setSingleLine(true);
        tickerTv.setEllipsize(TextUtils.TruncateAt.MARQUEE);
        tickerTv.setSelected(true);
        tickerTv.setMarqueeRepeatLimit(-1);
        LinearLayout.LayoutParams tkLp = new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f);
        tkLp.leftMargin = dp(16);
        footer.addView(tickerTv, tkLp);

        boardRoot.addView(footer, new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT));

        rootFrame.addView(boardRoot, new FrameLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT));

        // 5. Fullscreen Account Status Overlay (402 Expired / 403 Unapproved)
        noticeOverlay = buildNoticeOverlay();
        noticeOverlay.setVisibility(View.GONE);
        rootFrame.addView(noticeOverlay, new FrameLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.MATCH_PARENT));

        return rootFrame;
    }

    private LinearLayout buildNoticeOverlay() {
        LinearLayout ov = new LinearLayout(this);
        ov.setOrientation(LinearLayout.HORIZONTAL);
        ov.setGravity(Gravity.CENTER);
        ov.setBackgroundColor(Color.parseColor("#020617"));
        ov.setPadding(dp(44), dp(30), dp(44), dp(30));

        LinearLayout qrCard = new LinearLayout(this);
        qrCard.setOrientation(LinearLayout.VERTICAL);
        qrCard.setGravity(Gravity.CENTER);
        qrCard.setBackground(roundBox("#0F172A", "#66F59E0B", 22, 2));
        qrCard.setPadding(dp(22), dp(22), dp(22), dp(22));

        TextView scanHint = makeText("اسکن برای ورود به پنل", 15, true);
        scanHint.setTextColor(Color.parseColor("#FBBF24"));
        qrCard.addView(scanHint);

        noticeQrIv = new ImageView(this);
        noticeQrIv.setBackgroundColor(Color.WHITE);
        noticeQrIv.setPadding(dp(8), dp(8), dp(8), dp(8));
        LinearLayout.LayoutParams nqLp = new LinearLayout.LayoutParams(dp(190), dp(190));
        nqLp.topMargin = dp(12);
        nqLp.bottomMargin = dp(10);
        qrCard.addView(noticeQrIv, nqLp);

        noticeUrlTv = makeText("talalive.ir/admin/subscription", 12, true);
        noticeUrlTv.setTextColor(Color.parseColor("#CBD5E1"));
        qrCard.addView(noticeUrlTv);

        LinearLayout.LayoutParams leftLp = new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 0.34f);
        leftLp.rightMargin = dp(28);
        ov.addView(qrCard, leftLp);

        LinearLayout right = new LinearLayout(this);
        right.setOrientation(LinearLayout.VERTICAL);
        right.setGravity(Gravity.RIGHT | Gravity.CENTER_VERTICAL);

        noticeBadgeTv = makeText("پایان اعتبار اشتراک", 14, true);
        noticeBadgeTv.setPadding(dp(14), dp(6), dp(14), dp(6));
        right.addView(noticeBadgeTv, wrapRight());

        noticeTitleTv = makeText("اعتبار اشتراک تابلوی این گالری به پایان رسیده است", 26, true);
        noticeTitleTv.setTextColor(Color.WHITE);
        noticeTitleTv.setGravity(Gravity.RIGHT);
        LinearLayout.LayoutParams ntLp = wrapRight();
        ntLp.topMargin = dp(14);
        right.addView(noticeTitleTv, ntLp);

        noticeBodyTv = makeText("", 15, false);
        noticeBodyTv.setTextColor(Color.parseColor("#CBD5E1"));
        noticeBodyTv.setGravity(Gravity.RIGHT);
        noticeBodyTv.setLineSpacing(dp(4), 1.0f);
        LinearLayout.LayoutParams nbLp = wrapRight();
        nbLp.topMargin = dp(12);
        right.addView(noticeBodyTv, nbLp);

        TextView autoNote = makeText("این صفحه هر ۶۰ ثانیه به‌صورت خودکار وضعیت اشتراک را بررسی می‌کند و پس از تمدید، تابلو فوراً فعال می‌شود.", 12, false);
        autoNote.setTextColor(Color.parseColor("#94A3B8"));
        autoNote.setGravity(Gravity.RIGHT);
        LinearLayout.LayoutParams anLp = wrapRight();
        anLp.topMargin = dp(12);
        right.addView(autoNote, anLp);

        LinearLayout btnRow = new LinearLayout(this);
        btnRow.setOrientation(LinearLayout.HORIZONTAL);
        btnRow.setGravity(Gravity.RIGHT);

        noticeUnpairBtn = makeButton("خروج / لغو اتصال", 13, false);
        noticeUnpairBtn.setBackground(focusBox("#1E293B", "#475569", "#F59E0B", 12));
        noticeUnpairBtn.setTextColor(Color.WHITE);
        noticeUnpairBtn.setPadding(dp(18), dp(10), dp(18), dp(10));
        noticeUnpairBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                confirmUnpair();
            }
        });
        btnRow.addView(noticeUnpairBtn);

        noticeRecheckBtn = makeButton("بررسی مجدد وضعیت", 13, true);
        noticeRecheckBtn.setBackground(focusBox("#F59E0B", "#FBBF24", "#FFFFFF", 12));
        noticeRecheckBtn.setTextColor(Color.parseColor("#020617"));
        noticeRecheckBtn.setPadding(dp(20), dp(10), dp(20), dp(10));
        noticeRecheckBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                noticeRecheckBtn.setEnabled(false);
                noticeRecheckBtn.setText("در حال بررسی...");
                fetchSnapshotAsync();
            }
        });
        LinearLayout.LayoutParams rLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        rLp.leftMargin = dp(12);
        btnRow.addView(noticeRecheckBtn, rLp);

        LinearLayout.LayoutParams brLp = wrapRight();
        brLp.topMargin = dp(22);
        right.addView(btnRow, brLp);

        ov.addView(right, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 0.66f));
        return ov;
    }

    private void fetchSnapshotAsync() {
        bg.execute(new Runnable() {
            @Override
            public void run() {
                final ApiClient.SnapshotResp resp = ApiClient.fetchSnapshot(BoardActivity.this, username);
                if (destroyed) return;
                ui.post(new Runnable() {
                    @Override
                    public void run() {
                        if (destroyed) return;
                        handleSnapshotResponse(resp);
                    }
                });
            }
        });
    }

    private void handleSnapshotResponse(ApiClient.SnapshotResp resp) {
        ui.removeCallbacks(refreshTask);
        noticeRecheckBtn.setEnabled(true);
        noticeRecheckBtn.setText("بررسی مجدد وضعیت");

        if (resp.status == ApiClient.SnapshotResp.STATUS_EXPIRED) {
            showAccountNotice("expired", resp.message);
            ui.postDelayed(refreshTask, 60000L);
            return;
        }
        if (resp.status == ApiClient.SnapshotResp.STATUS_UNAPPROVED) {
            showAccountNotice("unapproved", resp.message);
            ui.postDelayed(refreshTask, 60000L);
            return;
        }

        if (resp.status == ApiClient.SnapshotResp.STATUS_OK && resp.data != null) {
            hideAccountNotice();
            isOffline = false;
            isStale = resp.data.optBoolean("isStale", false);
            lastSnapshotObj = resp.data;
            renderSnapshot(resp.data);
            ui.postDelayed(refreshTask, refreshIntervalSec * 1000L);
            return;
        }

        if (resp.status == ApiClient.SnapshotResp.STATUS_OFFLINE_CACHE && resp.data != null) {
            if (noticeMode.length() == 0) {
                isOffline = true;
                isStale = true;
                lastSnapshotObj = resp.data;
                renderSnapshot(resp.data);
            }
            ui.postDelayed(refreshTask, 15000L);
            return;
        }

        isOffline = true;
        isStale = true;
        updateStatusPill();
        ui.postDelayed(refreshTask, 15000L);
    }

    private void sendHeartbeatAsync() {
        bg.execute(new Runnable() {
            @Override
            public void run() {
                final JSONObject hb = ApiClient.sendHeartbeat(BoardActivity.this);
                if (destroyed) return;
                ui.post(new Runnable() {
                    @Override
                    public void run() {
                        if (destroyed) return;
                        if (hb != null) {
                            if (hb.optBoolean("revoked", false)) {
                                Prefs.clearPairing(BoardActivity.this);
                                goToPairing();
                                return;
                            }
                            int srvInterval = hb.optInt("heartbeat_interval_seconds", 30);
                            if (srvInterval < 15) srvInterval = 15;
                            if (srvInterval > 300) srvInterval = 300;
                            heartbeatIntervalSec = srvInterval;

                            if (hb.optBoolean("unapproved", false)) {
                                String msg = hb.optString("status_message",
                                    "حساب کاربری این گالری در انتظار تایید مدیریت است.");
                                showAccountNotice("unapproved", msg);
                            } else if (hb.optBoolean("expired", false)) {
                                String msg = hb.optString("status_message",
                                    "اعتبار اشتراک تابلوی این گالری به پایان رسیده است. لطفاً از پنل مدیریت تمدید نمایید.");
                                showAccountNotice("expired", msg);
                            } else if (noticeMode.length() > 0) {
                                // Account recovered; refresh snapshot right away.
                                ui.removeCallbacks(refreshTask);
                                fetchSnapshotAsync();
                            }
                        }
                        ui.postDelayed(heartbeatTask, heartbeatIntervalSec * 1000L);
                    }
                });
            }
        });
    }

    private void showAccountNotice(String mode, String message) {
        noticeMode = mode;
        noticeMessage = (message == null || message.trim().length() == 0)
            ? ("expired".equals(mode)
                ? "اعتبار اشتراک تابلوی این گالری به پایان رسیده است."
                : "حساب کاربری این گالری در انتظار تایید مدیریت است.")
            : message.trim();

        boolean isExp = "expired".equals(mode);
        String accent = isExp ? "#EF4444" : "#F59E0B";
        String badgeBg = isExp ? "#33EF4444" : "#33F59E0B";
        String badgeText = isExp ? "پایان اعتبار اشتراک" : "در انتظار تایید مدیریت";
        String titleText = isExp ? "اشتراک تابلوی شما منقضی شده است" : "حساب شما در انتظار تایید است";
        String targetUrl = isExp ? RENEW_URL : ADMIN_URL;

        noticeBadgeTv.setText(badgeText);
        noticeBadgeTv.setTextColor(Color.parseColor(isExp ? "#FCA5A5" : "#FCD34D"));
        noticeBadgeTv.setBackground(roundBox(badgeBg, accent, 16, 1));
        noticeTitleTv.setText(titleText);
        noticeBodyTv.setText(noticeMessage);
        noticeUrlTv.setText(isExp ? "talalive.ir/admin/subscription" : "talalive.ir/admin");

        if (!targetUrl.equals(lastNoticeQrData)) {
            lastNoticeQrData = targetUrl;
            try {
                noticeQrBmp = QrMatrix.encodeToBitmap(targetUrl, 380);
                noticeQrIv.setImageBitmap(noticeQrBmp);
            } catch (Throwable ignored) {}
        }

        if (activeChartDialog != null && activeChartDialog.isShowing()) {
            try { activeChartDialog.dismiss(); } catch (Throwable ignored) {}
        }
        boardRoot.setVisibility(View.GONE);
        noticeOverlay.setVisibility(View.VISIBLE);
        noticeRecheckBtn.requestFocus();
    }

    private void hideAccountNotice() {
        if (noticeMode.length() == 0) return;
        noticeMode = "";
        noticeMessage = "";
        noticeOverlay.setVisibility(View.GONE);
        boardRoot.setVisibility(View.VISIBLE);
    }

    private void renderSnapshot(JSONObject obj) {
        int srvRefresh = obj.optInt("refreshIntervalSeconds", 30);
        if (srvRefresh < 10) srvRefresh = 10;
        if (srvRefresh > 300) srvRefresh = 300;
        refreshIntervalSec = srvRefresh;

        JSONObject settings = obj.optJSONObject("settings");
        activeThemeKey = resolveEffectiveTheme(obj, settings);
        palette = buildPalette(activeThemeKey);
        isDarkTheme = palette.dark;
        applyPalette();

        String shopName = nonEmpty(obj.optString("galleryDisplayName", ""),
            nonEmpty(obj.optString("shopName", ""),
                settings != null ? nonEmpty(settings.optString("shop_name", ""), "طلا و جواهر طلالایو") : "طلا و جواهر طلالایو"));
        shopNameTv.setText(shopName);

        String city = nonEmpty(obj.optString("cityFullDisplay", ""), obj.optString("cityName", ""));
        cityTv.setText(city.length() > 0 ? city : "");
        cityTv.setVisibility(city.length() > 0 ? View.VISIBLE : View.GONE);

        String phone = settings != null ? settings.optString("phone", "").trim() : "";
        String ig = settings != null ? settings.optString("instagram", "").trim() : "";
        StringBuilder contact = new StringBuilder();
        if (phone.length() > 0) contact.append(PersianFmt.toFa(phone));
        if (ig.length() > 0) {
            if (contact.length() > 0) contact.append("  ·  ");
            contact.append(ig.startsWith("@") ? ig : ("@" + ig));
        }
        contactTv.setText(contact.toString());
        contactTv.setVisibility(contact.length() > 0 ? View.VISIBLE : View.GONE);

        String qrTarget = settings != null ? settings.optString("qr_link", "").trim() : "";
        if (qrTarget.length() == 0) {
            qrTarget = ApiClient.BASE_URL + "/" + username;
        }
        if (!qrTarget.equals(lastHeaderQrData) && qrTarget.length() <= 106) {
            lastHeaderQrData = qrTarget;
            try {
                headerQrBmp = QrMatrix.encodeToBitmap(qrTarget, 220);
                headerQrIv.setImageBitmap(headerQrBmp);

                emptyQrBmp = QrMatrix.encodeToBitmap(qrTarget, 340);
                emptyQrIv.setImageBitmap(emptyQrBmp);
            } catch (Throwable ignored) {}
        }

        // Weather
        boolean showWeather = settings == null || settings.optBoolean("show_weather", true);
        JSONObject weather = obj.optJSONObject("weather");
        if (showWeather && weather != null) {
            Object rawTemp = weather.has("temp") ? weather.opt("temp")
                : (weather.has("temp_c") ? weather.opt("temp_c") : weather.opt("temperature"));
            String desc = nonEmpty(weather.optString("description", ""), weather.optString("label", ""));
            String tText = "";
            if (rawTemp != null) {
                double tv = PersianFmt.parseDouble(String.valueOf(rawTemp));
                tText = PersianFmt.toFa(String.valueOf(Math.round(tv))) + "°";
            }
            String combined = (tText + " " + desc).trim();
            if (combined.length() > 0) {
                weatherTv.setText(combined);
                weatherTv.setVisibility(View.VISIBLE);
            } else {
                weatherTv.setVisibility(View.GONE);
            }
        } else {
            weatherTv.setVisibility(View.GONE);
        }

        // Pre-expiry warning banner
        JSONObject subWarn = obj.optJSONObject("subscriptionWarning");
        if (subWarn != null && subWarn.optBoolean("active", false)) {
            String msg = subWarn.optString("message", "").trim();
            if (msg.length() > 0) {
                warningBannerTv.setText(msg + "  ·  تمدید از talalive.ir/admin/subscription");
                warningBannerTv.setVisibility(View.VISIBLE);
            } else {
                warningBannerTv.setVisibility(View.GONE);
            }
        } else {
            warningBannerTv.setVisibility(View.GONE);
        }

        updateStatusPill();

        // Parse price rows
        Map<String, JSONObject> feedMap = new HashMap<String, JSONObject>();
        JSONArray feedArr = obj.optJSONArray("priceFeed");
        if (feedArr != null) {
            for (int i = 0; i < feedArr.length(); i++) {
                JSONObject f = feedArr.optJSONObject(i);
                if (f == null) continue;
                String sym = f.optString("symbol", "").trim();
                if (sym.length() > 0) feedMap.put(sym, f);
            }
        }

        gold18Numeric = 0;
        JSONObject g18 = feedMap.get("gold18");
        if (g18 != null) {
            gold18Numeric = PersianFmt.parseDouble(g18.optString("value", "0"));
        }

        visibleRows.clear();
        JSONArray displayItems = obj.optJSONArray("displayItems");
        if (displayItems != null && displayItems.length() > 0) {
            List<JSONObject> entries = new ArrayList<JSONObject>();
            for (int i = 0; i < displayItems.length(); i++) {
                JSONObject di = displayItems.optJSONObject(i);
                if (di == null) continue;
                String key = di.optString("key", "").trim();
                boolean enabled = di.optBoolean("enabled", true);
                if (enabled && key.length() > 0 && !"exchange_gold".equals(key)) {
                    entries.add(di);
                }
            }
            Collections.sort(entries, new Comparator<JSONObject>() {
                @Override
                public int compare(JSONObject a, JSONObject b) {
                    return Integer.compare(a.optInt("order", 0), b.optInt("order", 0));
                }
            });
            for (JSONObject di : entries) {
                String key = di.optString("key", "").trim();
                JSONObject feed = feedMap.get(key);
                if (feed == null) continue;
                try {
                    JSONObject row = new JSONObject();
                    row.put("symbol", key);
                    row.put("title", nonEmpty(di.optString("label", ""), feed.optString("label", key)));
                    row.put("value", feed.optString("value", "0"));
                    row.put("buy_price", feed.optString("buy_price", ""));
                    row.put("unit", nonEmpty(feed.optString("unit", ""), "تومان"));
                    row.put("direction", feed.optString("direction", "flat"));
                    row.put("change_percent", feed.optString("change_percent", ""));
                    row.put("change_value", feed.optString("change_value", ""));
                    visibleRows.add(row);
                } catch (Throwable ignored) {}
            }
        } else if (feedArr != null) {
            for (int i = 0; i < feedArr.length(); i++) {
                JSONObject feed = feedArr.optJSONObject(i);
                if (feed == null) continue;
                String key = feed.optString("symbol", "").trim();
                if (key.length() == 0 || "exchange_gold".equals(key)) continue;
                try {
                    JSONObject row = new JSONObject();
                    row.put("symbol", key);
                    row.put("title", feed.optString("label", key));
                    row.put("value", feed.optString("value", "0"));
                    row.put("buy_price", feed.optString("buy_price", ""));
                    row.put("unit", nonEmpty(feed.optString("unit", ""), "تومان"));
                    row.put("direction", feed.optString("direction", "flat"));
                    row.put("change_percent", feed.optString("change_percent", ""));
                    row.put("change_value", feed.optString("change_value", ""));
                    visibleRows.add(row);
                } catch (Throwable ignored) {}
            }
        }
        renderPricesGrid();

        // Showcase settings & products
        boolean hideShowcase = settings != null && settings.optBoolean("hide_showcase", false);
        showWeight = settings == null || settings.optBoolean("show_weight", true);
        showLabor = settings == null || settings.optBoolean("show_labor", true);
        showProfit = settings == null || settings.optBoolean("show_profit", true);
        sliderIntervalSec = settings != null ? settings.optInt("slider_interval_sec", 8) : 8;
        if (sliderIntervalSec < 3) sliderIntervalSec = 3;
        if (sliderIntervalSec > 60) sliderIntervalSec = 60;

        showcaseCol.setVisibility(hideShowcase ? View.GONE : View.VISIBLE);
        products.clear();
        JSONArray pArr = obj.optJSONArray("products");
        if (pArr != null) {
            for (int i = 0; i < pArr.length(); i++) {
                JSONObject p = pArr.optJSONObject(i);
                if (p == null) continue;
                if (!p.optBoolean("is_visible", true)) continue;
                products.add(p);
            }
        }
        if (!hideShowcase) {
            if (products.size() > 0) {
                if (currentProductIdx >= products.size()) currentProductIdx = 0;
                productPanel.setVisibility(View.VISIBLE);
                emptyPanel.setVisibility(View.GONE);
                renderCurrentProduct();
            } else {
                productPanel.setVisibility(View.GONE);
                emptyPanel.setVisibility(View.VISIBLE);
                String mode = settings != null ? settings.optString("empty_showcase_mode", "guide") : "guide";
                String customTitle = settings != null ? settings.optString("empty_showcase_title", "").trim() : "";
                String customText = settings != null ? settings.optString("empty_showcase_text", "").trim() : "";
                if ("custom".equals(mode) && (customTitle.length() > 0 || customText.length() > 0)) {
                    emptyTitleTv.setText(nonEmpty(customTitle, shopName));
                    emptyBodyTv.setText(customText);
                } else {
                    emptyTitleTv.setText(shopName);
                    emptyBodyTv.setText("برای مشاهده تابلوی آنلاین روی موبایل، بارکد بالا را اسکن نمایید.");
                }
            }
        }

        // Ticker
        String footerTicker = settings != null ? settings.optString("footer_ticker_text", "").trim() : "";
        String customMsg = settings != null ? settings.optString("custom_message", "").trim() : "";
        String ticker = nonEmpty(footerTicker, nonEmpty(customMsg,
            "تابلوی هوشمند نرخ لحظه‌ای طلا، سکه و مسکوکات · طلالایو"));
        tickerTv.setText(ticker);
    }

    private void renderPricesGrid() {
        pricesCol.removeAllViews();
        if (visibleRows.isEmpty()) {
            TextView empty = makeText("نرخی برای نمایش فعال نیست.", z(16), true);
            empty.setTextColor(Color.parseColor(palette.muted));
            empty.setGravity(Gravity.CENTER);
            empty.setPadding(dp(20), dp(40), dp(20), dp(40));
            pricesCol.addView(empty);
            return;
        }

        int heroIdx = 0;
        for (int i = 0; i < visibleRows.size(); i++) {
            if ("gold18".equals(visibleRows.get(i).optString("symbol", ""))) {
                heroIdx = i;
                break;
            }
        }

        JSONObject heroRow = visibleRows.get(heroIdx);
        View heroCard = buildPriceCard(heroRow, true);
        LinearLayout.LayoutParams hLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        hLp.bottomMargin = dp(8);
        pricesCol.addView(heroCard, hLp);

        List<JSONObject> rest = new ArrayList<JSONObject>();
        for (int i = 0; i < visibleRows.size(); i++) {
            if (i != heroIdx) rest.add(visibleRows.get(i));
        }

        for (int i = 0; i < rest.size(); i += 2) {
            LinearLayout rowLayout = new LinearLayout(this);
            rowLayout.setOrientation(LinearLayout.HORIZONTAL);
            LinearLayout.LayoutParams rLp = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
            rLp.bottomMargin = dp(8);

            // In RTL visual order: first item on right, second on left
            JSONObject rightItem = rest.get(i);
            JSONObject leftItem = (i + 1 < rest.size()) ? rest.get(i + 1) : null;

            if (leftItem != null) {
                View lc = buildPriceCard(leftItem, false);
                LinearLayout.LayoutParams lLp = new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.MATCH_PARENT, 1f);
                lLp.rightMargin = dp(8);
                rowLayout.addView(lc, lLp);
            } else {
                View spacer = new View(this);
                LinearLayout.LayoutParams spLp = new LinearLayout.LayoutParams(0, 1, 1f);
                spLp.rightMargin = dp(8);
                rowLayout.addView(spacer, spLp);
            }

            View rc = buildPriceCard(rightItem, false);
            rowLayout.addView(rc, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.MATCH_PARENT, 1f));
            pricesCol.addView(rowLayout, rLp);
        }
    }

    private View buildPriceCard(final JSONObject row, boolean isHero) {
        final String symbol = row.optString("symbol", "");
        final String title = row.optString("title", symbol);
        String val = PersianFmt.formatPrice(row.optString("value", "0"), symbol);
        String buyRaw = row.optString("buy_price", "").trim();
        String unit = row.optString("unit", "تومان");
        String dir = row.optString("direction", "flat").toLowerCase();
        String chgPct = row.optString("change_percent", "").trim();
        String chgVal = row.optString("change_value", "").trim();

        LinearLayout card = new LinearLayout(this);
        card.setOrientation(LinearLayout.VERTICAL);
        card.setFocusable(true);
        card.setClickable(true);
        card.setBackground(focusBox(
            isHero ? palette.cardAlt : palette.card,
            isHero ? palette.accent : palette.border,
            palette.accent,
            isHero ? 16 : 12
        ));
        card.setPadding(dp(isHero ? 18 : 13), dp(isHero ? 14 : 10), dp(isHero ? 18 : 13), dp(isHero ? 14 : 10));
        card.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                openChartDialog(symbol, title);
            }
        });

        LinearLayout top = new LinearLayout(this);
        top.setOrientation(LinearLayout.HORIZONTAL);
        top.setGravity(Gravity.CENTER_VERTICAL);

        String chgColor = palette.muted;
        String arrow = "●";
        if ("up".equals(dir)) {
            chgColor = palette.up;
            arrow = "▲";
        } else if ("down".equals(dir)) {
            chgColor = palette.down;
            arrow = "▼";
        }

        StringBuilder badgeTxt = new StringBuilder(arrow);
        if (chgPct.length() > 0 && !"0".equals(chgPct) && !"0.0".equals(chgPct) && !"0.00".equals(chgPct)) {
            badgeTxt.append(" ").append(PersianFmt.toFa(chgPct)).append("%");
        } else if (chgVal.length() > 0 && !"0".equals(chgVal)) {
            badgeTxt.append(" ").append(PersianFmt.toFa(chgVal));
        }

        TextView chgTv = makeText(badgeTxt.toString(), z(isHero ? 12 : 10), true);
        chgTv.setTextColor(Color.parseColor(chgColor));
        top.addView(chgTv);

        TextView titleTv = makeText(title, z(isHero ? 18 : 13), true);
        titleTv.setTextColor(Color.parseColor(isHero ? palette.accent : palette.text));
        titleTv.setGravity(Gravity.RIGHT);
        titleTv.setSingleLine(true);
        titleTv.setEllipsize(TextUtils.TruncateAt.END);
        top.addView(titleTv, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f));

        card.addView(top);

        LinearLayout priceRow = new LinearLayout(this);
        priceRow.setOrientation(LinearLayout.HORIZONTAL);
        priceRow.setGravity(Gravity.RIGHT | Gravity.BOTTOM);

        TextView unitTv = makeText(unit, z(isHero ? 13 : 10), false);
        unitTv.setTextColor(Color.parseColor(palette.muted));
        LinearLayout.LayoutParams uLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        uLp.rightMargin = dp(6);
        uLp.bottomMargin = dp(isHero ? 4 : 2);
        priceRow.addView(unitTv, uLp);

        TextView valTv = makeText(val, z(isHero ? 34 : 20), true);
        valTv.setTextColor(Color.parseColor(palette.text));
        valTv.setSingleLine(true);
        priceRow.addView(valTv);

        LinearLayout.LayoutParams prLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        prLp.topMargin = dp(isHero ? 6 : 4);
        card.addView(priceRow, prLp);

        if (buyRaw.length() > 0 && !"0".equals(buyRaw) && !"null".equals(buyRaw)) {
            TextView buyTv = makeText("خرید: " + PersianFmt.formatPrice(buyRaw, symbol) + " " + unit, z(isHero ? 12 : 10), false);
            buyTv.setTextColor(Color.parseColor(palette.muted));
            buyTv.setGravity(Gravity.RIGHT);
            LinearLayout.LayoutParams bLp = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
            bLp.topMargin = dp(2);
            card.addView(buyTv, bLp);
        }

        return card;
    }

    private void renderCurrentProduct() {
        if (products.isEmpty()) return;
        JSONObject p = products.get(currentProductIdx % products.size());
        productTitleTv.setText(p.optString("title", "محصول ویترین"));

        String badge = p.optString("badge", "").trim();
        if (badge.length() > 0 && !"null".equals(badge)) {
            productBadgeTv.setText(badge);
            productBadgeTv.setVisibility(View.VISIBLE);
        } else {
            productBadgeTv.setVisibility(View.GONE);
        }

        double w = PersianFmt.parseDouble(p.optString("weight_gram", "0"));
        double labor = PersianFmt.parseDouble(p.optString("labor_fee", "0"));
        double pv = PersianFmt.parseDouble(p.optString("profit_value", "0"));
        String pType = p.optString("profit_type", "");
        double finalP = PersianFmt.parseDouble(p.optString("final_price", "0"));

        double displayPrice = finalP;
        if (gold18Numeric > 0 && w > 0) {
            double base = (gold18Numeric * w) + labor;
            double profit;
            if ("percent".equals(pType)) {
                profit = base * (pv / 100.0);
            } else if ("amount_per_gram".equals(pType)) {
                profit = pv * w;
            } else {
                profit = pv;
            }
            double calc = Math.round(base + profit);
            if (calc > 0) displayPrice = calc;
        }
        productPriceTv.setText(displayPrice > 0 ? (PersianFmt.formatNumber(displayPrice, 0) + " تومان") : "تماس بگیرید");

        StringBuilder meta = new StringBuilder();
        if (showWeight && w > 0) {
            meta.append("وزن: ").append(PersianFmt.formatNumber(w, 2)).append(" گرم");
        }
        if (showLabor && labor > 0) {
            if (meta.length() > 0) meta.append("  ·  ");
            meta.append("اجرت: ").append(PersianFmt.formatNumber(labor, 0));
        }
        if (showProfit && pv > 0) {
            if (meta.length() > 0) meta.append("  ·  ");
            if ("percent".equals(pType)) {
                meta.append("سود: ").append(PersianFmt.formatNumber(pv, 1)).append("%");
            } else {
                meta.append("سود: ").append(PersianFmt.formatNumber(pv, 0));
            }
        }
        productMetaTv.setText(meta.toString());
        productMetaTv.setVisibility(meta.length() > 0 ? View.VISIBLE : View.GONE);

        String imgUrl = extractFirstImageUrl(p);
        if (imgUrl.length() > 0 && !imgUrl.equals(lastProductImgUrl)) {
            lastProductImgUrl = imgUrl;
            final String target = imgUrl;
            bg.execute(new Runnable() {
                @Override
                public void run() {
                    final Bitmap bmp = ApiClient.fetchBitmap(BoardActivity.this, target, 560);
                    if (destroyed) {
                        if (bmp != null && !bmp.isRecycled()) bmp.recycle();
                        return;
                    }
                    ui.post(new Runnable() {
                        @Override
                        public void run() {
                            if (destroyed) {
                                if (bmp != null && !bmp.isRecycled()) bmp.recycle();
                                return;
                            }
                            if (target.equals(lastProductImgUrl) && bmp != null) {
                                currentProductBmp = bmp;
                                productIv.setImageBitmap(bmp);
                            }
                        }
                    });
                }
            });
        } else if (imgUrl.length() == 0) {
            lastProductImgUrl = "";
            productIv.setImageBitmap(null);
        }
    }

    private String extractFirstImageUrl(JSONObject p) {
        JSONArray imgs = p.optJSONArray("images");
        if (imgs != null && imgs.length() > 0) {
            JSONObject first = imgs.optJSONObject(0);
            if (first != null) {
                String u = first.optString("url", "").trim();
                if (u.length() > 0) return u;
            }
            String s = imgs.optString(0, "").trim();
            if (s.length() > 0 && (s.startsWith("http") || s.startsWith("/"))) return s;
        }
        JSONArray rawUrls = p.optJSONArray("image_urls");
        if (rawUrls != null && rawUrls.length() > 0) {
            String u = rawUrls.optString(0, "").trim();
            if (u.length() > 0) return u;
        }
        return p.optString("image_url", "").trim();
    }

    private void openChartDialog(final String symbol, final String title) {
        if (symbol.length() == 0 || noticeMode.length() > 0) return;
        if (activeChartDialog != null && activeChartDialog.isShowing()) {
            try { activeChartDialog.dismiss(); } catch (Throwable ignored) {}
        }

        final Dialog dlg = new Dialog(this);
        dlg.requestWindowFeature(Window.FEATURE_NO_TITLE);
        activeChartDialog = dlg;

        LinearLayout box = new LinearLayout(this);
        box.setOrientation(LinearLayout.VERTICAL);
        box.setBackground(roundBox(palette.bg, palette.accent, 18, 2));
        box.setPadding(dp(20), dp(16), dp(20), dp(16));

        LinearLayout hdr = new LinearLayout(this);
        hdr.setOrientation(LinearLayout.HORIZONTAL);
        hdr.setGravity(Gravity.CENTER_VERTICAL);

        Button closeBtn = makeButton("بستن", 12, false);
        closeBtn.setBackground(focusBox(palette.card, palette.border, palette.accent, 10));
        closeBtn.setTextColor(Color.parseColor(palette.text));
        closeBtn.setPadding(dp(16), dp(8), dp(16), dp(8));
        closeBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                dlg.dismiss();
            }
        });
        hdr.addView(closeBtn);

        TextView ttl = makeText("نمودار تغییرات " + title, 18, true);
        ttl.setTextColor(Color.parseColor(palette.accent));
        ttl.setGravity(Gravity.RIGHT);
        hdr.addView(ttl, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 1f));
        box.addView(hdr);

        final TextView statsTv = makeText("در حال دریافت اطلاعات نمودار...", 13, false);
        statsTv.setTextColor(Color.parseColor(palette.muted));
        statsTv.setGravity(Gravity.RIGHT);
        LinearLayout.LayoutParams stLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        stLp.topMargin = dp(8);
        box.addView(statsTv, stLp);

        LinearLayout ranges = new LinearLayout(this);
        ranges.setOrientation(LinearLayout.HORIZONTAL);
        ranges.setGravity(Gravity.RIGHT);
        LinearLayout.LayoutParams rgLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        rgLp.topMargin = dp(10);
        rgLp.bottomMargin = dp(10);

        final ChartView chartView = new ChartView(this, fontRegular);
        final String[] keys = {"1y", "30d", "7d", "1d"};
        final String[] labels = {"۱ ساله", "۳۰ روزه", "۷ روزه", "۱ روزه"};
        final Button[] rBtns = new Button[keys.length];

        final Runnable[] loader = new Runnable[1];
        final String[] selectedRange = {"7d"};

        loader[0] = new Runnable() {
            @Override
            public void run() {
                final String r = selectedRange[0];
                for (int i = 0; i < rBtns.length; i++) {
                    boolean active = keys[i].equals(r);
                    rBtns[i].setBackground(focusBox(
                        active ? palette.accent : palette.card,
                        active ? palette.accent : palette.border,
                        palette.text,
                        10
                    ));
                    rBtns[i].setTextColor(Color.parseColor(active ? palette.accentText : palette.text));
                }
                statsTv.setText("در حال بارگذاری بازه انتخاب‌شده...");
                bg.execute(new Runnable() {
                    @Override
                    public void run() {
                        final JSONObject data = ApiClient.fetchChartSeries(BoardActivity.this, username, symbol, r);
                        if (destroyed || !dlg.isShowing()) return;
                        ui.post(new Runnable() {
                            @Override
                            public void run() {
                                if (destroyed || !dlg.isShowing() || !r.equals(selectedRange[0])) return;
                                if (data == null) {
                                    statsTv.setText("عدم دسترسی موقت به تاریخچه نمودار.");
                                    chartView.setSeries(null);
                                    return;
                                }
                                int dec = data.optInt("decimals", 0);
                                double last = data.optDouble("last", 0);
                                double min = data.optDouble("min", 0);
                                double max = data.optDouble("max", 0);
                                double chgPct = data.optDouble("change_percent", 0);
                                int trend = Color.parseColor(chgPct < -0.0001 ? palette.down : palette.up);
                                chartView.setThemeColors(isDarkTheme, trend);
                                chartView.setSeries(data);
                                statsTv.setText(
                                    "آخرین نرخ: " + PersianFmt.formatNumber(last, dec)
                                    + "  ·  کف: " + PersianFmt.formatNumber(min, dec)
                                    + "  ·  سقف: " + PersianFmt.formatNumber(max, dec)
                                    + "  ·  تغییر: " + PersianFmt.formatSignedPct(chgPct)
                                );
                            }
                        });
                    }
                });
            }
        };

        for (int i = 0; i < keys.length; i++) {
            final String rk = keys[i];
            Button b = makeButton(labels[i], 12, true);
            b.setPadding(dp(16), dp(8), dp(16), dp(8));
            b.setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View v) {
                    selectedRange[0] = rk;
                    loader[0].run();
                }
            });
            rBtns[i] = b;
            LinearLayout.LayoutParams bLp = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
            bLp.leftMargin = dp(8);
            ranges.addView(b, bLp);
        }
        box.addView(ranges, rgLp);

        box.addView(chartView, new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, 0, 1f));

        dlg.setContentView(box);
        Window win = dlg.getWindow();
        if (win != null) {
            win.setBackgroundDrawableResource(android.R.color.transparent);
            win.setLayout(
                (int) (getResources().getDisplayMetrics().widthPixels * 0.90),
                (int) (getResources().getDisplayMetrics().heightPixels * 0.84)
            );
        }
        dlg.setOnDismissListener(new DialogInterface.OnDismissListener() {
            @Override
            public void onDismiss(DialogInterface dialog) {
                if (activeChartDialog == dlg) activeChartDialog = null;
            }
        });
        dlg.show();
        rBtns[2].requestFocus();
        loader[0].run();
    }

    private void showSettingsDialog() {
        if (activeSettingsDialog != null && activeSettingsDialog.isShowing()) return;

        final Dialog dlg = new Dialog(this);
        dlg.requestWindowFeature(Window.FEATURE_NO_TITLE);
        activeSettingsDialog = dlg;

        LinearLayout box = new LinearLayout(this);
        box.setOrientation(LinearLayout.VERTICAL);
        box.setBackground(roundBox(palette.card, palette.accent, 18, 2));
        box.setPadding(dp(22), dp(18), dp(22), dp(18));

        TextView ttl = makeText("تنظیمات طلالایو TV (نسخه سبک ۱.۰.۰)", 17, true);
        ttl.setTextColor(Color.parseColor(palette.accent));
        ttl.setGravity(Gravity.RIGHT);
        box.addView(ttl);

        final TextView zoomTv = makeText("بزرگ‌نمایی نمایش: " + PersianFmt.toFa(String.valueOf(zoomPct)) + "%", 13, true);
        zoomTv.setTextColor(Color.parseColor(palette.text));
        zoomTv.setGravity(Gravity.RIGHT);
        LinearLayout.LayoutParams ztLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        ztLp.topMargin = dp(14);
        box.addView(zoomTv, ztLp);

        LinearLayout zRow = new LinearLayout(this);
        zRow.setOrientation(LinearLayout.HORIZONTAL);
        zRow.setGravity(Gravity.RIGHT);

        Button zMinus = makeButton("کوچک‌تر (-۵%)", 12, true);
        zMinus.setBackground(focusBox(palette.cardAlt, palette.border, palette.accent, 10));
        zMinus.setTextColor(Color.parseColor(palette.text));
        zMinus.setPadding(dp(14), dp(8), dp(14), dp(8));
        zMinus.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                setZoom(zoomPct - 5, zoomTv);
            }
        });
        zRow.addView(zMinus);

        Button zPlus = makeButton("بزرگ‌تر (+۵%)", 12, true);
        zPlus.setBackground(focusBox(palette.cardAlt, palette.border, palette.accent, 10));
        zPlus.setTextColor(Color.parseColor(palette.text));
        zPlus.setPadding(dp(14), dp(8), dp(14), dp(8));
        zPlus.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                setZoom(zoomPct + 5, zoomTv);
            }
        });
        LinearLayout.LayoutParams zpLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        zpLp.leftMargin = dp(10);
        zRow.addView(zPlus, zpLp);

        LinearLayout.LayoutParams zrLp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        zrLp.topMargin = dp(8);
        box.addView(zRow, zrLp);

        final Button bootBtn = makeButton(autoBootLabel(), 13, true);
        bootBtn.setBackground(focusBox(palette.cardAlt, palette.border, palette.accent, 10));
        bootBtn.setTextColor(Color.parseColor(palette.text));
        bootBtn.setPadding(dp(14), dp(10), dp(14), dp(10));
        bootBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                boolean next = !Prefs.isAutoBootEnabled(BoardActivity.this);
                Prefs.setAutoBootEnabled(BoardActivity.this, next);
                bootBtn.setText(autoBootLabel());
            }
        });
        box.addView(bootBtn, fullBtnLp(12));

        Button refreshBtn = makeButton("به‌روزرسانی لحظه‌ای نرخ‌ها", 13, true);
        refreshBtn.setBackground(focusBox(palette.accent, palette.accent, "#FFFFFF", 10));
        refreshBtn.setTextColor(Color.parseColor(palette.accentText));
        refreshBtn.setPadding(dp(14), dp(10), dp(14), dp(10));
        refreshBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                dlg.dismiss();
                fetchSnapshotAsync();
            }
        });
        box.addView(refreshBtn, fullBtnLp(10));

        Button unpairBtn = makeButton("لغو اتصال / جفت‌سازی مجدد", 13, false);
        unpairBtn.setBackground(focusBox(palette.cardAlt, "#EF4444", "#FCA5A5", 10));
        unpairBtn.setTextColor(Color.parseColor("#FCA5A5"));
        unpairBtn.setPadding(dp(14), dp(10), dp(14), dp(10));
        unpairBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                dlg.dismiss();
                confirmUnpair();
            }
        });
        box.addView(unpairBtn, fullBtnLp(10));

        Button exitBtn = makeButton("خروج از برنامه", 13, false);
        exitBtn.setBackground(focusBox(palette.cardAlt, palette.border, palette.accent, 10));
        exitBtn.setTextColor(Color.parseColor(palette.muted));
        exitBtn.setPadding(dp(14), dp(10), dp(14), dp(10));
        exitBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                dlg.dismiss();
                finish();
            }
        });
        box.addView(exitBtn, fullBtnLp(10));

        dlg.setContentView(box);
        Window win = dlg.getWindow();
        if (win != null) {
            win.setBackgroundDrawableResource(android.R.color.transparent);
            win.setLayout(dp(440), ViewGroup.LayoutParams.WRAP_CONTENT);
        }
        dlg.setOnDismissListener(new DialogInterface.OnDismissListener() {
            @Override
            public void onDismiss(DialogInterface dialog) {
                if (activeSettingsDialog == dlg) activeSettingsDialog = null;
            }
        });
        dlg.show();
        refreshBtn.requestFocus();
    }

    private void setZoom(int next, TextView label) {
        Prefs.setZoomPercent(this, next);
        zoomPct = Prefs.getZoomPercent(this);
        label.setText("بزرگ‌نمایی نمایش: " + PersianFmt.toFa(String.valueOf(zoomPct)) + "%");
        shopNameTv.setTextSize(TypedValue.COMPLEX_UNIT_SP, z(20));
        clockTv.setTextSize(TypedValue.COMPLEX_UNIT_SP, z(20));
        dateTv.setTextSize(TypedValue.COMPLEX_UNIT_SP, z(12));
        productTitleTv.setTextSize(TypedValue.COMPLEX_UNIT_SP, z(17));
        productPriceTv.setTextSize(TypedValue.COMPLEX_UNIT_SP, z(20));
        tickerTv.setTextSize(TypedValue.COMPLEX_UNIT_SP, z(12));
        renderPricesGrid();
    }

    private String autoBootLabel() {
        return Prefs.isAutoBootEnabled(this)
            ? "اجرای خودکار پس از روشن شدن تلویزیون: فعال"
            : "اجرای خودکار پس از روشن شدن تلویزیون: غیرفعال";
    }

    private void confirmUnpair() {
        new AlertDialog.Builder(this)
            .setTitle("لغو اتصال تلویزیون")
            .setMessage("آیا مطمئن هستید که می‌خواهید اتصال این تلویزیون را قطع کرده و به صفحه دریافت کد ۶ رقمی برگردید؟")
            .setPositiveButton("بله، قطع اتصال", new DialogInterface.OnClickListener() {
                @Override
                public void onClick(DialogInterface dialog, int which) {
                    Prefs.clearPairing(BoardActivity.this);
                    goToPairing();
                }
            })
            .setNegativeButton("انصراف", null)
            .show();
    }

    private void updateStatusPill() {
        if (isOffline) {
            statusPillTv.setText("حالت آفلاین");
            statusPillTv.setTextColor(Color.parseColor("#FCA5A5"));
            statusPillTv.setBackground(roundBox("#33EF4444", "#EF4444", 12, 1));
        } else if (isStale) {
            statusPillTv.setText("آخرین نرخ ثبت‌شده");
            statusPillTv.setTextColor(Color.parseColor("#FCD34D"));
            statusPillTv.setBackground(roundBox("#33F59E0B", "#F59E0B", 12, 1));
        } else {
            statusPillTv.setText("متصل · زنده");
            statusPillTv.setTextColor(Color.parseColor("#34D399"));
            statusPillTv.setBackground(roundBox("#2610B981", "#10B981", 12, 1));
        }
    }

    private void applyPalette() {
        rootFrame.setBackgroundColor(Color.parseColor(palette.bg));
        boardRoot.setBackgroundColor(Color.parseColor(palette.bg));

        View header = boardRoot.findViewWithTag("header");
        if (header != null) header.setBackground(roundBox(palette.card, palette.border, 16, 1));

        View footer = boardRoot.findViewWithTag("footer");
        if (footer != null) footer.setBackground(roundBox(palette.card, palette.border, 12, 1));

        if (showcaseCol != null) showcaseCol.setBackground(roundBox(palette.card, palette.border, 16, 1));

        shopNameTv.setTextColor(Color.parseColor(palette.accent));
        cityTv.setTextColor(Color.parseColor(palette.text));
        contactTv.setTextColor(Color.parseColor(palette.muted));
        clockTv.setTextColor(Color.parseColor(palette.text));
        dateTv.setTextColor(Color.parseColor(palette.muted));
        weatherTv.setTextColor(Color.parseColor(palette.text));
        weatherTv.setBackground(roundBox(palette.cardAlt, palette.border, 12, 1));

        settingsBtn.setBackground(focusBox(palette.cardAlt, palette.border, palette.accent, 10));
        settingsBtn.setTextColor(Color.parseColor(palette.text));

        warningBannerTv.setBackground(roundBox("#33F59E0B", "#F59E0B", 10, 1));
        warningBannerTv.setTextColor(Color.parseColor(isDarkTheme ? "#FDE68A" : "#92400E"));

        productBadgeTv.setBackground(roundBox(palette.accent, palette.accent, 10, 1));
        productBadgeTv.setTextColor(Color.parseColor(palette.accentText));
        productTitleTv.setTextColor(Color.parseColor(palette.text));
        productMetaTv.setTextColor(Color.parseColor(palette.muted));
        productPriceTv.setTextColor(Color.parseColor(palette.accent));

        emptyTitleTv.setTextColor(Color.parseColor(palette.accent));
        emptyBodyTv.setTextColor(Color.parseColor(palette.muted));
        tickerTv.setTextColor(Color.parseColor(palette.text));
    }

    private String resolveEffectiveTheme(JSONObject obj, JSONObject settings) {
        if (settings == null) return "imperial-onyx";
        String base = nonEmpty(settings.optString("theme_mode", ""), "imperial-onyx");
        if (!settings.optBoolean("auto_theme_enabled", false)) return base;
        int dayMin = hhmmToMin(settings.optString("day_start_time", "07:00"), 420);
        int nightMin = hhmmToMin(settings.optString("night_start_time", "18:30"), 1110);
        int nowMin = obj.has("tehranMinutes") ? obj.optInt("tehranMinutes", PersianFmt.tehranMinutesNow()) : PersianFmt.tehranMinutesNow();
        boolean isDay = dayMin < nightMin
            ? (nowMin >= dayMin && nowMin < nightMin)
            : (nowMin >= dayMin || nowMin < nightMin);
        return isDay
            ? nonEmpty(settings.optString("day_theme_mode", ""), "light-modern")
            : nonEmpty(settings.optString("night_theme_mode", ""), "imperial-onyx");
    }

    private int hhmmToMin(String hhmm, int fallback) {
        try {
            String[] p = hhmm.split(":");
            return Integer.parseInt(p[0].trim()) * 60 + Integer.parseInt(p[1].trim());
        } catch (Throwable ignored) {
            return fallback;
        }
    }

    private ThemePalette buildPalette(String key) {
        if ("light-modern".equals(key) || "imperial-pearl".equals(key)) {
            return new ThemePalette(
                "#F8F5EE", "#FFFFFF", "#F3EEE2", "#E2D9C5", "#1C1917", "#57534E",
                "#B45309", "#FFFFFF", "#059669", "#DC2626", false
            );
        }
        if ("emerald-night".equals(key)) {
            return new ThemePalette(
                "#022C22", "#064E3B", "#065F46", "#0F766E", "#F8FAFC", "#A7F3D0",
                "#FBBF24", "#020617", "#34D399", "#FB7185", true
            );
        }
        if ("blue-ocean".equals(key)) {
            return new ThemePalette(
                "#021526", "#072A44", "#0B3A5D", "#1E4E79", "#F8FAFC", "#93C5FD",
                "#FBBF24", "#020617", "#34D399", "#FB7185", true
            );
        }
        if ("pure-black".equals(key)) {
            return new ThemePalette(
                "#000000", "#111111", "#1A1A1A", "#333333", "#FFFFFF", "#A3A3A3",
                "#F59E0B", "#000000", "#22C55E", "#F43F5E", true
            );
        }
        if ("rose-dark".equals(key)) {
            return new ThemePalette(
                "#1F0A14", "#2E101E", "#3B1527", "#6B2145", "#FFF1F2", "#FDA4AF",
                "#FBBF24", "#020617", "#34D399", "#FB7185", true
            );
        }
        return new ThemePalette(
            "#020617", "#0F172A", "#162033", "#334155", "#F8FAFC", "#94A3B8",
            "#F59E0B", "#020617", "#10B981", "#F43F5E", true
        );
    }

    private LinearLayout.LayoutParams wrapRight() {
        LinearLayout.LayoutParams lp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        lp.gravity = Gravity.RIGHT;
        return lp;
    }

    private LinearLayout.LayoutParams fullBtnLp(int topDp) {
        LinearLayout.LayoutParams lp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.MATCH_PARENT, ViewGroup.LayoutParams.WRAP_CONTENT);
        lp.topMargin = dp(topDp);
        return lp;
    }

    private TextView makeText(String s, float sp, boolean bold) {
        TextView tv = new TextView(this);
        tv.setText(s);
        tv.setTextSize(TypedValue.COMPLEX_UNIT_SP, sp);
        tv.setTypeface(bold ? fontBold : fontRegular);
        return tv;
    }

    private Button makeButton(String s, float sp, boolean bold) {
        Button b = new Button(this);
        b.setText(s);
        b.setAllCaps(false);
        b.setFocusable(true);
        b.setTextSize(TypedValue.COMPLEX_UNIT_SP, sp);
        b.setTypeface(bold ? fontBold : fontRegular);
        return b;
    }

    private GradientDrawable roundBox(String fillHex, String strokeHex, int radiusDp, int strokeDp) {
        GradientDrawable d = new GradientDrawable();
        d.setColor(Color.parseColor(fillHex));
        d.setCornerRadius(dp(radiusDp));
        d.setStroke(dp(strokeDp), Color.parseColor(strokeHex));
        return d;
    }

    private StateListDrawable focusBox(String fillHex, String strokeHex, String focusStrokeHex, int radiusDp) {
        StateListDrawable sld = new StateListDrawable();
        sld.addState(new int[] {android.R.attr.state_focused}, roundBox(fillHex, focusStrokeHex, radiusDp, 3));
        sld.addState(new int[] {android.R.attr.state_pressed}, roundBox(fillHex, focusStrokeHex, radiusDp, 3));
        sld.addState(new int[] {}, roundBox(fillHex, strokeHex, radiusDp, 1));
        return sld;
    }

    private String nonEmpty(String a, String b) {
        if (a != null && a.trim().length() > 0 && !"null".equals(a.trim())) return a.trim();
        return b == null ? "" : b.trim();
    }

    @Override
    public boolean onKeyDown(int keyCode, KeyEvent event) {
        if (keyCode == KeyEvent.KEYCODE_MENU || keyCode == KeyEvent.KEYCODE_SETTINGS) {
            showSettingsDialog();
            return true;
        }
        if (keyCode == KeyEvent.KEYCODE_BACK) {
            if (activeChartDialog != null && activeChartDialog.isShowing()) {
                activeChartDialog.dismiss();
                return true;
            }
            if (activeSettingsDialog != null && activeSettingsDialog.isShowing()) {
                activeSettingsDialog.dismiss();
                return true;
            }
            long now = System.currentTimeMillis();
            if (now - lastBackPressMs < 2000L) {
                finish();
            } else {
                lastBackPressMs = now;
                Toast.makeText(this, "برای خروج دوباره کلید بازگشت را بزنید.", Toast.LENGTH_SHORT).show();
            }
            return true;
        }
        return super.onKeyDown(keyCode, event);
    }

    @Override
    protected void onDestroy() {
        destroyed = true;
        ui.removeCallbacksAndMessages(null);
        bg.shutdownNow();
        if (activeChartDialog != null) {
            try { activeChartDialog.dismiss(); } catch (Throwable ignored) {}
        }
        if (activeSettingsDialog != null) {
            try { activeSettingsDialog.dismiss(); } catch (Throwable ignored) {}
        }
        if (headerQrIv != null) headerQrIv.setImageBitmap(null);
        if (emptyQrIv != null) emptyQrIv.setImageBitmap(null);
        if (noticeQrIv != null) noticeQrIv.setImageBitmap(null);
        if (productIv != null) productIv.setImageBitmap(null);
        headerQrBmp = null;
        emptyQrBmp = null;
        noticeQrBmp = null;
        currentProductBmp = null;
        super.onDestroy();
    }
}
