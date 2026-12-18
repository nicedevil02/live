package ir.talalive.tv_legacy;

import android.app.Activity;
import android.content.Intent;
import android.graphics.Bitmap;
import android.graphics.Color;
import android.graphics.Typeface;
import android.graphics.drawable.GradientDrawable;
import android.os.Bundle;
import android.os.Handler;
import android.os.Looper;
import android.util.TypedValue;
import android.view.Gravity;
import android.view.View;
import android.view.ViewGroup;
import android.view.WindowManager;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.TextView;
import org.json.JSONObject;

public class PairingActivity extends Activity {
    private final Handler ui = new Handler(Looper.getMainLooper());
    private Typeface fontRegular;
    private Typeface fontBold;
    private TextView codeView;
    private TextView statusView;
    private ImageView qrView;
    private Button retryBtn;
    private String sessionCode = "";
    private volatile boolean destroyed = false;

    private final Runnable pollTask = new Runnable() {
        @Override
        public void run() {
            if (destroyed || sessionCode.length() == 0) return;
            new Thread(new Runnable() {
                @Override
                public void run() {
                    final JSONObject st = ApiClient.checkPairingStatus(PairingActivity.this, sessionCode);
                    if (destroyed) return;
                    if (st != null && st.optBoolean("paired", false)) {
                        final String username = st.optString("username", "").trim();
                        final String token = st.optString("device_token", st.optString("token", "")).trim();
                        if (username.length() > 0) {
                            Prefs.savePairing(PairingActivity.this, username, token);
                            ui.post(new Runnable() {
                                @Override
                                public void run() {
                                    if (!destroyed) openBoard();
                                }
                            });
                            return;
                        }
                    }
                    ui.postDelayed(pollTask, 3000);
                }
            }).start();
        }
    };

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        getWindow().addFlags(WindowManager.LayoutParams.FLAG_KEEP_SCREEN_ON);

        if (Prefs.getUsername(this).length() > 0) {
            openBoard();
            return;
        }

        fontRegular = loadFont("fonts/Vazirmatn-Regular.ttf", Typeface.NORMAL);
        fontBold = loadFont("fonts/Vazirmatn-Bold.ttf", Typeface.BOLD);

        setContentView(buildUi());
        startSession();
    }

    private void openBoard() {
        Intent i = new Intent(this, BoardActivity.class);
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

    private View buildUi() {
        LinearLayout root = new LinearLayout(this);
        root.setOrientation(LinearLayout.HORIZONTAL);
        root.setGravity(Gravity.CENTER);
        root.setBackgroundColor(Color.parseColor("#020617"));
        root.setPadding(dp(44), dp(30), dp(44), dp(30));

        // Left: QR Card
        LinearLayout qrCard = new LinearLayout(this);
        qrCard.setOrientation(LinearLayout.VERTICAL);
        qrCard.setGravity(Gravity.CENTER);
        qrCard.setBackground(roundBox("#0F172A", "#66F59E0B", 24, 2));
        qrCard.setPadding(dp(26), dp(26), dp(26), dp(26));

        TextView qrTitle = text("اسکن سریع با گوشی", 18, "#FBBF24", true);
        qrTitle.setGravity(Gravity.CENTER);
        qrCard.addView(qrTitle);

        qrView = new ImageView(this);
        qrView.setBackgroundColor(Color.WHITE);
        qrView.setPadding(dp(10), dp(10), dp(10), dp(10));
        LinearLayout.LayoutParams qrLp = new LinearLayout.LayoutParams(dp(210), dp(210));
        qrLp.topMargin = dp(16);
        qrLp.bottomMargin = dp(14);
        qrCard.addView(qrView, qrLp);

        TextView urlHint = text("talalive.ir/tv", 14, "#94A3B8", true);
        urlHint.setGravity(Gravity.CENTER);
        qrCard.addView(urlHint);

        LinearLayout.LayoutParams leftLp = new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 0.38f);
        leftLp.rightMargin = dp(28);
        root.addView(qrCard, leftLp);

        // Right: 6-digit code & steps
        LinearLayout right = new LinearLayout(this);
        right.setOrientation(LinearLayout.VERTICAL);
        right.setGravity(Gravity.RIGHT | Gravity.CENTER_VERTICAL);

        TextView badge = text("نسخه سبک اندروید ۵ به بالا · طلالایو TV", 13, "#FBBF24", true);
        badge.setBackground(roundBox("#26F59E0B", "#66F59E0B", 16, 1));
        badge.setPadding(dp(14), dp(6), dp(14), dp(6));
        right.addView(badge, wrapRight());

        TextView title = text("جفت‌سازی تابلوی هوشمند طلا", 30, "#F8FAFC", true);
        LinearLayout.LayoutParams tLp = wrapRight();
        tLp.topMargin = dp(14);
        right.addView(title, tLp);

        statusView = text("در حال دریافت کد فعال‌سازی از سرور طلالایو...", 15, "#CBD5E1", false);
        LinearLayout.LayoutParams sLp = wrapRight();
        sLp.topMargin = dp(8);
        right.addView(statusView, sLp);

        codeView = text("------", 46, "#FBBF24", true);
        codeView.setGravity(Gravity.CENTER);
        codeView.setBackground(roundBox("#0F172A", "#F59E0B", 20, 2));
        codeView.setPadding(dp(28), dp(14), dp(28), dp(14));
        codeView.setLetterSpacing(0.22f);
        LinearLayout.LayoutParams cLp = wrapRight();
        cLp.topMargin = dp(18);
        right.addView(codeView, cLp);

        TextView step1 = text("۱. با گوشی وارد پنل مدیریت طلالایو بخش «تلویزیون‌های من» شوید.", 14, "#CBD5E1", false);
        LinearLayout.LayoutParams st1Lp = wrapRight();
        st1Lp.topMargin = dp(18);
        right.addView(step1, st1Lp);

        TextView step2 = text("۲. کد ۶ رقمی بالا را وارد کنید یا بارکد سمت چپ را اسکن نمایید.", 14, "#CBD5E1", false);
        LinearLayout.LayoutParams st2Lp = wrapRight();
        st2Lp.topMargin = dp(8);
        right.addView(step2, st2Lp);

        retryBtn = new Button(this);
        retryBtn.setText("دریافت کد جدید / تلاش مجدد");
        retryBtn.setTypeface(fontBold);
        retryBtn.setTextColor(Color.parseColor("#020617"));
        retryBtn.setBackground(roundBox("#F59E0B", "#FBBF24", 12, 1));
        retryBtn.setPadding(dp(20), dp(10), dp(20), dp(10));
        retryBtn.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                startSession();
            }
        });
        LinearLayout.LayoutParams bLp = wrapRight();
        bLp.topMargin = dp(20);
        right.addView(retryBtn, bLp);

        root.addView(right, new LinearLayout.LayoutParams(0, ViewGroup.LayoutParams.WRAP_CONTENT, 0.62f));
        return root;
    }

    private void startSession() {
        ui.removeCallbacks(pollTask);
        statusView.setText("در حال دریافت کد فعال‌سازی از سرور طلالایو...");
        codeView.setText("------");
        retryBtn.setEnabled(false);

        new Thread(new Runnable() {
            @Override
            public void run() {
                final JSONObject sess = ApiClient.createPairingSession(PairingActivity.this);
                if (destroyed) return;
                if (sess != null && sess.optString("activation_code", "").length() > 0) {
                    final String code = sess.optString("activation_code", "");
                    final String sId = sess.optString("session_code", "");
                    sessionCode = sId;

                    Bitmap bmp = null;
                    try {
                        bmp = QrMatrix.encodeToBitmap("https://talalive.ir/p/" + code, 420);
                    } catch (Throwable ignored) {}
                    final Bitmap qrBmp = bmp;

                    ui.post(new Runnable() {
                        @Override
                        public void run() {
                            if (destroyed) return;
                            retryBtn.setEnabled(true);
                            codeView.setText(code);
                            statusView.setText("کد فعال‌سازی آماده است. منتظر تایید از پنل موبایل شما...");
                            if (qrBmp != null) {
                                qrView.setImageBitmap(qrBmp);
                            }
                            ui.postDelayed(pollTask, 3000);
                        }
                    });
                } else {
                    ui.post(new Runnable() {
                        @Override
                        public void run() {
                            if (destroyed) return;
                            retryBtn.setEnabled(true);
                            statusView.setText("خطا در ارتباط با سرور طلالایو. اتصال اینترنت را بررسی کنید و دوباره تلاش کنید.");
                        }
                    });
                }
            }
        }).start();
    }

    private LinearLayout.LayoutParams wrapRight() {
        LinearLayout.LayoutParams lp = new LinearLayout.LayoutParams(
            ViewGroup.LayoutParams.WRAP_CONTENT,
            ViewGroup.LayoutParams.WRAP_CONTENT
        );
        lp.gravity = Gravity.RIGHT;
        return lp;
    }

    private TextView text(String s, float sp, String hex, boolean bold) {
        TextView tv = new TextView(this);
        tv.setText(s);
        tv.setTextSize(TypedValue.COMPLEX_UNIT_SP, sp);
        tv.setTextColor(Color.parseColor(hex));
        tv.setTypeface(bold ? fontBold : fontRegular);
        return tv;
    }

    private GradientDrawable roundBox(String fillHex, String strokeHex, int radiusDp, int strokeDp) {
        GradientDrawable d = new GradientDrawable();
        d.setColor(Color.parseColor(fillHex));
        d.setCornerRadius(dp(radiusDp));
        d.setStroke(dp(strokeDp), Color.parseColor(strokeHex));
        return d;
    }

    private int dp(int v) {
        return Math.round(v * getResources().getDisplayMetrics().density);
    }

    @Override
    protected void onDestroy() {
        destroyed = true;
        ui.removeCallbacksAndMessages(null);
        super.onDestroy();
    }
}
