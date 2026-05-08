# CHAPTER 1: INTRODUCTION AND OBJECTIVES OF THE PROJECT
## 1.1 Background and Motivation
Online commerce has created new opportunities for buyers and sellers to interact without physical limitations. In a traditional auction system, participants must be present at a specific place and time, and bid records are usually maintained manually. This creates limitations in accessibility, transparency, and record accuracy. A web-based auction platform removes many of these restrictions by allowing users to participate through a browser.

The motivation behind the Online Bidding System is to provide a secure and organized platform where sellers can publish products and buyers can place competitive bids. The system maintains product information, user accounts, bid records, notifications, and administrative data in a relational database. This makes the auction process more traceable and easier to manage.

### 1.1.1 Digital Commerce Opportunity
Digital platforms are increasingly used for product discovery, comparison, ordering, and payment. Users are familiar with online forms, product catalogues, dashboards, and notifications. This makes a web-based bidding system practical for academic development and real-world demonstration.

### 1.1.2 Need for a Custom Platform
A custom PHP and MySQL implementation helps demonstrate core software engineering concepts clearly. The project includes authentication, database connection, product management, bidding logic, notifications, admin control, payment records, and testing. These features provide technical depth for a university project.

## 1.2 Problem Statement
Manual and poorly structured bidding systems often suffer from weak transparency, limited user access, lack of reliable bid history, and poor administrative control. Sellers may find it difficult to manage bids from multiple buyers, while buyers may not know whether their bid has been recorded correctly.

The problem is to develop a web-based system that supports secure user registration, product posting, valid bid placement, bid tracking, notification management, and administrative monitoring. The system must also protect user data and maintain database consistency.

Core Problems Addressed by the Project
    • No centralized system for online product bidding.
    • No reliable bid history in manual systems.
    • No structured user and product management.
    • No secure authentication in informal systems.
    • No proper admin dashboard for monitoring.
    • No organized notification and payment status tracking.

## 1.3 Proposed Solution - Online Bidding System
The proposed solution is a PHP and MySQL based web application that allows registered users to act as sellers and buyers. Sellers can post products with name, category, price, description, quantity, auction dates, and image. Buyers can view products and place bids if the auction is active.

The platform includes public pages, user dashboard pages, and admin panel pages. Public pages allow browsing and account access. User pages allow profile management, product posting, bidding, and notifications. Admin pages allow monitoring of users, products, notifications, and reports.

Figure 1.1: Conceptual architecture of the Online Bidding System

## 1.4 Objectives of the Project
The primary objective of the project is to design and develop a secure, functional, and maintainable online auction platform. The project also aims to demonstrate practical implementation of web technologies, database design, and software engineering principles.

Objective	Description
User Registration	Allow users to create secure accounts
Authentication	Verify users and administrators
Product Posting	Allow sellers to publish products
Bidding	Allow buyers to place valid bids
Bid History	Maintain transparent bidding records
Admin Control	Provide centralized supervision
Payment Support	Store and verify payment-related records

## 1.5 Scope of the Project
The project scope includes user registration, login, logout, profile management, product posting, product listing, product search, product details, bidding, bid history, notifications, password reset, payment record support, admin dashboard, user management, product management, and report generation.

The project does not include shipment tracking, tax invoice generation, real-time websocket bidding, native Android/iOS applications, or legal identity verification. These features are considered future enhancements.

## 1.6 Technology Stack Overview
Technology	Purpose
PHP	Server-side programming
MySQL/MariaDB	Database management
HTML	Page structure
CSS	Styling
Bootstrap	Responsive design
JavaScript	Client-side interaction
PDO	Secure database access
Razorpay	Payment workflow support

## 1.7 Application Overview
The application is divided into public, user, and admin areas. The public area includes homepage, product list, product details, search, login, register, about, contact, forgot password, and payment endpoints. The user area includes profile, edit profile, post product, my posts, my bids, bidding, notifications, change password, and logout. The admin area includes admin login, dashboard, manage users, manage products, manage notifications, add admin, generate report, and logout.

## 1.8 Development Methodology
The development methodology follows a structured model similar to waterfall with iterative improvements. Requirements are studied first, followed by system analysis, system design, database design, implementation, testing, and documentation. This approach is suitable for academic projects because each phase can be documented clearly.

## 1.9 Organisation of This Document
Chapter	Contents
1	Introduction and objectives
2	Project category
3	Literature survey
4	System analysis
5	System design
6	Implementation
7	Testing
8	Screenshots
9	Source code
10	Future scope
11	Conclusion
12	Bibliography

## 1.10 Chapter Summary
This chapter introduced the project background, problem statement, proposed solution, objectives, scope, technology stack, application overview, development methodology, and report organization. The chapter establishes the need for a secure and structured online bidding platform.

