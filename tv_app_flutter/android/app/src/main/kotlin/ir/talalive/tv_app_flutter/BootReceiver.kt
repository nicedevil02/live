package ir.talalive.tv_app_flutter

import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent

class BootReceiver : BroadcastReceiver() {
    override fun onReceive(context: Context, intent: Intent) {
        val action = intent.action ?: return
        if (action == Intent.ACTION_BOOT_COMPLETED ||
            action == "android.intent.action.QUICKBOOT_POWERON" ||
            action == "com.htc.intent.action.QUICKBOOT_POWERON"
        ) {
            val nativePrefs = context.getSharedPreferences("talalive_native_prefs", Context.MODE_PRIVATE)
            val autoLaunch = nativePrefs.getBoolean("auto_launch_on_boot", false)
            if (!autoLaunch) return

            val flutterPrefs = context.getSharedPreferences("FlutterSharedPreferences", Context.MODE_PRIVATE)
            val username = flutterPrefs.getString("flutter.tv_username", null)
            if (username.isNullOrBlank()) return

            val launchIntent = Intent(context, MainActivity::class.java).apply {
                addFlags(Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TOP)
            }
            try {
                context.startActivity(launchIntent)
            } catch (_: Exception) {
            }
        }
    }
}
