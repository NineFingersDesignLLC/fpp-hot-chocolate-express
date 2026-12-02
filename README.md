# Hot Chocolate Express — Personal FPP plugin

Personal control panel for Rapp Family Christmas. Customer signup and commercial licensing are paused. This plugin provides shortcuts to the existing hosted personal edition; the Cloudflare Worker and database handle orders, geofencing, serving hours and optional Twilio notifications. It does not run a server on FPP or modify playback.

## Install / update

1. Open FPP Content Setup > Plugin Manager.
2. In Developer UI mode if necessary, use the repository URL `https://github.com/NineFingersDesignLLC/fpp-hot-chocolate-express` for a new installation, or update your existing installation.
3. Open Content Setup > Hot Chocolate Express.
4. Select Show Administration, Delivery Dashboard, Visitor Ordering or SMS Preferences. The hosted administrator password is required for administration; the delivery dashboard shares the same hosted sign-in.

The page also includes a copyable Remote Falcon visitor URL and button HTML. No account signup, owner code, license key, extra packages or background service is needed. The FPP interface stays on the local network; guest access uses the hosted HTTPS visitor page.

## Privacy and access

This plugin stores no credentials, sends no automatic telemetry and has no access to lighting controllers. The hosted service handles order information, consented mobile details and sign-in. See its public Privacy Policy and SMS Terms links in the plugin. The repository is an integration source repository; it contains no Cloudflare or Twilio secrets.

## License

MIT — see LICENSE.
