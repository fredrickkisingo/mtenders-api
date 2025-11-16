# Project Deliverables Summary

This document summarizes the completed deliverables and improvements for inclusion on an invoice.

- Access Control & Security
  - Enabled role-based policy within the Banks module setup.
  - Server setup on AWS with segmented IP addresses, security hardening, database provisioning, and SSL enablement.

- Bid Bonds & Pricing
  - Implemented bid bond pricing at a fixed rate of 1 for pricing with a configurable switch to revert to the standard pricing model per client requirements.
  - Added minimum and maximum bid bond amount retrieval with appropriate end-user notifications.
  - High-amount bid bond notifications now route to delegated user emails.
  - Rectified viewing of uploaded bid bond documents.
  - Enabled document signatures; bid bonds can re-use signatures of authorized personnel.
  - Revamped bid bond templates to correctly display signatures and added extra details (bank and insurance).
  - Ensured all required details render in the bid bond template as per the defined bid bond document.
  - Added QR code verification functionality for bid bonds.

- Insurance & RFQ
  - Added insurance company functionality.
  - Enabled insurance companies within Request for Quote (RFQ) functionality.

- Notifications & Emails
  - Ensured quotes at the signup page are emailed for both performance bonds and bid bonds.
  - Added email notification when a user declines a performance bond.

- Payments & Integrations
  - Fixed issues in Safaricom Lipa na M-Pesa; payment flow now functions end-to-end.

- Performance & Infrastructure
  - Enabled Redis-based caching for improved system efficiency.
  - Optimized for minimal delay on initial screen load.

- UI/UX Improvements
  - Enhanced navigation with breadcrumb links enabling return to previous pages.
  - General UI enhancements to Mtenders.

- User & Profile
  - Ensured users can update their profiles.

- Referrals
  - Added referrals module.
  - Added referrals tracking dashboard.

- Company & Entities
  - Added support for extra company documents (e.g., KRA PIN).
  - Added Procuring Entities.

---
If you need this reformatted into a line-item invoice with effort estimates or cost breakdowns, please advise on the preferred template and rates.
