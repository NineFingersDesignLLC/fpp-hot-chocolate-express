# Hot Chocolate Express — FPP beta plugin

Free FPP integration for the centralized Hot Chocolate Express hosting service. A registered show receives five free orders per local calendar day. An optional annual paid subscription removes the order cap. SMS delivery uses the software owner's Twilio account; no customer Cloudflare or Twilio account needed.

## Install (beta, not listed in the official directory)

1. In FPP, switch to the Developer UI level if necessary, open Content Setup > Plugin Manager, and paste the repository URL `https://github.com/NineFingersDesignLLC/fpp-hot-chocolate-express` in the custom plugin search field.
2. Install the plugin and open its settings/configuration page.
3. Click Register / get started free. Choose your show name and timezone on the hosted service, complete verification, enter your email/password and recovery phone, and verify the phone by SMS. Existing shows can migrate from their original owner access code.
4. Copy the public show URL from signup into the plugin. Save. The plugin provides links for show administration, delivery dashboard, visitor orders, and a copyable Remote Falcon button.

This beta targets FPP 9 and newer; live FPP compatibility must be tested before public rollout. The plugin requires no background service or extra packages, and no access to lighting controllers. It does not touch the show network. The cloud service is separate, uses HTTPS and is required for order processing. The public show link is saved per browser, not on the FPP filesystem.

## Privacy

The plugin sends no automatic telemetry and never stores owner credentials. The hosted service handles user-provided show settings, order quantities, optional marshmallows, guest vehicle descriptions and plates, and consented mobile details for notifications; precise visitor coordinates are checked but not retained. Public guest information is not visible to other shows. Only use the remote service for authorized shows. License or billing questions go through Show Administration.

## License

The lightweight integration plugin is MIT licensed. The hosted service is separately operated by NineFingers Design LLC. Paid service terms are separate.
