# Monte Napoleone + Thank You Page — WordPress landing theme

An Arabic (RTL) one-page WordPress theme built from the *Monte Napoleone Landing Page* design by Reportage Egypt. You can change every text, image, list and color without touching code. Each form's fields and the emails that receive its submissions are managed from the dashboard.

## Install

1. Download **`monte-napoleone-thankyou.zip`** from this repository.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, choose the zip, then click **Install** and **Activate**.
3. The landing page appears on the home page automatically.

The theme is called **“Monte Napoleone + Thank You Page”** (folder `monte-napoleone-thankyou`) and has its own preview image, so it installs **next to** the earlier “Monte Napoleone Landing” theme instead of replacing it. When you activate it for the first time, it copies the Customizer settings (texts, images, colors) from the earlier theme. Form settings and Leads are shared by both themes. After checking the site, you can delete the old “Monte Napoleone Landing” theme.

## Edit the page content: Appearance → Customize → *Landing Page (Monte Napoleone)*

| Section | What you can change |
|---|---|
| 1. General | Accent colors, WhatsApp number and pre-filled message, button texts, floating WhatsApp button |
| 2. Header | Logo and menu links (you can also assign a WordPress menu to the *Header menu* location) |
| 3. Hero | Background image, project logo, title, subtitle, paragraph, facts bar (add, remove or reorder items) |
| 4. About | Show/hide, number, headings, paragraph, stats boxes, two images |
| 5. Features | Feature cards: title, text, icon (18 built-in icons, or upload your own), highlighted card |
| 6. Location | Distance cards, map image, optional Google Maps link |
| 7. Units | Unit cards (type, price, image), price label, currency, note bar |
| 8. Payment | Plan cards |
| 9. Gallery | Slides (image, caption, cover/contain), autoplay speed |
| 10. Registration | Show/hide, number, headings |
| 11. Footer | Logo, tagline, copyright (`{year}` is replaced with the current year) |

In every list you can add, duplicate, delete and drag items to reorder them.

## Forms and email: Dashboard → *Landing Forms*

There are two forms: the **main registration section** and the **popup** that opens from every "سجل الآن" button. For each form you can set:

- **Fields:** add, remove and drag to reorder. Types: text, email, phone, number, long text, dropdown, radio, checkboxes, date and hidden. Each field can be required or optional, and full or half width.
- **Texts:** title, intro, button, consent note, success title and message. Placeholders such as `{first_name}`, or any field key (for example `{phone}`), are filled in automatically.
- **Email:** recipients (several, comma separated), CC, BCC and subject.
- **Auto-reply** to the visitor (needs an Email field).
- **Redirect** to a thank-you page after submitting (useful for ad conversion tracking).

You can also place either form on any page with the shortcode `[mn_form id="register"]` or `[mn_form id="popup"]`.

**Email & SMTP**: set the sender name and address, the default country code (used to build WhatsApp links in emails), SMTP details (recommended so emails don't go to spam), and the validation messages visitors see. This page also has a test-email button.

**Leads**: every submission is also saved here, including the page URL and UTM/gclid/fbclid campaign parameters. A copy is kept even if the email fails. You can **export everything to CSV**, and Arabic displays correctly in Excel.

Spam protection uses a hidden honeypot field, a minimum time to fill in the form and a limit per IP. It works with page-caching plugins. After a successful submission the theme fires `dataLayer` (`mn_lead`), Meta Pixel `Lead` and GA4 `generate_lead` events if those trackers are installed.

## Thank You page: `/thank-you`

After any registration form is submitted successfully (main section form, the popup opened from every “سجل الآن” button, the mobile bar, or a `[mn_form]` shortcode), the visitor is redirected to **`https://<your-domain>/thank-you/`**. The redirect only happens after the server has validated the data, sent the email and saved the lead. If a field is missing or invalid, or the submission fails, the visitor stays on the form and sees the error message.

- The page uses the provided *Monte Napoleone Thank You* design as-is, without the site header or footer. It is set to `noindex` so search engines don't list it. Tracking codes added by plugins (Meta Pixel, GTM, GA4) still load on it, which makes it a reliable conversion page.
- No WordPress page needs to be created; the theme serves this URL itself. If **Settings → Permalinks** is set to “Plain”, the page is served at `/?mn_thank_you=1` instead, so choose any other permalink setting to use `/thank-you`.
- The WhatsApp button uses the number from **Customize → General**.

## WhatsApp click tracking (Google Tag Manager)

Every WhatsApp button has the class **`mn-wa-btn`**, plus a class saying where it is: `mn-wa--header`, `mn-wa--hero`, `mn-wa--overview`, `mn-wa--features`, `mn-wa--location`, `mn-wa--units`, `mn-wa--payment`, `mn-wa--register`, `mn-wa--footer`, `mn-wa--float`, `mn-wa--mobile-bar`, `mn-wa--form-success`, `mn-wa--popup-success` or `mn-wa--thank-you`. The icon and text inside each button ignore clicks, so a click always registers on the button and `{{Click Classes}}` never comes back empty.

GTM trigger: **Click - All Elements**, fire on *Some Clicks* where **`Click Classes` contains `mn-wa-btn`**.

## Note about images

The design export only contained the hero, facade (day and night) and map photos. The other unit and gallery photos (aerial view, master plan, streets, etc.) were not included in the file. The theme uses the available photos as placeholders. Upload the real photos in **Customize → Units** and **Customize → Gallery**.
