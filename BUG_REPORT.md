# Bug Report

**File:** `admin/settings.php`

**Line(s):** 105 and 183

**Description:** The `src` attribute of the `<img>` tag is using a relative path that is incorrect in the context of the admin directory. This results in broken images in the admin settings page. The `src` attribute should be `../assets/images/`, but it's missing the `assets/images` part.

**Impact:** The admin user cannot see the preview of the featured images, making it difficult to manage the company profile's appearance.

**Fix Strategy:** I'll correct the image paths by adding `../assets/images/` to the `src` attribute.
