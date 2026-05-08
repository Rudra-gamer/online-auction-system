# ONLINE BIDDING SYSTEM
## A WEB-BASED AUCTION PLATFORM


Project Submitted by
[Student Name]

# ONLINE BIDDING SYSTEM: A WEB-BASED AUCTION PLATFORM
## PROJECT REPORT
______________________________________________

Submitted to the Department of Computer Science
As a partial fulfilment of the requirements for the Degree of
Bachelor in Computer Science

Submitted by
[Student Name]
Roll No: [Roll Number]
Reg No: [Registration Number]

Under the supervision of
[Guide Name]
Faculty, Dept. of Computer Science

[Institute Name]
Academic Year: 2025-2026

[CHAPTER BREAK]

# CERTIFICATE
This is to certify that the project report entitled “Online Bidding System” has been submitted by [Student Name], a student of [Course/Semester], [Institute Name], in partial fulfillment of the requirements for the award of the degree of Bachelor in Computer Science.

This report is a genuine record of the project work carried out under the guidance and supervision of [Guide Name], Faculty, Department of Computer Science.

Guide/Supervisor Signature: __________
Name: [Guide Name]

Head of Department Signature: __________
Name: [HOD Name]

Place: 
Date: 

[CHAPTER BREAK]

# DECLARATION
I, [Student Name], hereby declare that the project work entitled “Online Bidding System”, carried out at [Institute Name], is an original piece of work done by me during the academic year 2025-2026.

I further declare that this project has not been submitted to any other university or institution for the award of any degree or diploma.

Date:
Place:

[Student Name]
[Course/Semester]
Roll No: [Roll Number]

[CHAPTER BREAK]

# ACKNOWLEDGEMENT
I take this opportunity to express my sincere gratitude to all those who supported and guided me throughout the completion of this project and the preparation of this report.

I am privileged to extend my heartfelt thanks to my respected project guide, [Guide Name], for valuable guidance, encouragement, and technical suggestions. The guidance received during analysis, design, implementation, testing, and documentation helped me complete the project in a systematic manner.

I also thank the Head of Department, faculty members, friends, and my institution for providing the required environment and support. Lastly, I express my gratitude to my parents and well-wishers for their continuous encouragement.

[Student Name]
[Course/Semester]
Roll No: [Roll Number]

[CHAPTER BREAK]

# ABSTRACT
The Online Bidding System is a web-based auction platform developed to connect sellers and buyers through a structured digital environment. The system allows users to register, log in, post products, browse active auction listings, place bids, view bid-related information, receive notifications, and manage their account details. It also includes an administrative dashboard through which administrators can monitor users, products, notifications, and reports.

The application is implemented using PHP for server-side processing, MySQL/MariaDB for relational database management, and HTML, CSS, Bootstrap, and JavaScript for the user interface. The project follows a modular approach with separate folders for public pages, authenticated user pages, administrative pages, configuration files, reusable classes, assets, uploads, and documentation.

Security and reliability are important features of the project. Passwords are stored in hashed format, database operations are performed using PDO prepared statements, sessions are used to protect restricted pages, file uploads are validated, and important records such as bids and payments are stored in the database. Overall, the project demonstrates practical application of web development, database design, object-oriented programming, system analysis, testing, and software documentation.

Keywords: online auction, bidding system, PHP, MySQL, web application, e-commerce, database management

[CHAPTER BREAK]

# TABLE OF CONTENTS

Certificate ........................................................................................................ 3
Declaration ....................................................................................................... 4
Acknowledgement .............................................................................................. 5
Abstract ........................................................................................................... 6
Chapter 1: Introduction and Objectives of the Project ........................................ 10
Chapter 2: Project Category .............................................................................. 26
Chapter 3: Literature Survey ............................................................................. 33
Chapter 4: System Analysis ............................................................................... 36
Chapter 5: System Design ................................................................................. 80
Chapter 6: Implementation ................................................................................ 94
Chapter 7: Testing .......................................................................................... 124
Chapter 8: Results / Output Screenshots .......................................................... 147
Chapter 9: Source Code .................................................................................. 162
Chapter 10: Future Scope ................................................................................ 253
Chapter 11: Conclusion ................................................................................... 255
Chapter 12: Bibliography ................................................................................. 255

[CHAPTER BREAK]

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


[CHAPTER BREAK]

# CHAPTER 2: PROJECT CATEGORY

## 2.1 Overview
The Overview of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 2.2 RDBMS
The RDBMS of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

Item	Description
User	Registration, login, profile, and bidding activities
Product	Auction listing and product details
BidHistory	Transparent record of bids
Notification	User and admin communication
Admin	Monitoring and management

## 2.3 OOP
The OOP of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 2.4 Networking
The Networking of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 2.5 Multimedia
The Multimedia of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 2.6 Artificial Intelligence
The Artificial Intelligence of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 2.7 Integration
The Integration of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 2.8 Chapter Summary
The Chapter Summary of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 2: PROJECT CATEGORY. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]

# CHAPTER 3: LITERATURE SURVEY

## 3.1 Introduction
The Introduction of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 3.2 Traditional Market System
The Traditional Market System of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 3.3 Online Grocery Platforms
The Online Grocery Platforms of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 3.4 Auction-Based Systems
The Auction-Based Systems of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 3.5 Limitations of Existing Systems
The Limitations of Existing Systems of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 3.6 Comparative Analysis
The Comparative Analysis of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 3: LITERATURE SURVEY. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]

# CHAPTER 4: SYSTEM ANALYSIS

## 4.1 Introduction
The Introduction of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 4.2 Existing System
The Existing System of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 4.3 Limitations
The Limitations of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 4.4 Proposed System
The Proposed System of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 4.5 Functional Requirements
The Functional Requirements of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

Item	Description
User	Registration, login, profile, and bidding activities
Product	Auction listing and product details
BidHistory	Transparent record of bids
Notification	User and admin communication
Admin	Monitoring and management

## 4.6 Non-Functional Requirements
The Non-Functional Requirements of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

Item	Description
User	Registration, login, profile, and bidding activities
Product	Auction listing and product details
BidHistory	Transparent record of bids
Notification	User and admin communication
Admin	Monitoring and management

## 4.7 Feasibility Study
The Feasibility Study of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 4.8 System Requirements
The System Requirements of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 4: SYSTEM ANALYSIS. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]

# CHAPTER 5: SYSTEM DESIGN

## 5.1 Introduction to System Design
The Introduction to System Design of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 5.2 System Architecture
The System Architecture of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 5.3 Entity Relationship Diagram
The Entity Relationship Diagram of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 5.4 Database Design
The Database Design of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 5.5 Data Dictionary
The Data Dictionary of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

Item	Description
User	Registration, login, profile, and bidding activities
Product	Auction listing and product details
BidHistory	Transparent record of bids
Notification	User and admin communication
Admin	Monitoring and management

## 5.6 Data Flow Diagrams
The Data Flow Diagrams of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 5.7 Flowcharts
The Flowcharts of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 5.8 User Interface Design
The User Interface Design of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 5.9 Security Design
The Security Design of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 5.10 Chapter Summary
The Chapter Summary of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 5: SYSTEM DESIGN. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]

# CHAPTER 6: IMPLEMENTATION

## 6.1 Introduction
The Introduction of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 6.2 User Authentication Module
The User Authentication Module of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 6.3 Product Management Module
The Product Management Module of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 6.4 Bidding Module
The Bidding Module of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 6.5 Notification Module
The Notification Module of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 6.6 Payment Module
The Payment Module of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 6.7 Admin Module
The Admin Module of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 6.8 Module Interaction Overview
The Module Interaction Overview of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 6: IMPLEMENTATION. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]

# CHAPTER 7: TESTING

## 7.1 Introduction
The Introduction of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.2 Testing Objectives
The Testing Objectives of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.3 Testing Types
The Testing Types of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.4 Test Environment
The Test Environment of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.5 Test Data Preparation
The Test Data Preparation of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.6 Functional Test Cases
The Functional Test Cases of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

Item	Description
User	Registration, login, profile, and bidding activities
Product	Auction listing and product details
BidHistory	Transparent record of bids
Notification	User and admin communication
Admin	Monitoring and management

## 7.7 Validation and Error Handling Tests
The Validation and Error Handling Tests of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.8 Integration Test Scenarios
The Integration Test Scenarios of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.9 Performance Testing
The Performance Testing of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.10 Security Testing
The Security Testing of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.11 Test Results Summary
The Test Results Summary of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.12 Limitations of Testing
The Limitations of Testing of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 7.13 Conclusion
The Conclusion of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 7: TESTING. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]

# CHAPTER 8: RESULT / OUTPUT SCREENSHOTS

## 8.1 Introduction
This section should contain the actual screenshot for Introduction. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.1 Introduction: Introduction screen of the Online Bidding System

## 8.2 Home Page
This section should contain the actual screenshot for Home Page. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.2 Home Page: Home Page screen of the Online Bidding System

## 8.3 User Registration Page
This section should contain the actual screenshot for User Registration Page. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.3 User Registration Page: User Registration Page screen of the Online Bidding System

## 8.4 User Login Page
This section should contain the actual screenshot for User Login Page. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.4 User Login Page: User Login Page screen of the Online Bidding System

## 8.5 Product Listing Page
This section should contain the actual screenshot for Product Listing Page. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.5 Product Listing Page: Product Listing Page screen of the Online Bidding System

## 8.6 Product Details Page
This section should contain the actual screenshot for Product Details Page. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.6 Product Details Page: Product Details Page screen of the Online Bidding System

## 8.7 User Dashboard
This section should contain the actual screenshot for User Dashboard. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.7 User Dashboard: User Dashboard screen of the Online Bidding System

## 8.8 Product Posting Page
This section should contain the actual screenshot for Product Posting Page. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.8 Product Posting Page: Product Posting Page screen of the Online Bidding System

## 8.9 My Bids Page
This section should contain the actual screenshot for My Bids Page. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.9 My Bids Page: My Bids Page screen of the Online Bidding System

## 8.10 Notification Page
This section should contain the actual screenshot for Notification Page. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.10 Notification Page: Notification Page screen of the Online Bidding System

## 8.11 Admin Dashboard
This section should contain the actual screenshot for Admin Dashboard. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.11 Admin Dashboard: Admin Dashboard screen of the Online Bidding System

## 8.12 Product Management
This section should contain the actual screenshot for Product Management. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.12 Product Management: Product Management screen of the Online Bidding System

## 8.13 User Management
This section should contain the actual screenshot for User Management. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.13 User Management: User Management screen of the Online Bidding System

## 8.14 Payment Output
This section should contain the actual screenshot for Payment Output. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.14 Payment Output: Payment Output screen of the Online Bidding System

## 8.15 Forgot Password Output
This section should contain the actual screenshot for Forgot Password Output. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.

Figure 8.15 Forgot Password Output: Forgot Password Output screen of the Online Bidding System

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 8: RESULT / OUTPUT SCREENSHOTS. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]

# CHAPTER 9: CODE SAMPLES

## 9.1 Introduction
This chapter presents selected source code used in the Online Bidding System. The complete project contains many PHP, CSS, JavaScript, configuration, and database files; therefore, only the most important code segments are included in this chapter. These samples represent the core working logic of the system, including database connection, configuration, authentication, registration, product posting, bidding, notifications, payment verification, and admin access.

The selected code samples are taken from the actual project files. Each section first mentions the file name and purpose, followed by a concise code snippet. Full source code can be submitted separately with the project folder during final evaluation.

Important source folders:
    • config - configuration, session, security, and database setup.
    • includes - reusable PHP classes.
    • public - public-facing pages.
    • user - authenticated user dashboard pages.
    • admin - administrator pages.
    • assets - CSS, JavaScript, and images.

## 9.2 Configuration Files
File: `config/config.php`  
Purpose: This file initializes application access, starts sessions with secure cookie settings, loads environment variables, defines constants, and provides common helper functions.

```php
define('APP_ACCESS', true);
require_once dirname(__FILE__) . '/env.php';

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

define('SITE_NAME', env('SITE_NAME', 'Tech Pavilion'));
define('RAZORPAY_KEY_ID', env('RAZORPAY_KEY_ID', ''));
define('RAZORPAY_KEY_SECRET', env('RAZORPAY_KEY_SECRET', ''));
define('PRODUCT_UPLOAD_PATH', UPLOADS_PATH . '/products/');
define('USER_UPLOAD_PATH', UPLOADS_PATH . '/users/');
```

This configuration code is important because it applies secure session settings and centralizes values used across the project.

## 9.3 Database Connection
File: `config/database.php`  
Purpose: This file connects PHP with MySQL using PDO. The project uses the Singleton pattern so that a single reusable database connection can be shared across the application.

```php
class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];
        $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        $this->connection->exec("SET time_zone = '+00:00'");
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }
}
```

Prepared query helper:

```php
function executeQuery($sql, $params = []) {
    $db = getDB();
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
```

## 9.4 User Class
File: `includes/User.php`  
Purpose: The `User` class handles registration, login, profile update, password change, password reset, and admin-side user listing.

Registration code:

```php
public static function register($data) {
    if (self::usernameExists($data['username'])) {
        throw new Exception("Username already exists");
    }
    if (self::emailExists($data['email'])) {
        throw new Exception("Email already exists");
    }

    $hashedPassword = hashPassword($data['password']);
    $sql = "INSERT INTO User
            (Name, UserName, Password, Email, Phone, Gender, DOB, Address, Photo, Status)
            VALUES
            (:name, :username, :password, :email, :phone, :gender, :dob, :address, :photo, 'Active')";

    executeQuery($sql, [
        ':name' => $data['name'],
        ':username' => $data['username'],
        ':password' => $hashedPassword,
        ':email' => $data['email'],
        ':phone' => $data['phone'],
        ':gender' => $data['gender'],
        ':dob' => $data['dob'],
        ':address' => $data['address'],
        ':photo' => $data['photo'] ?? 'uploads/users/default.jpg'
    ]);
    return lastInsertId();
}
```

Login code:

```php
public static function login($username, $password) {
    $sql = "SELECT * FROM User WHERE UserName = :username AND Status = 'Active' LIMIT 1";
    $user = fetchOne($sql, [':username' => $username]);

    if ($user && verifyPassword($password, $user['Password'])) {
        self::updateLastLogin($username);
        safeSessionRegenerateId();
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $user['UserName'];
        $_SESSION['name'] = $user['Name'];
        $_SESSION['user_id'] = $user['UserID'];
        $_SESSION['last_activity'] = time();
        return $user;
    }
    return false;
}
```

## 9.5 Product Class
File: `includes/Product.php`  
Purpose: The `Product` class handles product creation, product search, active listing retrieval, bid placement, user bids, bid history, and product sale status.

Product creation code:

```php
public static function create($data) {
    $startTs = strtotime((string) ($data['start_date'] ?? ''));
    $endTs = strtotime((string) ($data['end_date'] ?? ''));
    if ($startTs === false || $endTs === false) {
        throw new Exception("Invalid auction start/end date-time");
    }

    $sql = "INSERT INTO Product
            (ProductName, CatagoryName, UserName, Price, InitialPrice, Description,
             ProductStatus, Quantity, StartDate, EndDate, Image)
            VALUES
            (:product_name, :category, :username, :price, :initial_price, :description,
             'No', :quantity, :start_date, :end_date, :image)";

    executeQuery($sql, [
        ':product_name' => $data['product_name'],
        ':category' => $data['category'],
        ':username' => $data['username'],
        ':price' => $data['initial_price'],
        ':initial_price' => $data['initial_price'],
        ':description' => $data['description'],
        ':quantity' => $data['quantity'] ?? 1,
        ':start_date' => date('Y-m-d H:i:s', $startTs),
        ':end_date' => date('Y-m-d H:i:s', $endTs),
        ':image' => $data['image'] ?? null
    ]);
    return (int) lastInsertId();
}
```

Search products code:

```php
public static function search($searchTerm) {
    $sql = "SELECT p.*, u.Name AS SellerName
            FROM Product p
            INNER JOIN User u ON p.UserName = u.UserName
            WHERE p.ProductStatus = 'No'
              AND p.EndDate >= NOW()
              AND (p.ProductName LIKE :search1
                   OR p.Description LIKE :search2
                   OR p.CatagoryName LIKE :search3)
            ORDER BY p.PostedDate DESC";

    $like = '%' . $searchTerm . '%';
    return fetchAll($sql, [
        ':search1' => $like,
        ':search2' => $like,
        ':search3' => $like
    ]);
}
```

## 9.6 Notification Class
File: `includes/Notification.php`  
Purpose: The `Notification` class manages user notifications and admin contact notifications.

Create notification:

```php
public static function create($username, $message, $type = 'System') {
    $sql = "INSERT INTO Notification (UserName, Message, NotificationType, Seen)
            VALUES (:username, :message, :type, 'No')";
    executeQuery($sql, [
        ':username' => $username,
        ':message' => $message,
        ':type' => $type
    ]);
    return true;
}
```

Fetch unread notification count:

```php
public static function getUnreadCount($username) {
    $sql = "SELECT COUNT(*) as count FROM Notification
            WHERE UserName = :username AND Seen = 'No'";
    $result = fetchOne($sql, [':username' => $username]);
    return (int)$result['count'];
}
```

Create admin notification:

```php
public static function createAdminNotification($name, $message, $email = null, $phone = null) {
    $sql = "INSERT INTO ANotification (Name, Message, Email, Phone, Status)
            VALUES (:name, :message, :email, :phone, 'Pending')";
    executeQuery($sql, [
        ':name' => $name,
        ':message' => $message,
        ':email' => $email,
        ':phone' => $phone
    ]);
    return true;
}
```

## 9.7 Razorpay Class
File: `includes/Razorpay.php`  
Purpose: This class communicates with the Razorpay API and verifies payment signatures after payment completion.

Create payment order:

```php
public function createOrder($amount, $receipt, $currency = 'INR') {
    $data = [
        'amount' => $amount,
        'currency' => $currency,
        'receipt' => $receipt,
        'payment_capture' => 1
    ];
    return $this->request('POST', '/orders', $data);
}
```

Verify payment signature:

```php
public function verifySignature($attributes) {
    $actualSignature = $attributes['razorpay_signature'];
    $orderId = $attributes['razorpay_order_id'];
    $paymentId = $attributes['razorpay_payment_id'];

    $expectedSignature = hash_hmac(
        'sha256',
        $orderId . '|' . $paymentId,
        $this->keySecret
    );

    return hash_equals($expectedSignature, $actualSignature);
}
```

## 9.8 Public Pages
File: `public/login.php`  
Purpose: This page allows registered users to log in. It validates the CSRF token, sanitizes input, checks credentials using the `User` class, and redirects the user after successful login.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];

        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } else {
            $result = User::login($username, $password);
            if ($result) {
                $redirect = $_SESSION['redirect_after_login'] ?? '../user/profile.php';
                unset($_SESSION['redirect_after_login']);
                redirect($redirect);
            } else {
                $error = 'Invalid username or password';
            }
        }
    }
}
```

File: `public/register.php`  
Purpose: This page validates user input and calls `User::register()` to create a new user account.

```php
if (empty($username)) {
    $errors[] = 'Username is required';
} elseif (User::usernameExists($username)) {
    $errors[] = 'Username already taken';
}

if (empty($email)) {
    $errors[] = 'Email is required';
} elseif (!isValidEmail($email)) {
    $errors[] = 'Invalid email format';
} elseif (User::emailExists($email)) {
    $errors[] = 'Email already registered';
}

if (empty($errors)) {
    $data = [
        'name' => $name,
        'username' => $username,
        'password' => $password,
        'email' => $email,
        'phone' => $phone,
        'gender' => $gender,
        'dob' => $dob,
        'address' => $address,
        'photo' => $photoPath
    ];
    User::register($data);
}
```

## 9.9 User Pages
File: `user/post-product.php`  
Purpose: This page allows logged-in users to post a new auction product. It validates dates, price, required fields, CSRF token, and image upload before creating the product.

```php
requireLogin();
$currentUser = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $productName = sanitize($_POST['product_name']);
        $category = sanitize($_POST['category']);
        $initialPrice = floatval($_POST['initial_price']);
        $description = sanitize($_POST['description']);
        $startDateTs = strtotime($_POST['start_date']);
        $endDateTs = strtotime($_POST['end_date']);

        if ($endDateTs <= $startDateTs) {
            $error = 'End date-time must be after start date-time';
        } else {
            $imagePath = uploadFile($_FILES['image'], PRODUCT_UPLOAD_PATH);
            $data = [
                'product_name' => $productName,
                'category' => $category,
                'username' => $currentUser['username'],
                'initial_price' => $initialPrice,
                'description' => $description,
                'start_date' => date('Y-m-d H:i:s', $startDateTs),
                'end_date' => date('Y-m-d H:i:s', $endDateTs),
                'image' => $imagePath
            ];
            Product::create($data);
        }
    }
}
```

File: `public/product-details.php`  
Purpose: This page contains the user-facing bidding logic for an auction product.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_bid'])) {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect('login.php');
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('Invalid request', 'danger');
        redirect($_SERVER['PHP_SELF'] . '?id=' . $productId);
    }

    $bidAmount = (float)$_POST['bid_amount'];
    $username = getCurrentUser()['username'];

    if ($product['UserName'] === $username) {
        setFlashMessage('You cannot bid on your own product', 'warning');
    } elseif ($bidAmount <= $product['Price']) {
        setFlashMessage('Your bid must be higher than the current price', 'warning');
    } elseif (isProductExpired($product['EndDate'])) {
        setFlashMessage('Bidding has ended for this product', 'danger');
    } else {
        Product::placeBid($productId, $username, $bidAmount);
    }
}
```

## 9.10 Admin Pages
File: `admin/admin-login.php`  
Purpose: This page authenticates administrators separately from normal users and creates admin session variables after successful login.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];

        $sql = "SELECT * FROM Admin
                WHERE AdminName = :username AND Status = 'Active'
                LIMIT 1";
        $admin = fetchOne($sql, [':username' => $username]);

        if ($admin && verifyPassword($password, $admin['AdminPassword'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['AdminName'];
            $_SESSION['admin_id'] = $admin['AdminID'];
            $_SESSION['admin_role'] = $admin['AdminRole'];

            executeQuery(
                "UPDATE Admin SET LastLogin = NOW() WHERE AdminID = :id",
                [':id' => $admin['AdminID']]
            );
            redirect('dashboard.php');
        } else {
            $error = 'Invalid credentials';
        }
    }
}
```

Admin protection helper from `config/config.php`:

```php
function requireAdminLogin()
{
    if (!isAdminLoggedIn()) {
        redirect('../admin/admin-login.php');
    }
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}
```

## 9.11 JavaScript and CSS
File: `config/config.php` and frontend form pages  
Purpose: The project uses helper functions and frontend styling/scripts to support secure interaction, uploads, currency display, and responsive layout.

CSRF token generation and verification:

```php
function generateCSRFToken()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token)
{
    if (empty($token) || !isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
```

File upload validation:

```php
function uploadFile($file, $destination)
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        return false;
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    return move_uploaded_file($file['tmp_name'], $destination . $filename)
        ? 'uploads/products/' . $filename
        : false;
}
```

## Chapter Summary
This chapter presented important code samples from the Online Bidding System. The selected snippets show how the project performs configuration, database connection, registration, login, product posting, bidding, notification management, payment verification, admin authentication, CSRF protection, and file upload validation. These code samples demonstrate the practical implementation of the project modules described in earlier chapters.


[CHAPTER BREAK]

# CHAPTER 10: FUTURE SCOPE AND ENHANCEMENTS

## 10.1 Introduction
The Introduction of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 10.2 Functional Enhancements
The Functional Enhancements of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 10.3 Technical Enhancements
The Technical Enhancements of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 10.4 Business-Level Enhancements
The Business-Level Enhancements of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## 10.5 Future Vision
The Future Vision of the Online Bidding System is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.

In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.

The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 10: FUTURE SCOPE AND ENHANCEMENTS. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]

# CHAPTER 11: CONCLUSION

## 11.1 Conclusion
The Online Bidding System successfully demonstrates the development of a secure and structured web-based auction platform. The project fulfils its major objectives by providing user registration, authentication, product posting, bidding, bid history, notifications, admin control, payment record support, and documentation.

The project also provided practical learning in PHP, MySQL, HTML, CSS, Bootstrap, JavaScript, database design, session management, secure coding, testing, and report writing. It can be further improved with real-time bidding, mobile application support, analytics, and advanced payment features.

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 11: CONCLUSION. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]

# CHAPTER 12: BIBLIOGRAPHY / REFERENCES

## 12.1 References
Source	Reference
PHP Documentation	https://www.php.net/docs.php
MySQL Documentation	https://dev.mysql.com/doc/
Bootstrap Documentation	https://getbootstrap.com/docs/
OWASP	https://owasp.org/
Razorpay Documentation	https://razorpay.com/docs/

## Chapter Summary
This chapter explained the important concepts related to CHAPTER 12: BIBLIOGRAPHY / REFERENCES. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.


[CHAPTER BREAK]
