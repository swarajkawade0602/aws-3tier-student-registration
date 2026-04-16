# AWS 3-Tier Architecture – Student Registration System

## 📌 Project Overview

This project demonstrates the implementation of a **3-tier architecture on AWS** for a student registration system. The architecture separates the application into three layers: **Web Tier, Application Tier, and Database Tier**, ensuring scalability, security, and high availability.

Users can submit their details through a frontend form, which is processed by a backend PHP application and stored in an Amazon RDS MySQL database.

---

## 🏗️ Architecture Description

### 🔹 Web Tier

* Hosted on EC2 instances
* Uses **NGINX** to serve static content (HTML)
* Configured as a **reverse proxy**
* Forwards PHP requests to the application tier via an internal load balancer

### 🔹 Application Tier

* Hosted on EC2 instances
* Runs **PHP-based backend logic**
* Processes form submissions
* Interacts with the database tier

### 🔹 Database Tier

* **Amazon RDS (MySQL)**
* Stores student registration data securely
* Accessible only from the application tier

---

## 🔁 Request Flow

1. User accesses the application via browser
2. Request goes to **Public Application Load Balancer**
3. Forwarded to **Web Tier (NGINX server)**
4. Static content is served directly
5. PHP requests are forwarded to **Internal Load Balancer**
6. Internal ALB routes to **Application Tier**
7. Application server processes request and interacts with **RDS**
8. Response is sent back to the user

---

## ⚙️ AWS Services Used

* Amazon EC2
* Application Load Balancer (Public & Internal)
* Auto Scaling Groups (Web & App Tier)
* Amazon RDS (MySQL)
* Security Groups

---

## 🔐 Security Implementation

* **Web Tier**: Open to internet (HTTP – Port 80)
* **Application Tier**: Only accessible from Web Tier / Internal ALB
* **Database Tier**: Only accessible from Application Tier
* Implemented **least privilege access** using Security Groups
* No direct public access to backend or database layers

---

## 🚀 Features

* Scalable architecture using Auto Scaling Groups
* Load distribution using Application Load Balancers
* Reverse proxy setup using NGINX
* Secure communication between tiers
* Real-time database interaction

---

## 🧪 Testing & Validation

* Verified application using browser and `curl`
* Tested internal and external load balancer routing
* Debugged HTTP errors such as:

  * **503 Service Unavailable**
  * **504 Gateway Timeout**
* Validated database connectivity from EC2 instances

---

## ⚠️ Challenges Faced

* Incorrect target group configuration causing 503 errors
* NGINX misconfiguration leading to 504 timeout
* RDS connection issues due to security group restrictions
* Debugging internal load balancer routing

---

## 🛠️ Setup Steps (High-Level)

1. Launch EC2 instances for Web and App tiers
2. Install and configure NGINX on Web Server
3. Deploy PHP application on App Server
4. Create RDS MySQL instance and configure connectivity
5. Configure Security Groups for all tiers
6. Create Target Groups for Web and App tiers
7. Create Public and Internal Application Load Balancers
8. Configure NGINX reverse proxy to forward PHP requests
9. Validate end-to-end connectivity

---

## 📌 Future Enhancements

* Create custom VPC with public and private subnets
* Implement CI/CD pipeline for automated deployment
* Add HTTPS using SSL certificates (ACM)
* Add monitoring using CloudWatch

---

## 👨‍💻 Author

**Swaraj Kawade**


