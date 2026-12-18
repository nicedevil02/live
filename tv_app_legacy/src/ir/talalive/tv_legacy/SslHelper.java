package ir.talalive.tv_legacy;

import android.content.Context;
import java.io.InputStream;
import java.net.HttpURLConnection;
import java.security.KeyStore;
import java.security.cert.Certificate;
import java.security.cert.CertificateFactory;
import java.security.cert.X509Certificate;
import java.util.ArrayList;
import java.util.Arrays;
import java.util.List;
import javax.net.ssl.HttpsURLConnection;
import javax.net.ssl.SSLContext;
import javax.net.ssl.SSLSocketFactory;
import javax.net.ssl.TrustManager;
import javax.net.ssl.TrustManagerFactory;
import javax.net.ssl.X509TrustManager;

/**
 * Combines the Android system trust store with bundled ISRG Root X1 so
 * Android 5.0/5.1/6.0/7.0 devices validate Let's Encrypt HTTPS safely.
 */
public final class SslHelper {
    private static volatile SSLSocketFactory cachedFactory;

    private SslHelper() {}

    public static void apply(HttpURLConnection conn, Context context) {
        if (!(conn instanceof HttpsURLConnection)) {
            return;
        }
        SSLSocketFactory factory = getFactory(context);
        if (factory != null) {
            ((HttpsURLConnection) conn).setSSLSocketFactory(factory);
        }
    }

    private static SSLSocketFactory getFactory(Context context) {
        if (cachedFactory != null) {
            return cachedFactory;
        }
        synchronized (SslHelper.class) {
            if (cachedFactory != null) {
                return cachedFactory;
            }
            try {
                X509TrustManager systemTm = defaultTrustManager(null);
                KeyStore extraKs = KeyStore.getInstance(KeyStore.getDefaultType());
                extraKs.load(null, null);

                CertificateFactory cf = CertificateFactory.getInstance("X.509");
                InputStream is = context.getApplicationContext().getResources().openRawResource(R.raw.isrg_root_x1);
                try {
                    Certificate cert = cf.generateCertificate(is);
                    extraKs.setCertificateEntry("isrg_root_x1", cert);
                } finally {
                    is.close();
                }

                X509TrustManager extraTm = defaultTrustManager(extraKs);
                final X509TrustManager[] managers = new X509TrustManager[] { systemTm, extraTm };
                X509TrustManager combined = new X509TrustManager() {
                    @Override
                    public void checkClientTrusted(X509Certificate[] chain, String authType) throws java.security.cert.CertificateException {
                        java.security.cert.CertificateException last = null;
                        for (X509TrustManager tm : managers) {
                            try {
                                tm.checkClientTrusted(chain, authType);
                                return;
                            } catch (java.security.cert.CertificateException e) {
                                last = e;
                            }
                        }
                        if (last != null) throw last;
                    }

                    @Override
                    public void checkServerTrusted(X509Certificate[] chain, String authType) throws java.security.cert.CertificateException {
                        java.security.cert.CertificateException last = null;
                        for (X509TrustManager tm : managers) {
                            try {
                                tm.checkServerTrusted(chain, authType);
                                return;
                            } catch (java.security.cert.CertificateException e) {
                                last = e;
                            }
                        }
                        if (last != null) throw last;
                    }

                    @Override
                    public X509Certificate[] getAcceptedIssuers() {
                        List<X509Certificate> all = new ArrayList<X509Certificate>();
                        for (X509TrustManager tm : managers) {
                            X509Certificate[] issuers = tm.getAcceptedIssuers();
                            if (issuers != null) {
                                all.addAll(Arrays.asList(issuers));
                            }
                        }
                        return all.toArray(new X509Certificate[0]);
                    }
                };

                SSLContext ctx = SSLContext.getInstance("TLS");
                ctx.init(null, new TrustManager[] { combined }, null);
                cachedFactory = ctx.getSocketFactory();
            } catch (Throwable ignored) {
                cachedFactory = null;
            }
            return cachedFactory;
        }
    }

    private static X509TrustManager defaultTrustManager(KeyStore ks) throws Exception {
        TrustManagerFactory tmf = TrustManagerFactory.getInstance(TrustManagerFactory.getDefaultAlgorithm());
        tmf.init(ks);
        for (TrustManager tm : tmf.getTrustManagers()) {
            if (tm instanceof X509TrustManager) {
                return (X509TrustManager) tm;
            }
        }
        throw new IllegalStateException("No X509TrustManager found");
    }
}
