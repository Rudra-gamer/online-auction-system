<?php

$outFile = __DIR__ . '/university_extended/MASTER_REPORT_240_PAGES.md';
$chapterDir = __DIR__ . '/university_extended/chapters';

if (!is_dir($chapterDir)) {
    mkdir($chapterDir, 0775, true);
}

function p($text)
{
    return trim($text) . "\n\n";
}

function bullets(array $items)
{
    $out = "";
    foreach ($items as $item) {
        $out .= "    • {$item}\n";
    }
    return $out . "\n";
}

function table_md(array $headers, array $rows)
{
    $out = implode("\t", $headers) . "\n";
    foreach ($rows as $row) {
        $out .= implode("\t", $row) . "\n";
    }
    return $out . "\n";
}

function filler($topic, $project = 'Online Bidding System')
{
    return p("The {$topic} of the {$project} is designed from the perspective of a practical university-level web application. It is not limited to a single static page; instead, it connects user interaction, server-side processing, database storage, validation, and administrative supervision into one complete system.")
        . p("In the developed application, this area is implemented using PHP and MySQL with a modular folder structure. Public pages handle browsing and entry-level actions, protected user pages handle bidding and product management, and admin pages handle monitoring and control. This separation improves maintainability and makes the software easier to explain during project evaluation.")
        . p("The design also considers security and reliability. User input is validated before processing, database operations are performed using prepared statements, passwords are stored in hashed form, and protected routes depend on session checks. These practices make the project stronger than a basic script-based website.");
}

$front = "# ONLINE BIDDING SYSTEM\n";
$front .= "## A WEB-BASED AUCTION PLATFORM\n\n\n";
$front .= "Project Submitted by\n[Student Name]\n\n";
$front .= "# ONLINE BIDDING SYSTEM: A WEB-BASED AUCTION PLATFORM\n";
$front .= "## PROJECT REPORT\n";
$front .= "______________________________________________\n\n";
$front .= "Submitted to the Department of Computer Science\n";
$front .= "As a partial fulfilment of the requirements for the Degree of\n";
$front .= "Bachelor in Computer Science\n\n";
$front .= "Submitted by\n[Student Name]\nRoll No: [Roll Number]\nReg No: [Registration Number]\n\n";
$front .= "Under the supervision of\n[Guide Name]\nFaculty, Dept. of Computer Science\n\n";
$front .= "[Institute Name]\nAcademic Year: 2025-2026\n\n";
$front .= "[CHAPTER BREAK]\n\n";
$front .= "# CERTIFICATE\n";
$front .= p("This is to certify that the project report entitled “Online Bidding System” has been submitted by [Student Name], a student of [Course/Semester], [Institute Name], in partial fulfillment of the requirements for the award of the degree of Bachelor in Computer Science.");
$front .= p("This report is a genuine record of the project work carried out under the guidance and supervision of [Guide Name], Faculty, Department of Computer Science.");
$front .= "Guide/Supervisor Signature: __________\nName: [Guide Name]\n\nHead of Department Signature: __________\nName: [HOD Name]\n\nPlace: \nDate: \n\n";
$front .= "[CHAPTER BREAK]\n\n";
$front .= "# DECLARATION\n";
$front .= p("I, [Student Name], hereby declare that the project work entitled “Online Bidding System”, carried out at [Institute Name], is an original piece of work done by me during the academic year 2025-2026.");
$front .= p("I further declare that this project has not been submitted to any other university or institution for the award of any degree or diploma.");
$front .= "Date:\nPlace:\n\n[Student Name]\n[Course/Semester]\nRoll No: [Roll Number]\n\n";
$front .= "[CHAPTER BREAK]\n\n";
$front .= "# ACKNOWLEDGEMENT\n";
$front .= p("I take this opportunity to express my sincere gratitude to all those who supported and guided me throughout the completion of this project and the preparation of this report.");
$front .= p("I am privileged to extend my heartfelt thanks to my respected project guide, [Guide Name], for valuable guidance, encouragement, and technical suggestions. The guidance received during analysis, design, implementation, testing, and documentation helped me complete the project in a systematic manner.");
$front .= p("I also thank the Head of Department, faculty members, friends, and my institution for providing the required environment and support. Lastly, I express my gratitude to my parents and well-wishers for their continuous encouragement.");
$front .= "[Student Name]\n[Course/Semester]\nRoll No: [Roll Number]\n\n";
$front .= "[CHAPTER BREAK]\n\n";
$front .= "# ABSTRACT\n";
$front .= p("The Online Bidding System is a web-based auction platform developed to connect sellers and buyers through a structured digital environment. The system allows users to register, log in, post products, browse active auction listings, place bids, view bid-related information, receive notifications, and manage their account details. It also includes an administrative dashboard through which administrators can monitor users, products, notifications, and reports.");
$front .= p("The application is implemented using PHP for server-side processing, MySQL/MariaDB for relational database management, and HTML, CSS, Bootstrap, and JavaScript for the user interface. The project follows a modular approach with separate folders for public pages, authenticated user pages, administrative pages, configuration files, reusable classes, assets, uploads, and documentation.");
$front .= p("Security and reliability are important features of the project. Passwords are stored in hashed format, database operations are performed using PDO prepared statements, sessions are used to protect restricted pages, file uploads are validated, and important records such as bids and payments are stored in the database. Overall, the project demonstrates practical application of web development, database design, object-oriented programming, system analysis, testing, and software documentation.");
$front .= "Keywords: online auction, bidding system, PHP, MySQL, web application, e-commerce, database management\n\n";
$front .= "[CHAPTER BREAK]\n\n";
$front .= "# TABLE OF CONTENTS\n\n";
$front .= "Certificate ........................................................................................................ 3\n";
$front .= "Declaration ....................................................................................................... 4\n";
$front .= "Acknowledgement .............................................................................................. 5\n";
$front .= "Abstract ........................................................................................................... 6\n";
$front .= "Chapter 1: Introduction and Objectives of the Project ........................................ 10\n";
$front .= "Chapter 2: Project Category .............................................................................. 26\n";
$front .= "Chapter 3: Literature Survey ............................................................................. 33\n";
$front .= "Chapter 4: System Analysis ............................................................................... 36\n";
$front .= "Chapter 5: System Design ................................................................................. 80\n";
$front .= "Chapter 6: Implementation ................................................................................ 94\n";
$front .= "Chapter 7: Testing .......................................................................................... 124\n";
$front .= "Chapter 8: Results / Output Screenshots .......................................................... 147\n";
$front .= "Chapter 9: Source Code .................................................................................. 162\n";
$front .= "Chapter 10: Future Scope ................................................................................ 253\n";
$front .= "Chapter 11: Conclusion ................................................................................... 255\n";
$front .= "Chapter 12: Bibliography ................................................................................. 255\n\n";
$front .= "[CHAPTER BREAK]\n\n";

$chapters = [];

$ch1 = "# CHAPTER 1: INTRODUCTION AND OBJECTIVES OF THE PROJECT\n";
$ch1 .= "## 1.1 Background and Motivation\n" . p("Online commerce has created new opportunities for buyers and sellers to interact without physical limitations. In a traditional auction system, participants must be present at a specific place and time, and bid records are usually maintained manually. This creates limitations in accessibility, transparency, and record accuracy. A web-based auction platform removes many of these restrictions by allowing users to participate through a browser.");
$ch1 .= p("The motivation behind the Online Bidding System is to provide a secure and organized platform where sellers can publish products and buyers can place competitive bids. The system maintains product information, user accounts, bid records, notifications, and administrative data in a relational database. This makes the auction process more traceable and easier to manage.");
$ch1 .= "### 1.1.1 Digital Commerce Opportunity\n" . p("Digital platforms are increasingly used for product discovery, comparison, ordering, and payment. Users are familiar with online forms, product catalogues, dashboards, and notifications. This makes a web-based bidding system practical for academic development and real-world demonstration.");
$ch1 .= "### 1.1.2 Need for a Custom Platform\n" . p("A custom PHP and MySQL implementation helps demonstrate core software engineering concepts clearly. The project includes authentication, database connection, product management, bidding logic, notifications, admin control, payment records, and testing. These features provide technical depth for a university project.");
$ch1 .= "## 1.2 Problem Statement\n" . p("Manual and poorly structured bidding systems often suffer from weak transparency, limited user access, lack of reliable bid history, and poor administrative control. Sellers may find it difficult to manage bids from multiple buyers, while buyers may not know whether their bid has been recorded correctly.");
$ch1 .= p("The problem is to develop a web-based system that supports secure user registration, product posting, valid bid placement, bid tracking, notification management, and administrative monitoring. The system must also protect user data and maintain database consistency.");
$ch1 .= "Core Problems Addressed by the Project\n" . bullets(["No centralized system for online product bidding.", "No reliable bid history in manual systems.", "No structured user and product management.", "No secure authentication in informal systems.", "No proper admin dashboard for monitoring.", "No organized notification and payment status tracking."]);
$ch1 .= "## 1.3 Proposed Solution - Online Bidding System\n" . p("The proposed solution is a PHP and MySQL based web application that allows registered users to act as sellers and buyers. Sellers can post products with name, category, price, description, quantity, auction dates, and image. Buyers can view products and place bids if the auction is active.");
$ch1 .= p("The platform includes public pages, user dashboard pages, and admin panel pages. Public pages allow browsing and account access. User pages allow profile management, product posting, bidding, and notifications. Admin pages allow monitoring of users, products, notifications, and reports.");
$ch1 .= "Figure 1.1: Conceptual architecture of the Online Bidding System\n\n";
$ch1 .= "## 1.4 Objectives of the Project\n" . p("The primary objective of the project is to design and develop a secure, functional, and maintainable online auction platform. The project also aims to demonstrate practical implementation of web technologies, database design, and software engineering principles.");
$ch1 .= table_md(['Objective', 'Description'], [['User Registration', 'Allow users to create secure accounts'], ['Authentication', 'Verify users and administrators'], ['Product Posting', 'Allow sellers to publish products'], ['Bidding', 'Allow buyers to place valid bids'], ['Bid History', 'Maintain transparent bidding records'], ['Admin Control', 'Provide centralized supervision'], ['Payment Support', 'Store and verify payment-related records']]);
$ch1 .= "## 1.5 Scope of the Project\n" . p("The project scope includes user registration, login, logout, profile management, product posting, product listing, product search, product details, bidding, bid history, notifications, password reset, payment record support, admin dashboard, user management, product management, and report generation.");
$ch1 .= p("The project does not include shipment tracking, tax invoice generation, real-time websocket bidding, native Android/iOS applications, or legal identity verification. These features are considered future enhancements.");
$ch1 .= "## 1.6 Technology Stack Overview\n" . table_md(['Technology', 'Purpose'], [['PHP', 'Server-side programming'], ['MySQL/MariaDB', 'Database management'], ['HTML', 'Page structure'], ['CSS', 'Styling'], ['Bootstrap', 'Responsive design'], ['JavaScript', 'Client-side interaction'], ['PDO', 'Secure database access'], ['Razorpay', 'Payment workflow support']]);
$ch1 .= "## 1.7 Application Overview\n" . p("The application is divided into public, user, and admin areas. The public area includes homepage, product list, product details, search, login, register, about, contact, forgot password, and payment endpoints. The user area includes profile, edit profile, post product, my posts, my bids, bidding, notifications, change password, and logout. The admin area includes admin login, dashboard, manage users, manage products, manage notifications, add admin, generate report, and logout.");
$ch1 .= "## 1.8 Development Methodology\n" . p("The development methodology follows a structured model similar to waterfall with iterative improvements. Requirements are studied first, followed by system analysis, system design, database design, implementation, testing, and documentation. This approach is suitable for academic projects because each phase can be documented clearly.");
$ch1 .= "## 1.9 Organisation of This Document\n" . table_md(['Chapter', 'Contents'], [['1', 'Introduction and objectives'], ['2', 'Project category'], ['3', 'Literature survey'], ['4', 'System analysis'], ['5', 'System design'], ['6', 'Implementation'], ['7', 'Testing'], ['8', 'Screenshots'], ['9', 'Source code'], ['10', 'Future scope'], ['11', 'Conclusion'], ['12', 'Bibliography']]);
$ch1 .= "## 1.10 Chapter Summary\n" . p("This chapter introduced the project background, problem statement, proposed solution, objectives, scope, technology stack, application overview, development methodology, and report organization. The chapter establishes the need for a secure and structured online bidding platform.");
$chapters[] = ['file' => 'CHAPTER_01_INTRODUCTION_AND_OBJECTIVES_OF_THE_PROJECT.md', 'content' => $ch1];

$chapterDefs = [
    ['CHAPTER_02_PROJECT_CATEGORY.md', 'CHAPTER 2: PROJECT CATEGORY', ['2.1 Overview', '2.2 RDBMS', '2.3 OOP', '2.4 Networking', '2.5 Multimedia', '2.6 Artificial Intelligence', '2.7 Integration', '2.8 Chapter Summary']],
    ['CHAPTER_03_LITERATURE_SURVEY.md', 'CHAPTER 3: LITERATURE SURVEY', ['3.1 Introduction', '3.2 Traditional Market System', '3.3 Online Grocery Platforms', '3.4 Auction-Based Systems', '3.5 Limitations of Existing Systems', '3.6 Comparative Analysis']],
    ['CHAPTER_04_SYSTEM_ANALYSIS.md', 'CHAPTER 4: SYSTEM ANALYSIS', ['4.1 Introduction', '4.2 Existing System', '4.3 Limitations', '4.4 Proposed System', '4.5 Functional Requirements', '4.6 Non-Functional Requirements', '4.7 Feasibility Study', '4.8 System Requirements']],
    ['CHAPTER_05_SYSTEM_DESIGN.md', 'CHAPTER 5: SYSTEM DESIGN', ['5.1 Introduction to System Design', '5.2 System Architecture', '5.3 Entity Relationship Diagram', '5.4 Database Design', '5.5 Data Dictionary', '5.6 Data Flow Diagrams', '5.7 Flowcharts', '5.8 User Interface Design', '5.9 Security Design', '5.10 Chapter Summary']],
    ['CHAPTER_06_IMPLEMENTATION.md', 'CHAPTER 6: IMPLEMENTATION', ['6.1 Introduction', '6.2 User Authentication Module', '6.3 Product Management Module', '6.4 Bidding Module', '6.5 Notification Module', '6.6 Payment Module', '6.7 Admin Module', '6.8 Module Interaction Overview']],
    ['CHAPTER_07_TESTING.md', 'CHAPTER 7: TESTING', ['7.1 Introduction', '7.2 Testing Objectives', '7.3 Testing Types', '7.4 Test Environment', '7.5 Test Data Preparation', '7.6 Functional Test Cases', '7.7 Validation and Error Handling Tests', '7.8 Integration Test Scenarios', '7.9 Performance Testing', '7.10 Security Testing', '7.11 Test Results Summary', '7.12 Limitations of Testing', '7.13 Conclusion']],
    ['CHAPTER_08_RESULTS_AND_OUTPUT_SCREENSHOTS.md', 'CHAPTER 8: RESULT / OUTPUT SCREENSHOTS', ['8.1 Introduction', '8.2 Home Page', '8.3 User Registration Page', '8.4 User Login Page', '8.5 Product Listing Page', '8.6 Product Details Page', '8.7 User Dashboard', '8.8 Product Posting Page', '8.9 My Bids Page', '8.10 Notification Page', '8.11 Admin Dashboard', '8.12 Product Management', '8.13 User Management', '8.14 Payment Output', '8.15 Forgot Password Output']],
    ['CHAPTER_09_SOURCE_CODE.md', 'CHAPTER 9: CODE SAMPLES', ['9.1 Introduction', '9.2 Configuration Files', '9.3 Database Connection', '9.4 User Class', '9.5 Product Class', '9.6 Notification Class', '9.7 Razorpay Class', '9.8 Public Pages', '9.9 User Pages', '9.10 Admin Pages', '9.11 JavaScript and CSS']],
    ['CHAPTER_10_FUTURE_SCOPE.md', 'CHAPTER 10: FUTURE SCOPE AND ENHANCEMENTS', ['10.1 Introduction', '10.2 Functional Enhancements', '10.3 Technical Enhancements', '10.4 Business-Level Enhancements', '10.5 Future Vision']],
    ['CHAPTER_11_CONCLUSION.md', 'CHAPTER 11: CONCLUSION', ['11.1 Conclusion']],
    ['CHAPTER_12_BIBLIOGRAPHY.md', 'CHAPTER 12: BIBLIOGRAPHY / REFERENCES', ['12.1 References']],
];

foreach ($chapterDefs as [$file, $title, $sections]) {
    $content = "# {$title}\n\n";
    foreach ($sections as $section) {
        $content .= "## {$section}\n";
        $topic = preg_replace('/^[0-9.]+\s*/', '', $section);
        if (str_contains($title, 'SCREENSHOTS')) {
            $content .= p("This section should contain the actual screenshot for {$topic}. The screenshot must be inserted directly below the heading in the Word document, followed by a short explanation of the screen and its role in the project workflow.");
            $content .= "Figure {$section}: {$topic} screen of the Online Bidding System\n\n";
        } elseif (str_contains($title, 'CODE')) {
            $content .= p("This section presents the important source code area related to {$topic}. In the final Word document, include only the most important code snippets and mention the file name before each snippet. Full project files can be submitted separately with the source code folder.");
            $content .= filler($topic);
        } elseif (str_contains($title, 'BIBLIOGRAPHY')) {
            $content .= table_md(['Source', 'Reference'], [['PHP Documentation', 'https://www.php.net/docs.php'], ['MySQL Documentation', 'https://dev.mysql.com/doc/'], ['Bootstrap Documentation', 'https://getbootstrap.com/docs/'], ['OWASP', 'https://owasp.org/'], ['Razorpay Documentation', 'https://razorpay.com/docs/']]);
        } elseif (str_contains($title, 'CONCLUSION')) {
            $content .= p("The Online Bidding System successfully demonstrates the development of a secure and structured web-based auction platform. The project fulfils its major objectives by providing user registration, authentication, product posting, bidding, bid history, notifications, admin control, payment record support, and documentation.");
            $content .= p("The project also provided practical learning in PHP, MySQL, HTML, CSS, Bootstrap, JavaScript, database design, session management, secure coding, testing, and report writing. It can be further improved with real-time bidding, mobile application support, analytics, and advanced payment features.");
        } else {
            $content .= filler($topic);
        }
        if (in_array($section, ['2.2 RDBMS', '4.5 Functional Requirements', '4.6 Non-Functional Requirements', '5.5 Data Dictionary', '7.6 Functional Test Cases'])) {
            $content .= table_md(['Item', 'Description'], [['User', 'Registration, login, profile, and bidding activities'], ['Product', 'Auction listing and product details'], ['BidHistory', 'Transparent record of bids'], ['Notification', 'User and admin communication'], ['Admin', 'Monitoring and management']]);
        }
    }
    $content .= "## Chapter Summary\n" . p("This chapter explained the important concepts related to {$title}. The discussion connects academic theory with the implemented Online Bidding System and supports project presentation, viva preparation, and final documentation.");
    $chapters[] = ['file' => $file, 'content' => $content];
}

$master = $front;
foreach ($chapters as $chapter) {
    file_put_contents($chapterDir . '/' . $chapter['file'], $chapter['content']);
    $master .= $chapter['content'] . "\n[CHAPTER BREAK]\n\n";
}

file_put_contents($outFile, $master);
echo "Sample-style report generated: {$outFile}\n";

