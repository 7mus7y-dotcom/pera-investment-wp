# Citizenship single template

Use the existing Türkiye post as the staging fixture. Build the new template as `single-citizenship.php` in the Pera Investment theme.

| Section | Existing source |
| --- | --- |
| Hero | WordPress post title and excerpt, ACF `hero_image` |
| Summary | `summary_heading`, `summary_text` |
| Key facts | `visa_free_countries`, `minimum_requirement`, `processing_time` |
| Benefits | `In_brief_heading`, `In_brief_text` |
| Eligibility | `Who_can_get_it_heading`, `Who_can_get_it_text` |
| Options | `options_heading`, `Options_text_summary`, `Options_text` |
| Application | `onboarding_text_summary`, `onboarding_process` |
| FAQ | `faq_text_summary`, `faq_text` |

Read the existing field names with their original capitalisation. Check the stored markup for options, application steps and FAQ on staging so the template can preserve lists and headings. Reuse Pera Property's layout, typography, cards and buttons where they fit.

The Bricks form sends an email and saves a submission. It accepts contact method, name, phone, email, country of residence, nationality and message. Carry the programme title through to the submission. Test delivery and storage with test data on staging.

Before activating the theme on staging, confirm where the citizenship post type is registered. Then compare the new page with the Bricks baseline at the same URL on mobile and desktop. Check both the enquiry link and the options link.

Keep raw exports, credentials, submission data and database dumps outside Git.
