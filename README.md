# Laravel Take-Home Assignment

## Assignment: Event Ticketing and Merchandise Store

Create a Laravel-based web application for a fictional music festival that allows users to view event information, purchase tickets, and buy merchandise. This project should showcase your skills in various aspects of Laravel development.

---

## Requirements

### Models and Migrations
- Create models and migrations for **Events** with fields for date, time, venue, and performers.
- Implement relationships between events, performers, and categories.

### Blade Components
- Develop a custom Blade component for displaying event information, including a countdown timer to the event date.
- Create another component for showcasing featured performers with their images and bios.

### Third-party API Integration
- Integrate with the Spotify API to display top tracks for performers on their respective event pages.
- Use Laravel's HTTP client for API requests and implement caching for API responses.

### Frontend and Theming
- Use Laravel Mix to compile and manage frontend assets.
- The frontend can be very basic Bootstrap elements; it just needs to be functional.

### Performance and Security
- Implement caching for the event listings and API calls using Laravel's cache system.
- Add basic security measures, including CSRF protection and input validation.
- Use Laravel's authentication system for user management.

---

## E-commerce: Payment and Discount Codes

### Payment Gateway Integration (Sandbox Mode)
- Integrate a payment gateway (Stripe, PayPal, or any other) in **sandbox/test mode** for ticket and merchandise purchases.
- Implement the following:
  - Payment initiation from the checkout page.
  - Handling of payment success and failure callbacks.
  - Update order/payment status based on payment result.
  - Use environment variables for credentials and provide setup instructions for sandbox testing.

### Discount Codes
- Allow users to apply discount codes during checkout.
- Implement logic to validate discount codes and adjust the final payment amount accordingly.
- Store discount usage in the database to prevent reuse if applicable.

---

## Bonus Points
- Implement a RESTful API using Laravel's API resources for retrieving event information.
- Implement Laravel Horizon for queue management (for background jobs like sending ticket confirmation emails).

---

## Submission Guidelines
- Create a new branch **development** in the repository and commit the code.
- Include a README.md file with:
  - Setup instructions, including how to run migrations and seed the database.
  - Any packages or dependencies required.
  - A brief explanation of your approach to the project.
- If possible, provide a live demo link or instructions for setting up a local environment.

---

## Evaluation Criteria
- Code quality, structure, and adherence to Laravel best practices.
- Effective use of Laravel features (Eloquent ORM, middleware, service providers, etc.).
- Implementation of required features (models, Blade components, etc.).
- E-commerce integration and payment processing.
- Implementation of discount code logic.
- Overall user experience and design considerations.
- Security and performance optimizations.
- Proper use of Laravel's testing features.

---

**Good luck! We look forward to reviewing your submission.**
