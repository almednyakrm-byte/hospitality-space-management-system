# نظام إدارة الأماكن للضيافة (الحجز، تتبع الجرد، دفع الفواتير)
==========================

### Overview & Project Purpose

نظام إدارة الأماكن للضيافة هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة الأماكن للضيافة من خلال توفير أدوات متكاملة للاستقبال والحجز وتتبع الجرد ودفع الفواتير. يهدف هذا النظام إلى تحسين تجربة العملاء وتحسين إدارة الأماكن للضيافة بشكل عام.

### Project Structure Mapping


.
├── docker-compose.yml
├── README.md
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── booking.py
│   │   ├── inventory.py
│   │   └── payment.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── booking.py
│   │   ├── inventory.py
│   │   └── payment.py
│   ├── schemas
│   │   ├── __init__.py
│   │   ├── booking.py
│   │   ├── inventory.py
│   │   └── payment.py
│   ├── services
│   │   ├── __init__.py
│   │   ├── booking.py
│   │   ├── inventory.py
│   │   └── payment.py
│   └── utils
│       ├── __init__.py
│       └── database.py
├── config
│   ├── __init__.py
│   └── settings.py
├── requirements.txt
└── tests
    ├── __init__.py
    └── test_app.py


### Step-by-Step Instructions on Running the Environment using Docker-compose up

1. **Install Docker and Docker Compose**: Ensure you have Docker and Docker Compose installed on your system. You can download them from the official Docker website.
2. **Clone the Repository**: Clone this repository to your local machine using Git.
3. **Navigate to the Project Directory**: Navigate to the project directory using the command `cd <project_directory>`.
4. **Build the Docker Images**: Run the command `docker-compose build` to build the Docker images.
5. **Start the Containers**: Run the command `docker-compose up` to start the containers.
6. **Access the Application**: Access the application by navigating to `http://localhost:5000` in your web browser.

### Listing of Modules, Tables, and Roles

#### Modules

* **Booking Module**: Handles booking-related operations, including creating, reading, updating, and deleting bookings.
* **Inventory Module**: Handles inventory-related operations, including creating, reading, updating, and deleting inventory items.
* **Payment Module**: Handles payment-related operations, including creating, reading, updating, and deleting payments.

#### Tables

* **bookings**: Stores booking information, including booking ID, customer ID, room ID, check-in date, and check-out date.
* **inventory**: Stores inventory information, including inventory ID, item name, quantity, and unit price.
* **payments**: Stores payment information, including payment ID, booking ID, payment method, and payment date.

#### Roles

* **Admin**: Has full access to all modules and tables.
* **Manager**: Has access to booking and inventory modules, but not payments.
* **User**: Has access to booking module only.

### Contact Developer Details

* **Name**: [Your Name]
* **Email**: [your_email@example.com](mailto:your_email@example.com)
* **Phone**: [Your Phone Number]
* **GitHub**: [Your GitHub Profile](https://github.com/your_github_username)

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
