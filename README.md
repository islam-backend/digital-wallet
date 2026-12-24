# What it does
- the project is aiming to receive and sending money 
- receive a webhook from known banks and process it well to extract information from it 
- sending money by entering the data from the user and then generate XML (this is not the code now but this is by understanding the brief well)

# How to run
- by having php 8.4, MySQL, Composer
- `cp .env.example .env`
- `composer install`
- `php artisan key:generate`
- `php artisan migrate`
- and last command is `php artisan queue:work`

# How to run tests
- `php artisan test`
- to know all tests failed 😊 and one of them successes by luck 🫣

# Docs
- **docs/requirements.md:** all requirements extracted from the brief
- **docs/assumptions.md:** assumptions i made and facts that already exists
- **docs/findings.md:** problems found in the code and how to fix
- **docs/traceability.md:** link every requirement with its test if found to make sure that every requirement have the evidence of its exist
