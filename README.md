# The Booth

<details>
<summary>Table of Contents</summary>

1. [Summary](#summary)
2. [Features](#features)
3. [Technologies](#technologies)
4. [What I Learned](#what-i-learned)
5. [Setup and Installation](#setup-and-installation)
6. [Team](#team)
7. [Contact](#contact)

</details>

## Summary
The Booth is an online clothing store with a **virtual try-on booth**: a customer uploads a photo of themselves, picks a shirt, and gets back an image of themselves wearing it. Built as the final project for CPS 5301 (Advanced Software Engineering) at Kean University, Fall 2023.

The try-on images come from a separate machine-learning service based on HR-VITON, kept in [virtualTryOn_theBooth](https://github.com/alexfishy12/virtualTryOn_theBooth). It needs a GPU, so it isn't part of this repo.

## Features
- **Virtual try-on**: the customer's photo and the chosen garment go to the try-on service, and the result is shown on the product page.
- **Storefront**: products with colors, sizes, multiple images and customer reviews.
- **Customer accounts**: registration, login, cart, checkout and purchase history.
- **Manager tools**: add products and review order history.
- **Admin tools**: register managers and edit employees.
- **Database design**: 14 related tables plus stored procedures; the EER diagram is in `_sql/`.
- **Continuous deployment**: a GitHub Actions workflow published every push to Azure App Service.

## Technologies
- PHP and MySQL (stored procedures)
- HTML, CSS, JavaScript and Bootstrap
- Python try-on service (HR-VITON) on a GPU server
- GitHub Actions and Azure App Service

## What I Learned
- **Working as a team on one codebase**: feature branches and pull requests across four developers.
- **Connecting a web app to a machine-learning service**: sending images to a separate server and handling slow responses.
- **Relational modeling**: products with many colors, sizes and images, and orders with many products.
- **CI/CD**: automatic deployment to the cloud on every push.

## Setup and Installation
1. Clone the repo: `git clone https://github.com/alexfishy12/thebooth.git`
2. Create a MySQL database and run `_sql/database_schema.sql`, then `_sql/stored_procedures.sql`.
3. Set the database connection through environment variables: `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`.
4. Serve the folder with PHP and Apache (or `php -S localhost:8000`) and open `index.html`.
5. For the try-on booth, run the service from [virtualTryOn_theBooth](https://github.com/alexfishy12/virtualTryOn_theBooth) and point `_js/try_on_booth.js` at it.

## Team
Alexander Fisher, with [@Healiam](https://github.com/Healiam), [@nighting4ley](https://github.com/nighting4ley) and [@tzuhan2424](https://github.com/tzuhan2424).

## Contact
- Alexander J. Fisher - alexfisher0330@gmail.com
- LinkedIn - www.linkedin.com/in/alexjfisher
