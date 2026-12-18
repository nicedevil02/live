package ir.talalive.tv_legacy;

import android.content.Context;
import android.graphics.Canvas;
import android.graphics.Color;
import android.graphics.LinearGradient;
import android.graphics.Paint;
import android.graphics.Path;
import android.graphics.Shader;
import android.graphics.Typeface;
import android.view.View;
import java.util.ArrayList;
import java.util.List;
import org.json.JSONArray;
import org.json.JSONObject;

public final class ChartView extends View {
    private final List<Double> prices = new ArrayList<Double>();
    private final List<Long> timestamps = new ArrayList<Long>();
    private final List<String> shortLabels = new ArrayList<String>();
    private int decimals = 0;
    private int lineColor = Color.parseColor("#10B981");
    private int gridColor = Color.parseColor("#3394A3B8");
    private int labelColor = Color.parseColor("#94A3B8");
    private final Paint gridPaint = new Paint(Paint.ANTI_ALIAS_FLAG);
    private final Paint linePaint = new Paint(Paint.ANTI_ALIAS_FLAG);
    private final Paint areaPaint = new Paint(Paint.ANTI_ALIAS_FLAG);
    private final Paint dotPaint = new Paint(Paint.ANTI_ALIAS_FLAG);
    private final Paint textPaint = new Paint(Paint.ANTI_ALIAS_FLAG);

    public ChartView(Context context, Typeface typeface) {
        super(context);
        gridPaint.setStrokeWidth(1.5f);
        linePaint.setStyle(Paint.Style.STROKE);
        linePaint.setStrokeWidth(4.0f);
        linePaint.setStrokeCap(Paint.Cap.ROUND);
        linePaint.setStrokeJoin(Paint.Join.ROUND);
        textPaint.setTypeface(typeface);
        textPaint.setTextSize(20f);
    }

    public void setThemeColors(boolean isDark, int trendColor) {
        this.lineColor = trendColor;
        this.gridColor = isDark ? Color.parseColor("#2E94A3B8") : Color.parseColor("#2E475569");
        this.labelColor = isDark ? Color.parseColor("#94A3B8") : Color.parseColor("#475569");
        invalidate();
    }

    public void setSeries(JSONObject series) {
        prices.clear();
        timestamps.clear();
        shortLabels.clear();
        if (series != null) {
            decimals = series.optInt("decimals", 0);
            JSONArray pts = series.optJSONArray("points");
            if (pts != null) {
                for (int i = 0; i < pts.length(); i++) {
                    JSONObject p = pts.optJSONObject(i);
                    if (p == null) continue;
                    double pr = p.optDouble("price", 0);
                    if (pr > 0) {
                        prices.add(pr);
                        timestamps.add(p.optLong("ts", i));
                        String sh = p.optString("short", p.optString("label", ""));
                        shortLabels.add(sh);
                    }
                }
            }
        }
        invalidate();
    }

    @Override
    protected void onDraw(Canvas canvas) {
        super.onDraw(canvas);
        int w = getWidth();
        int h = getHeight();
        if (w <= 40 || h <= 40) return;

        if (prices.isEmpty()) {
            textPaint.setColor(labelColor);
            textPaint.setTextAlign(Paint.Align.CENTER);
            textPaint.setTextSize(24f);
            canvas.drawText("داده‌ای برای نمایش در این بازه زمانی یافت نشد.", w / 2f, h / 2f, textPaint);
            return;
        }

        float padLeft = 24f;
        float padRight = 148f;
        float padTop = 24f;
        float padBottom = 42f;
        float plotW = Math.max(40f, w - padLeft - padRight);
        float plotH = Math.max(40f, h - padTop - padBottom);

        double minP = prices.get(0);
        double maxP = prices.get(0);
        for (int i = 1; i < prices.size(); i++) {
            double v = prices.get(i);
            if (v < minP) minP = v;
            if (v > maxP) maxP = v;
        }
        double rawSpan = maxP - minP;
        double minSpan = Math.max(maxP * 0.0025, decimals > 0 ? 0.5 : 100.0);
        if (rawSpan < minSpan) {
            double mid = (maxP + minP) / 2.0;
            minP = mid - minSpan / 2.0;
            maxP = mid + minSpan / 2.0;
        } else {
            double pad = rawSpan * 0.12;
            minP = Math.max(0, minP - pad);
            maxP = maxP + pad;
        }
        double span = Math.max(1.0, maxP - minP);

        gridPaint.setColor(gridColor);
        textPaint.setColor(labelColor);
        textPaint.setTextSize(17f);
        textPaint.setTextAlign(Paint.Align.LEFT);
        for (int g = 0; g <= 4; g++) {
            float frac = g / 4f;
            float gy = padTop + plotH * frac;
            double val = maxP - span * frac;
            canvas.drawLine(padLeft, gy, w - padRight, gy, gridPaint);
            canvas.drawText(PersianFmt.formatNumber(val, decimals), w - padRight + 10f, gy + 6f, textPaint);
        }

        int count = prices.size();
        long t0 = timestamps.get(0);
        long t1 = timestamps.get(count - 1);
        boolean useTs = t1 > t0;

        float[] xs = new float[count == 1 ? 2 : count];
        float[] ys = new float[count == 1 ? 2 : count];
        for (int i = 0; i < count; i++) {
            double rx = useTs
                ? ((double) (timestamps.get(i) - t0) / (double) (t1 - t0))
                : (count > 1 ? ((double) i / (double) (count - 1)) : 0.5);
            xs[i] = (float) (padLeft + plotW * rx);
            ys[i] = (float) (padTop + ((maxP - prices.get(i)) / span) * plotH);
        }
        if (count == 1) {
            xs[1] = padLeft + plotW;
            ys[1] = ys[0];
        }

        Path linePath = new Path();
        linePath.moveTo(xs[0], ys[0]);
        for (int i = 1; i < xs.length; i++) {
            linePath.lineTo(xs[i], ys[i]);
        }

        Path areaPath = new Path(linePath);
        areaPath.lineTo(xs[xs.length - 1], padTop + plotH);
        areaPath.lineTo(xs[0], padTop + plotH);
        areaPath.close();

        int topCol = Color.argb(85, Color.red(lineColor), Color.green(lineColor), Color.blue(lineColor));
        int botCol = Color.argb(4, Color.red(lineColor), Color.green(lineColor), Color.blue(lineColor));
        areaPaint.setShader(new LinearGradient(0, padTop, 0, padTop + plotH, topCol, botCol, Shader.TileMode.CLAMP));
        canvas.drawPath(areaPath, areaPaint);

        linePaint.setColor(lineColor);
        canvas.drawPath(linePath, linePaint);

        float ex = xs[xs.length - 1];
        float ey = ys[ys.length - 1];
        dotPaint.setColor(Color.argb(70, Color.red(lineColor), Color.green(lineColor), Color.blue(lineColor)));
        canvas.drawCircle(ex, ey, 12f, dotPaint);
        dotPaint.setColor(lineColor);
        canvas.drawCircle(ex, ey, 6f, dotPaint);

        textPaint.setTextAlign(Paint.Align.CENTER);
        textPaint.setColor(labelColor);
        textPaint.setTextSize(16f);
        int ticks = Math.min(5, count);
        for (int k = 0; k < ticks; k++) {
            int idx = (ticks == 1) ? 0 : Math.round((float) k * (count - 1) / (float) (ticks - 1));
            String lbl = shortLabels.get(idx);
            if (lbl == null || lbl.length() == 0) continue;
            float lx = Math.max(padLeft + 36f, Math.min(w - padRight - 36f, xs[idx]));
            canvas.drawText(lbl, lx, padTop + plotH + 28f, textPaint);
        }
    }
}
