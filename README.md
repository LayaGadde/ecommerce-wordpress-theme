# Custom WordPress Ecommerce Theme

## 📌 Project Overview
This project is a custom WordPress ecommerce homepage theme built as part of a developer assessment.
The focus of this theme is dynamic content management, mobile-first layout, and CMS usability for non-technical users.

---

## 🧩 Features
- Custom WordPress theme
- Mobile-first homepage layout
- Dynamic sections using Advanced Custom Fields (ACF)
- WooCommerce product integration
- Clean and scalable code structure

---

## 🗂️ Theme Structure
custom-theme/
  │── style.css
  │── functions.php 
  │── header.php 
  │── footer.php 
  │── front-page.php
---

## 🧠 Dynamic Content Handling
The following homepage sections are managed dynamically via ACF:
- Announcement Bar
- Hero Section (Image, Title, CTA)
- Brand Logos (Repeater Field)
- New Arrivals (WooCommerce Products)

This allows business users to update content easily from the WordPress admin panel without code changes.

---

## ⚙️ Technical Notes
- The homepage layout is controlled using `front-page.php`
- WooCommerce products are fetched dynamically using `WP_Query`
- ACF is used to ensure a clean CMS experience

---

## ⚠️ Environment Note
Due to local environment constraints, the CMS behavior is demonstrated at code level.
However, the implementation follows real-world WordPress + ACF best practices.

---

## 👩‍💻 Author
**Laya Gadde**