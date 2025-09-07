# 🚀 Symfony API Project

This is a **REST API built with Symfony Framework** that provides **user authentication** and **product management** with **JWT security** and a **24-hour one-time access token**.

---

## ✨ Features

  - 👤 **User Management**
  - Register new users
  - Login with JWT authentication

- 📦 **Product Management**
  - Create product (only logged-in users)
  - Fetch product list
  - Update product
  - Delete product

- 🔑 **Special Token**
  - Generate a **24-hour token** (valid for fetching users)
  - Use token to fetch **all registered users**

---

## ⚙️ Installation & Setup

### 🔹 1. Create New Project
```bash
symfony new job_stake
cd job_stake
composer require symfony/security-bundle
composer require lexik/jwt-authentication-bundle
composer require api
```

### 🔹 2. Create User entity
```bash
php bin/console make:entity
```
### 🔹 3. Create & Run migration
```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

### 🔹 4. Generate JWT security key
```bash
php bin/console lexik:jwt:generate-keypair
```
### 🔹 5. Clear Caches
```bash
php bin/console cache:clear
```

### 🔹 6. Run the server
```bash
symfony server:start
```

### 🔹 7. User routes
|Method|Route|Description|
| --- | --- | --- |
| `POST` | /api/register.json | Register User |
| `POST` | /api/login.json | Login User |

### 🔹 8. Products Routes
|Method|Route|Description|
| --- | --- | --- |
| `GET` | /api/products.json | To Fetch all products |
| `GET` | /api/products/{id}.json | To Fetch any particular product |
| `POST` | /api/products.json | Create Product |
| `PUT` | /api/products.json | Update entry |
| `PATCH` | /api/products.json | Update field |
| `DELETE` | /api/products/{id} | Delete product |

Make sure add JWT token in headers in format Bearer jwt_token
