-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 15, 2026 at 10:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `handb_education`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$aHq3ZxAjXoAZrads2lxpbeKrGNApPAPi1ixynIdbbzacE0qX9z7fW', '2026-04-08 09:51:19');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `branch_name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_name`, `address`, `image`, `phone`, `email`, `latitude`, `longitude`, `created_at`) VALUES
(1, 'Maninagar', '203, Ravish Complex, Maninagar Cross Rd, above Sales India, Balvatika, Maninagar, Ahmedabad, Gujarat 380008', '../uploads/branches/maninagar.jpg', '9427664076', 'info@hnbinfo.com', '', '', '2026-04-08 11:26:51'),
(2, 'Gandhinagar', '302 , Kailash Sagar Complex ,Above SBI Bank,Nr.GH-5 Cricle,Sector 17-22 Road, Gandhinagar', '../uploads/branches/1776230630_Gandhinagar.jpg', '9737040893', 'info@hnbinfo.com', '', '', '2026-04-15 05:23:50'),
(3, 'NIKOL', '1st Floor, Omkar Plaza, 101-104, Hindva Cross Rd, opp. Bandhan bank, New India Colony,Nikol, Ahmedabad, Gujarat 382350', '../uploads/branches/1776230786_nikol.jpg', '8780535899', 'info@hnbinfo.com', '', '', '2026-04-15 05:26:26'),
(4, 'KUDASAN', 'A-214 Pramukh Arcade,Reliance Cross Rd,Kudasan,Gandhinagar, Gujarat 382421', '../uploads/branches/1776230977_kudasan.jpeg', '7359820893', 'info@hnbinfo.com', '', '', '2026-04-15 05:29:37'),
(5, 'MEHSANA', '1st floor Chamunda arcade Near mehsana nagrik bank, Radhanpur road,mehsana - 384002', '../uploads/branches/1776230997_mehsana.jpeg', '7621040893', 'info@hnbinfo.com', '', '', '2026-04-15 05:29:57'),
(6, 'BOPAL', '201, Aaradhya business temple Nr.celebration city centre Opposite.chitvan bunglow Gala Ghym khana road South Bopal', '../uploads/branches/1776231078_bopal.jpg', ' 9898910676', 'info@hnbinfo.com', '', '', '2026-04-15 05:31:18'),
(7, 'GURUKUL', '302, 3rd Floor, Sankalp Square, Gurukul Rd, near Gurukul Metro Station, Sushil Nagar Society, Memnagar, Ahmedabad, Gujarat 380052', '../uploads/branches/1776234723_Grukul.jpeg', '9274564076', 'info@hnbinfo.com', '', '', '2026-04-15 06:32:03');

-- --------------------------------------------------------

--
-- Table structure for table `chapter_subparts`
--

CREATE TABLE `chapter_subparts` (
  `id` int(11) NOT NULL,
  `chapter_id` int(11) NOT NULL,
  `subpart_title` varchar(200) NOT NULL,
  `subpart_content` text DEFAULT NULL,
  `subpart_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `submitted_at`) VALUES
(1, 'Abc', 'abc@gmail.com', '7894561230', 'Testing', 'Testing', '2026-04-08 11:28:21'),
(6, 'Patel', 'amit@gmail.com', '9874561230', 'Testing From Website', 'Testing From Website', '2026-04-11 06:55:27');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `duration` varchar(100) DEFAULT '3-6 Months',
  `image` varchar(255) DEFAULT NULL,
  `chapters` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `duration`, `image`, `chapters`, `created_at`) VALUES
(3, 'Cyber Security', 'Cyber Security is the practice of protecting systems, networks, programs, and data from digital attacks such as hacking, malware, phishing, and data breaches. It involves technologies, processes, and best practices designed to ensure confidentiality, integrity, and availability (CIA triad) of information.', '6-8 Months', '../uploads/courses/cybersecurity.jpg', '[{\"title\":\"A+ (Hardware)\",\"subparts\":[\"Computer hardware components (CPU, RAM, HDD\\/SSD)\",\"Input\\/output devices\",\"Operating systems basics (Windows, Linux, macOS)\",\"Software installation & configuration\",\"Basic networking concepts\",\"Troubleshooting techniques\",\"Mobile devices & configuration\",\"Printers & peripheral devices\",\"Security fundamentals (basic level)\",\"Preventive maintenance\"]},{\"title\":\"N+ (Networking Fundamentals)\",\"subparts\":[\"Network types (LAN, WAN, MAN)\",\"OSI & TCP\\/IP models\",\"IP addressing (IPv4 & IPv6)\",\"Subnetting basics\",\"Network devices (router, switch, firewall)\",\"Wireless networking concepts\",\"Network protocols (HTTP, FTP, DNS, DHCP)\",\"Network security basics\",\"Troubleshooting networks\",\"Network topologies\"]},{\"title\":\"CCNA (Cisco Certified Network Associate)\",\"subparts\":[\"Routing and switching concepts\",\"VLANs and trunking\",\"IP routing protocols (OSPF, EIGRP basics)\",\"Network access control\",\"WAN technologies\",\"Wireless networking setup\",\"Network automation basics\",\"Security fundamentals (ACLs)\",\"Cisco device configuration (CLI)\"]},{\"title\":\"MCSA (Microsoft Certified Solutions Associate)\",\"subparts\":[\"Windows Server installation\",\"Active Directory (AD DS)\",\"User & group management\",\"Group Policy Objects (GPO)\",\"DNS & DHCP configuration\",\"File & storage services\",\"Virtualization (Hyper-V)\",\"System security policies\",\"Backup & recovery\",\"Server troubleshooting\"]},{\"title\":\"AWS (Amazon Web Services \\u2013 Cloud Computing)\",\"subparts\":[\"Cloud computing basics\",\"AWS global infrastructure\",\"EC2 (virtual servers)\",\"S3 (storage services)\",\"IAM (Identity & Access Management)\",\"Cloud security practices\",\"VPC (Virtual Private Cloud)\",\"Load balancing & auto-scaling\",\"Monitoring (CloudWatch)\",\"Pricing & billing basics\"]},{\"title\":\"Ethical Hacking\",\"subparts\":[\"Footprinting & reconnaissance\",\"Scanning networks\",\"Enumeration techniques\",\"Malware threats (viruses, trojans)\",\"System hacking methods\",\"Social engineering attacks\",\"Web application attacks (SQL injection, XSS)\",\"Wireless hacking\",\"Cryptography basics\",\"Penetration testing tools (Kali Linux, Metasploit)\"]}]', '2026-04-08 11:12:44'),
(5, 'Web Developing', 'Web Design is the practice of developing websites. It includes everything from content and multimedia to strategy and organization. A Web Designer is responsible for producing the visual components of a website, such as a layout, color scheme, typography, and graphics.\r\n \r\nA skilled Web Designer will also know user experience (UX) and how to build intuitive websites to use and navigate. The design and maintenance of websites need a wide range of skills.', '5-6 Months', '../uploads/courses/1776058655_web-design-company.jpg', '[{\"title\":\"C\",\"subparts\":[\"Introduction\",\"Comment\",\"Input\\/Output\",\"Literals\",\"Input\\/Output\",\"Datatypes\\/Constants\",\"Operators\",\"If-else \\/ Switch\",\"Loop\",\"Array\",\"Functions \\/ Recursion\",\"String\",\"Pointer\",\"Structures\"]},{\"title\":\"C++\",\"subparts\":[\"Introduction \\/ Syntax\",\"Comment , Input\\/Output\",\"Literals , Variable\",\"Datatypes \\/ Operators\",\"If-else \\/ Switch\",\"Array \\/ String\",\"Functions \\/ Recursion\",\"Pointer \\/ Structures\",\"Oops Concept\",\"Class And Object\",\"Access Specifier\",\"Constructor \\/ Destructor\",\"Inheritance \\/ Encapsulation \\/ Polymorphism\",\"Abstraction \\/ Friend Functions\",\"Try - Catch Exceptions\"]},{\"title\":\"HTML \\/ HTML:5\",\"subparts\":[\"HTML introduction\",\"HTML Structure\",\"HTML elements \\/ attributes \\/ Comments \\/ Tags\",\"Difference Tags\",\"Lists \\/ Tables\",\"Media - Audio , Video ,Iframe\",\"Image \\/ Link\",\"Form\",\"All Html:5 Tags\"]},{\"title\":\"CSS\",\"subparts\":[\"Css Types\",\"Color & Background Color\",\"Box - Model\",\"Text - Fonts\",\"Icons \\/ Lists \\/ Link \\/ Tables Design\",\"Hover , After and Before Use\",\"Navigation Bar\",\"Dropdown menu\",\"Float & Clear\",\"Position \\/ Overflow\",\"Image Gallery\",\"Gradients \\/ Transition \\/ Animations\",\"Flex\",\"Grid\",\"Media Queries\",\"Website Layout \\/ templates \\/ Website Design\"]},{\"title\":\"Javascript\",\"subparts\":[\"Introduction \\/ Syntax\",\"Types Of Javascript\",\"Variables \\/ Datatypes\",\"DIfference Between Var \\/ Let \\/ Const\",\"ES6 templates\",\"Operators\",\"If-else \\/ Switch\",\"Arrays\",\"Functions\",\"Object\",\"Loops\",\"Events\",\"Document Object Model\",\"Browser Object Model\",\"Navigator , GoBack and Forward\",\"prompt, Alert , Confirm Box\",\"Math Functions\",\"Form Validation\",\"Error - Handling\",\"Project\"]},{\"title\":\"PHP\",\"subparts\":[\"Introduction \\/ Syntax\",\"Variables \\/ Datatypes\",\"Operators\",\"Conditional Formatting\",\"Looping \\/ Array\",\"PHP Functions\",\"Working With Form\",\"Isset Include Function\",\"Php Validation\",\"Working With Mysql\",\"Database Using Mysql\",\"Session \\/ Cookies\",\"Project\"]},{\"title\":\"Python\",\"subparts\":[\"Introduction \\/ Syntax\",\"Datatypes \\/ Operators\",\"Python Data Preprocessing\",\"Python Mysql Connection\",\"Django Framework\",\"Project\"]},{\"title\":\"Live Project\",\"subparts\":[\"Cpanel\",\"Domain\",\"How to Work\",\"Database Connectivity\",\"How to upload\",\"Live code Changes\"]}]', '2026-04-13 05:37:35'),
(6, 'CCC (Course of Computer Concepts)', 'This course is designed to aim at imparting a basic level IT Literacy programme for the common man. This programme has essentially been conceived with an idea of giving an opportunity to the common man to attain computer literacy thereby contributing to increased and speedy PC penetration in different walks of life.', '1.5-2 Months', '../uploads/courses/1776061325_galleriaburgas-768x768.png', '[{\"title\":\"Computer Fundamentals\",\"subparts\":[\"English Typing\",\"Notepad\",\"WordPad\",\"Ms Word\",\"Basic Information For Word\",\"File \\/ Font \\/paragraph \\/ Styles menu\",\"Home \\/ Insert \\/ pages \\/ Table\",\"Illustrations\",\"Hyperlink\",\"Bookmark\",\"Header & Footer\",\"WaterMark\",\"Page layout Setup\",\"Mailing tab \\/ Reference Tab\",\"View tab\"]},{\"title\":\"Ms Excel\",\"subparts\":[\"Introduction\",\"Mark Sheet\",\"Salary Slip\",\"All tab\",\"Conditional Formatting\",\"Cells \\/ Formula\",\"Filter and Advanced Filter\",\"Data Validations\",\"What if Analysis\"]},{\"title\":\"Ms Powerpoint\",\"subparts\":[\"Creating Slides\"]},{\"title\":\"Ms Outlook\",\"subparts\":[\"Introduction to Ms Outlook\"]},{\"title\":\"Gujarati Typing\",\"subparts\":[\"Gujarati Typing(Shruti)\",\"Gujarati Typing (Indic input)\",\"Gujarati typing (Macro Soft Indic Input)\"]},{\"title\":\"Installation of Os\",\"subparts\":[\"How to install Os 7 , 10\"]},{\"title\":\"Software\",\"subparts\":[\"Software installation\"]}]', '2026-04-13 06:22:05'),
(7, 'Tally', 'A tally is a continuous count of something, like the number of words in a document, or the number of favors your best friend owes you. To tally is to add up, like keeping the score of a game.', '2-3 Months', '../uploads/courses/1776067664_advanced-tally.jpg', '[{\"title\":\"Basic Accounting\",\"subparts\":[\"Installation of Software\",\"Installation of Tally Home Screen\",\"Company Creation Info\",\"Accounting Masters\",\"Definition of Account\",\"Types of Accounting\",\"basic words of Accounts\",\"Golden Rules of Accounting\",\"Account Info\",\"Voucher Type\",\"Reports\",\"Exporting Data im xlm,Excel\",\"Effects on Trial Balance\"]},{\"title\":\"Fundamentals Of Accouting\",\"subparts\":[\"Introduction\",\"Accounting Terms\",\"Accounting Assumptions ,Concepts and Principles\",\"Double Entry System Of Accounting\",\"Types of Accounts\",\"The Golden Rules Of Accounting\",\"SourceDocuments For Accounting\",\"Recording Of business transactions\",\"Ledger\",\"Trail Balance\",\"Subsidiary Book control Accounts\",\"Finacial Statements\",\"key Takeways\",\"Prectice Exercises\"]},{\"title\":\"Maintaining Chart of Accounts in Tally prime\",\"subparts\":[\"introduction\",\"Company Creation\",\"company features andConfigurations\",\"Chart of Accounts\",\"Ledger Creation\",\"Group Creation\",\"Displaying Groups and Ledgers\",\"Deletion of groups and Ledgers\",\"Key Takeways\",\"Shortcutkeys\",\"Practice Exercises\"]},{\"title\":\"Maintaining stock Keeping Units(SKU)\",\"subparts\":[\"Introduction\",\"Inventory masters in Tally prime\",\"Creation Inventory Masters\",\"Reports\",\"Key Takeways\",\"Shortcut keys\",\"Practice Exercises\"]},{\"title\":\"Recording Day-to-Day Transactions in Tally prime\",\"subparts\":[\"Introduction\",\"Business Transactions\",\"Accounting Vouchers\",\"Key Takeways\",\"Shortcut keys\",\"Practice Exercises\"]},{\"title\":\"Accounts Receivable and Payble Mangment\",\"subparts\":[\"Introduction\",\"Maintaining Bill-wise Details\",\"Activation of maintain Bill-wise Details Feature\",\"New Reference\",\"Against Reference\",\"Advance\",\"On Account\",\"Stock Category Report\",\"Chancing the Financial Year Tally prime\",\"Key Takeways\",\"Shortcut keys\",\"Practice Exercises\"]},{\"title\":\"MIS Reports\",\"subparts\":[\"Introduction\",\"Advance of management information systems\",\"MIS Reports in Tally prime\",\"Key Takeways\",\"Shortcut keys\",\"Practice Exercises\"]},{\"title\":\"Getting Started with GST\",\"subparts\":[\"Introduction\",\"Enabling GST and Defining Tax Details\",\"Transferring Input Tax credit to GST\",\"Intrastate supply of Goods\",\"interstate supply\",\"Return of Goods\",\"Supplies Inclusive of tax\",\"Defining Tax Rates at Master and Transaction Levels\",\"GST Reports\",\"Input Tax credit set off\",\"GST Tax Payment\",\"exporting GSTR-1 return and uploding in GST Portal\",\"Accounting of supply of services\",\"accounting of Exempted services\",\"Key Takeways\",\"Shortcut keys\",\"Practice Exercises\"]},{\"title\":\"Recording Vouchers withTDS(Tax Deducted at Source)\",\"subparts\":[\"Basic Concepts Of TDS\",\"Activation ofTDS feature inTally prime\",\"TDS statutory masters\",\"Booking of Expenses inOurchase Voucher\",\"TDS Report\"]},{\"title\":\"Introduction To Gst\",\"subparts\":[\"Introduction\",\"Getting Started with GST\",\"Recording Advanced Entries\",\"GST Adjustment and Return Filing\",\"Getting Started with GST(Services)\",\"Recording Advanced Entries\",\"Migration to Tally prime\"]},{\"title\":\"Advance Accounting\",\"subparts\":[\"Cost center &Cost Categris\",\"Bank Reconization Statement\",\"Multiple Currencies\",\"Scenario management\",\"Petty Cash\"]},{\"title\":\"Inventory Info\",\"subparts\":[\"Stock item\",\"Stock Groups\"]},{\"title\":\"Advance Inventory\",\"subparts\":[\"Order processing\",\"Recorder levels\",\"Tracking Numbers\",\"Price Levels and price lists\",\"Multiple Godown\\/Stock Location\\/Int.G\\/w Transfer\",\"Different Actual and Billed Quantities\",\"Job Costing\",\"Optional voucher&Scenario Management\",\"Point of Sale\"]},{\"title\":\"Payroll Accounting and Compiiance\",\"subparts\":[\"Configuring Payroll in Tally prime\",\"Creating Payroll Masters\",\"Processing Payroll in Tally prime\",\"Accounting For Empoyer Pf Contribution\",\"Accounting For Employer ESI Contributuion\",\"Payment Of professional Tax\",\"Generating payroll Reports\",\"Value Added tax (VAT)\",\"Introduction Of TDS\"]},{\"title\":\"GST\",\"subparts\":[\"Introduction Of Gst\",\"Registration Of Gst number\",\"Entries of Gst Transiton\",\"Gst Reports\",\"Gst Returns\",\"Time Line For payment Of Gst\",\"Modes of Payment\",\"Challan Reconizillation\"]},{\"title\":\"Intrastate Supply Of Goods\",\"subparts\":[\"Instrastate Outward Supply\",\"Instrastate Inward Supply\"]},{\"title\":\"Return Of Goods\",\"subparts\":[\"Purchase Returns\",\"Sales Returns\"]},{\"title\":\"Defining Tax Rates At master And Transaction levels\",\"subparts\":[\"Gst Rates At Stock group Level\",\"gst Rates At Stock Iteam Level\",\"Gst Rate At Transaction Level\"]},{\"title\":\"TDS (Tax DEDUCATION AT SOURCE)\",\"subparts\":[\"Action Of TDS Feature InTally prime\",\"Configuring TDS At Ledger level\",\"Configuring TDS At Group level\",\"Booking Of Expences In Purchase Voucher\",\"TDS Statutory\",\"TDS Reports\"]}]', '2026-04-13 08:07:44'),
(8, 'Cloud Computing', 'Cloud computing is the use of off-site systems to help computers store, manage, process, and/or communicate information. These off-site systems are hosted on the cloud (or the internet) instead of on your computer or other local storage. They can encompass anything from email servers to software programs, data storage, or even increasing your computer’s processing power. The “cloud” is a term that simply means “the internet.”', '5-6 Months', '../uploads/courses/1776073039_istockphoto-1250795606-612x612-1.jpg', '[{\"title\":\"A+\",\"subparts\":[\"WHAT IS COMPUTER\",\"PC COMPONENTS\",\"WHAT IS HARDWARE\",\"WHAT IS SOFTWARE\",\"WHAT IS OPERATING SYSTEM\",\"32-BIT VS 64-BIT\",\"DISK MANAGEMENT\",\"USER MANAGEMENT\",\"DUAL BOOT\",\"GRUB-UP\",\"PASSWORD BYPASS\",\"CMD INTERNAL-EXTERNAL COMMAND\",\"FILE SYSTEM\",\"BOOTING SEQUENCE OF COMPUTER\",\"BOOTMGR ERROR\",\"BIOS\",\"TYPES OF MEMORY\",\"STORAGE DEVICE\",\"PROCESSER\",\"MOTHERBOARD\",\"WHAT IS SMPS\",\"MOTHERBOARD CONNECTOR\",\"PC BULDING\",\"TROUBLESHOOTING\"]},{\"title\":\"N+\",\"subparts\":[\"WHAT IS NETWORK\",\"TYPES OF NETWORK\",\"NETWORK TOPOLOGY\",\"NETWORK ADDRESS\",\"IP ADDRESS\",\"IPV4 CLASS\",\"SUBNETING\",\"CIDR\",\"FLSM \\/ VLSM\",\"DATA SHARING\",\"PRINTER SHARING\",\"MAP NETWORK DRIVE\",\"REMOTE DESKTOP\",\"ANYDESK\",\"TEAM VIEWER\",\"LAN SCHOOL\",\"IP MESSENGER\",\"NETWORK DEVICE\",\"NETWORK CABLE\",\"NETWORK PROTOCOL\",\"OSI REFERENCE MODEL\",\"CCTV\",\"OUTLOOK CONFIGRATION\",\"TELNET\",\"PROXY SERVER\",\"WEB SERVER (HTTP)\",\"FTP SERVER\",\"DHCP SERVER\",\"DNS SERVER\",\"ADDS\",\"WIRELESS ROUTER\",\"TROUBLESHOOTING\"]},{\"title\":\"CCNA\",\"subparts\":[\"Basic Of Networking\",\"Review of Ethernet Networking and Data Encapsulation\",\"Introduction to TCP\\/IP\",\"Easy Subnetting\",\"Variable length Subnet Masks ( VLSMs ), Summarization and Troubleshooting TCP\\/IP\",\"Cisco\\u2019s Internetworking Operating System ( IOS )\",\"Managing a Cisco Internetwork\",\"IP Routing\",\"Enhanced IGRP ( EIGRP ) and Open Shortest Path First ( OSPF )\",\"Layer-2 Switching and Spanning Tree Protocol ( STP )\",\"Virtual LANs ( VLANs )\",\"Security\",\"Network Address Translation ( NAT )\",\"Wireless\",\"Internet Protocol Version 6 ( IPv6 )\",\"Wide Area Netwokrs\"]},{\"title\":\"MCSA\",\"subparts\":[\"Implementing Active Directory Domain Services\",\"Configuring Domain Name Service for Active Directory Domain Services\",\"Configuring Active Directory Objects and Trusts\",\"Configuring Active Directory Domain Services Sites and Replication\",\"Creating and Configuring Group Policy\",\"Configuring User Environments Using Group Policy\",\"Implementing Security Using Group Policy\",\"Implementing an Active Directory Domain Services Monitoring Plan\",\"Implementing an Active Directory Domain Services Maintenance Plan\",\"Troubleshooting AD DS, DNS and Replication Issues\",\"Troubleshooting Group Policy Issues\",\"Implementing an Active Directory Domain Services Infrastructure\",\"Planing And Configuration IPv4\",\"configuring and trouble shooting DHCP\",\"Configuring and Troubleshooting DNS\",\"Configuring and troubleshooting IPv6 TCP\\/IP\",\"Configuring and Troubleshooting Routing and Remote Access\",\"Installing ,Configuring and Troubleshooting the Network Policy Server Role Service\",\"Implementing Network Access Protection\",\"Increasing Security for Windows Servers\",\"Increasing Security for Network Communication\",\"Configuring and Troubleshooting Network File And print Services\",\"Optimizing Data Access fo Branch Offices\",\"Controlling and Monitoring Network Storage\",\"Recovering Network Data and Servers\",\"Monitoring Windows Servers Network Infrastucture Servers\"]},{\"title\":\"AWS (Amazon Web Services \\u2013 Cloud)\",\"subparts\":[\"Introduction to AWS\",\"Amazon Simple Storage Service (Amazon S3) and Amazon Glacier Storage\",\"Amazon Elastic Compute Cloud (Amazon EC2) and Amazon Elastic Block Store (Amazon EBS)\",\"Amazon Virtual Private Cloud (Amazon VPC)\",\"Elastic Load Balancing, Amazon CloudWatch, and Auto Scaling\",\"AWS Identity and Access Management (IAM)\",\"Databases and AWS\",\"SQS, SWF, and SNS\",\"Domain Name System (DNS) and Amazon Route 53\",\"Amazon ElastiCache\",\"Additional Key Services\",\"Security on AWS\",\"AWS Risk and Compliance\",\"Architecture Best Practices\"]}]', '2026-04-13 09:37:19'),
(9, 'Python', 'Python is a computer programming language often used to build websites and software, automate tasks, and conduct data analysis. Python is a general-purpose language, meaning it can be used to create a variety of different programs and isn’t specialized for any specific problems. This versatility, along with its beginner-friendliness, has made it one of the most-used programming languages today. A survey conducted by industry analyst firm RedMonk found that it was the second-most popular programming language among developers in 2021', '2-2.5 Months', '../uploads/courses/1776073892_image-300x157.jpg', '[{\"title\":\"Python Introduction\",\"subparts\":[\"Python Syntax\",\"Variables\",\"Numbers\"]},{\"title\":\"Primitive Types\",\"subparts\":[\"Casting\",\"Strings\",\"Operators\",\"Lists\",\"Tuples\",\"Sets\",\"Dictionaries\",\"If..Else\",\"While Loops\",\"For Loops\"]},{\"title\":\"Python Data Processing\",\"subparts\":[\"Functions\",\"Lambda\",\"Arrays\",\"Classes \\/ Objects\",\"Iterators\",\"Modules\",\"Python Try.. Except\",\"File Handling\",\"Read Files\",\"Write\\/Create Files\",\"Delete Files\"]},{\"title\":\"Python MySQL\",\"subparts\":[\"Mysql Introduction\",\"Database\",\"Table\",\"Insert \\/ Select\",\"Where Condition\",\"Order By\",\"Delete \\/ Drop Tables\",\"Update\",\"Limit\",\"Join\"]},{\"title\":\"Django\",\"subparts\":[\"Introduction\",\"Install Django\",\"Django Project Create\",\"Django Create App\",\"Django Views\",\"Django Urls\",\"Django Templates\",\"Django Models\"]}]', '2026-04-13 09:51:32'),
(10, 'AWS', 'Amazon Web Services (AWS) is the world’s most comprehensive and broadly adopted cloud platform, offering over 200 fully featured services from data centers globally. Millions of customers—including the fastest-growing startups, largest enterprises, and leading government agencies—are using AWS to lower costs, become more agile, and innovate faster.', '1-1.5 Months', '../uploads/courses/1776076449_images.png', '[{\"title\":\"Introduction to AWS\",\"subparts\":[\"What Is Cloud Computing?\",\"AWS Fundamentals\",\"AWS Cloud Computing Platform\",\"Summary\",\"Exam Essentials\",\"Review Questions\"]},{\"title\":\"Amazon Simple Storage Service (Amazon S3) and Amazon Glacier Storage\",\"subparts\":[\"Introduction\",\"Object Storage versus Traditional Block and File Storage\",\"Amazon Simple Storage Service (Amazon S3) Basics\",\"Buckets\",\"Amazon S3 Advanced Features\",\"Amazon Glacier\",\"Summary\",\"Exam Essentials\",\"Exercises\",\"Review Questions\"]},{\"title\":\"Amazon Elastic Compute Cloud (Amazon EC2) and Amazon Elastic Block Store (Amazon EBS)\",\"subparts\":[\"Introduction\",\"Amazon Elastic Compute Cloud (Amazon EC2)\",\"Amazon Elastic Block Store (Amazon EBS)\",\"Summary\",\"Exam Essentials\",\"Exercises\",\"Review Questions\"]},{\"title\":\"Amazon Virtual Private Cloud (Amazon VPC)\",\"subparts\":[\"Introduction\",\"Amazon Virtual Private Cloud (Amazon VPC)\",\"Subnets\",\"Route Tables\",\"Internet Gateways\",\"Dynamic Host Configuration Protocol (DHCP) Option Sets\",\"Elastic IP Addresses (EIPs)\",\"Elastic Network Interfaces (ENIs)\",\"Endpoints\",\"Peering\",\"Security Groups\",\"Network Access Control Lists (ACLs)\",\"Network Address Translation (NAT) Instances and NAT Gateways\",\"Virtual Private Gateways (VPGs), Customer Gateways (CGWs), and Virtual Private Networks (VPNs)\"]},{\"title\":\"Elastic Load Balancing, Amazon CloudWatch, and Auto Scaling\",\"subparts\":[\"Introduction\",\"Elastic Load Balancing\",\"Amazon CloudWatch\",\"Auto Scaling\"]},{\"title\":\"AWS Identity and Access Management (IAM)\",\"subparts\":[\"Principals\",\"Authentication\",\"Authorization\",\"Other Key Features\"]},{\"title\":\"Databases and AWS\",\"subparts\":[\"Database Primer\",\"Amazon Relational Database Service (Amazon RDS)\",\"Amazon Redshift\",\"Amazon DynamoDB\",\"Exercises\"]},{\"title\":\"SQS, SWF, and SNS\",\"subparts\":[\"Amazon Simple Queue Service (Amazon SQS)\",\"Amazon Simple Workflow Service (Amazon SWF)\",\"Amazon Simple Notification Service (Amazon SNS)\"]},{\"title\":\"Domain Name System (DNS) and Amazon Route 53\",\"subparts\":[\"Domain Name System (DNS)\",\"Amazon Route 53 Overview\"]},{\"title\":\"Amazon ElastiCache\",\"subparts\":[\"Introduction\",\"In-Memory Caching\",\"Amazon ElastiCache\"]},{\"title\":\"Additional Key Services\",\"subparts\":[\"Introduction\",\"Storage and Content Delivery\",\"Security\",\"Analytics\",\"DevOps\"]},{\"title\":\"Security on AWS\",\"subparts\":[\"Introduction\",\"Shared Responsibility Model\",\"AWS Compliance Program\",\"AWS Global Infrastructure Security\",\"AWS Account Security Features\",\"AWS Cloud Service-Specific Security\"]},{\"title\":\"AWS Risk and Compliance\",\"subparts\":[\"Introduction\",\"Overview of Compliance in AWS\",\"Evaluating and Integrating AWS Controls\",\"AWS Risk and Compliance Program\",\"AWS Reports, Certifications, and Third-Party Attestations\"]},{\"title\":\"Architecture Best Practices\",\"subparts\":[\"Introduction\",\"Design for Failure and Nothing Fails\",\"Implement Elasticity\",\"Leverage Different Storage Options\",\"Build Security in Every Layer\",\"Think Parallel\",\"Loose Coupling Sets You Free\",\"Don\\u2019t Fear Constraints\",\"Summary\",\"Exam Essentials\",\"Exercises\",\"Review Questions\"]}]', '2026-04-13 10:34:09'),
(11, 'C , C++', 'C++ is an object-oriented programming (OOP) language that is viewed by many as the best language for creating large-scale applications. C++ is a superset of the C language.\r\n\r\nA related programming language, Java, is based on C++ but optimized for the distribution of program objects in a network such as the Internet. Java is somewhat simpler and easier to learn than C++ and has characteristics that give it other advantages over C++. However, both languages require a considerable amount of study.', '2-3 Months', '../uploads/courses/1776078338_C_C_featuredimage.png', '[{\"title\":\"C\",\"subparts\":[\"Introduction\",\"Syntax\",\"Comment\",\"Input\\/Output\",\"Literals \\/ Variables\",\"Datatypes\\/Constants\",\"Operators\",\"If-else \\/ Switch\",\"Loop\",\"Functions \\/ Recursion\",\"Array\",\"String\",\"Pointer\",\"Structures\"]},{\"title\":\"C++\",\"subparts\":[\"Introduction\",\"Comment , Input\\/Output\",\"Syntax\",\"Literals \\/ Variables\",\"Datatypes \\/ Constants\",\"Operators\",\"If-else \\/ Switch\",\"Loops\",\"Array\",\"Functions \\/ Recursive\",\"String\",\"Pointer \\/ Structures(Limitations)\",\"Oops Concepts\",\"Access specifier\",\"Introduction of Class\",\"Constructor \\/ Destructor\",\"Encapsulaton\",\"Abstraction\",\"Inheritance & types\",\"Polymorphism\",\"Virtual function\",\"Friend function\",\"Try-catch Exceptions\"]}]', '2026-04-13 11:05:38'),
(13, 'Ethical Hacking', 'Ethical hacking involves an authorized attempt to gain unauthorized access to a computer system, application, or data. Carrying out an ethical hack involves duplicating strategies and actions of malicious attackers. This practice helps to identify security vulnerabilities which can then be resolved before a malicious attacker has the opportunity to exploit them.\r\n\r\nAlso known as “white hats,” ethical hackers are security experts that perform these security assessments. The proactive work they do helps to improve an organization’s security posture. With prior approval from the organization or owner of the IT asset, the mission of ethical hacking is opposite from malicious hacking. ', '1.5-2 Months', '../uploads/courses/1776078886_Ethical-Hacking-Cryptography-for-Hackers.jpg', '[{\"title\":\"Ethical Hacking\",\"subparts\":[\"Introduction\",\"Enumeration\",\"Hacking Mobile Platforms\",\"Sniffing\",\"Scanning Networks\",\"Social Engineering\",\"Hacking Webservers\",\"Footprinting and Reconnaissance\",\"Denial Of Services\",\"Session Hijacking\",\"Hacking Web Applications\",\"SQL Injection\",\"Hacking Wireless Networks\",\"Malware Threats\",\"System Hacking\",\"Evading IDS, Firewalls, and Honeypots\"]}]', '2026-04-13 11:14:46'),
(14, 'HTML , CSS , JS', 'So, when a web designer is given an end goal like “create a webpage that has this header, this font, these colors, these pictures, and an animated unicorn walking across the screen when users click on this button,” the web designer’s job is to take that big idea and break it apart into tiny pieces, and then translate these pieces into instructions that the computer can understand — including putting all these instructions in the correct order or syntax', '2-3 Months', '../uploads/courses/1776079627_htmlcssjs-overview.png', '[{\"title\":\"HTML \\\\ HTML:5\",\"subparts\":[\"HTML introduction\",\"HTML structure\",\"HTML elements\",\"HTML attributes\",\"HTML Comments\",\"HTML tags\",\"head body\",\"heading\",\"paragraph,blockquote,quotes\",\"bold, italic, underline\",\"big, small, strong ins,del,strike,sub,sup\",\"mark tag,marquee\",\"Lists\",\"Tables\",\"HTML Media (Audio , Video , Iframe)\",\"Image\",\"Link\",\"Form\"]},{\"title\":\"CSS\",\"subparts\":[\"Css Types\",\"Color & Background\",\"Box-Model\",\"Class \\/ Id\",\"Text Fonts\",\"Position\",\"Float and Clear\",\"Hover , After and Before\",\"Navigation\",\"Dropdown\",\"Image Gallery\",\"Gradients \\/ Transform\",\"Transition \\/ Animations\",\"Flex-Box\",\"Grid\",\"Media Queries\",\"Website Layout\",\"Templates\",\"Website\"]},{\"title\":\"Javascript\",\"subparts\":[\"Types\",\"Syntax \\/ Variables \\/ Datatypes\",\"Operators\",\"If-Else\"]}]', '2026-04-13 11:27:07'),
(16, 'Hardware , Networking', 'Hardware :\r\nHardware, as name suggest, are tools, machines and other durable equipment’s i.e. physical part of components such as keyboard, mouse, sound card, etc. and are required to function.\r\n\r\nNetworking :\r\nNetworking, as name suggests, is simple exchange of information or services, allows devices to be connected to each other on network and help user to share resources and in communication.', '2-2.5 Months', '../uploads/courses/1776080203_hardware-and-networking-500x500-1.webp', '[{\"title\":\"Hardware (A+)\",\"subparts\":[\"WHAT IS COMPUTER\",\"PC COMPONENTS\",\"WHAT IS HARDWARE\",\"WHAT IS SOFTWARE\",\"WHAT IS OPERATING SYSTEM\",\"32-BIT VS 64-BIT\",\"DISK MANAGEMENT\",\"USER MANAGEMENT\",\"DUAL BOOT\",\"GRUB-UP\",\"PASSWORD BYPASS\",\"CMD INTERNAL-EXTERNAL COMMAND\",\"FILE SYSTEM\",\"BOOTING SEQUENCE OF COMPUTER\",\"BOOTMGR ERROR\",\"BIOS\",\"TYPES OF MEMORY\",\"STORAGE DEVICE\",\"PROCESSER\",\"MOTHERBOARD\",\"WHAT IS SMPS\",\"MOTHERBOARD CONNECTOR\",\"PC BULDING\",\"TROUBLESHOOTING\"]},{\"title\":\"N+ (Networking Fundamentals)\",\"subparts\":[\"WHAT IS NETWORK\",\"TYPES OF NETWORK\",\"NETWORK TOPOLOGY\",\"NETWORK ADDRESS\",\"IP ADDRESS\",\"IPV4 CLASS\",\"SUBNETING\",\"CIDR\",\"FLSM \\/ VLSM\",\"DATA SHARING\",\"PRINTER SHARING\",\"MAP NETWORK DRIVE\",\"REMOTE DESKTOP\",\"ANYDESK\",\"TEAM VIEWER\",\"LAN SCHOOL\",\"IP MESSENGER\",\"NETWORK DEVICE\",\"NETWORK CABLE\",\"NETWORK PROTOCOL\",\"OSI REFERENCE MODEL\",\"CCTV\",\"OUTLOOK CONFIGRATION\",\"TELNET\",\"PROXY SERVER\",\"WEB SERVER (HTTP)\",\"FTP SERVER\",\"DHCP SERVER\",\"DNS SERVER\",\"ADDS\",\"WIRELESS ROUTER\",\"TROUBLESHOOTING\"]}]', '2026-04-13 11:36:43'),
(17, 'CISCO (CCNA , CCNP)', 'Duis aliquam ac pretium molestie, arcu justo mattis dui, sed mattis purus turpis nec leo. Donec cursus ornare maximus et.\r\n\r\nMauris vestibulum mauris quis lorem imperdiet porta. Cras vel magna vitae tortor iaculis rutrum. Phasellus maximus ante id gravida efficitur. Aenean in mauris id tellus ultrices fermentum curabitur nibh mauris.', '2-2.5 Months', '../uploads/courses/1776080999_ccna-and-ccnp-logo.png', '[{\"title\":\"CCNA (Cisco Certified Network Associate)\",\"subparts\":[\"Basic Of Networking\",\"Review of Ethernet Networking and Data Encapsulation\",\"Introduction to TCP\\/IP\",\"Easy Subnetting\",\"Variable length Subnet Masks ( VLSMs ), Summarization and Troubleshooting TCP\\/IP\",\"Cisco\\u2019s Internetworking Operating System ( IOS )\",\"Managing a Cisco Internetwork\",\"IP Routing\",\"Enhanced IGRP ( EIGRP ) and Open Shortest Path First ( OSPF )\",\"Layer-2 Switching and Spanning Tree Protocol ( STP )\",\"Virtual LANs ( VLANs )\",\"Security\",\"Network Address Translation ( NAT )\",\"Wireless\",\"Internet Protocol Version 6 ( IPv6 )\",\"Wide Area Netwokrs\"]},{\"title\":\"Cisco Certified Network Professional\",\"subparts\":[\"Routing Fundamentals\",\"Switch\",\"EIGRP\"]}]', '2026-04-13 11:49:59'),
(18, 'Server Administrator', 'A server administrator, or admin has the overall control of a server. This is usually in the context of a business organization, where a server administrator oversees the performance and condition of multiple servers in the business organization, or it can be in the context of a single person running a game server.\r\n\r\nThe Server Administrator’s role is to design, install, administer, and optimize company servers and related components to achieve high performance of the various business functions supported by the servers as necessary. This includes ensuring the availability of client/server applications, configuring all new implementations, and developing processes and procedures for ongoing management of the server environment. Where applicable, the Server Administrator will assist in overseeing the physical security, integrity, and safety of the data center/server farm.', '2 Months', '../uploads/courses/1776081659_What-Do-Server-Administrators-Do-and-Do-I-Need-One_1.jpg', '[{\"title\":\"MCSA(Server Administrator)\",\"subparts\":[\"Implementing Active Directory Domain Services\",\"Configuring Domain Name Service for Active Directory Domain Services\",\"Configuring Active Directory Objects and Trusts\",\"Configuring Active Directory Domain Services Sites and Replication\",\"Creating and Configuring Group Policy\",\"Configuring User Environments Using Group Policy\",\"Implementing Security Using Group Policy\",\"Implementing an Active Directory Domain Services Monitoring Plan\",\"Implementing an Active Directory Domain Services Maintenance Plan\",\"Troubleshooting AD DS, DNS and Replication Issues\",\"Troubleshooting Group Policy Issues\",\"Implementing an Active Directory Domain Services Infrastructure\",\"Planing And Configuration IPv4\",\"configuring and trouble shooting DHCP\",\"Configuring and Troubleshooting DNS\",\"Configuring and troubleshooting IPv6 TCP\\/IP\",\"Configuring and Troubleshooting Routing and Remote Access\",\"Installing ,Configuring and Troubleshooting the Network Policy Server Role Service\",\"Implementing Network Access Protection\",\"Increasing Security for Windows Servers\",\"Increasing Security for Network Communication\",\"Configuring and Troubleshooting Network File And print Services\",\"Optimizing Data Access fo Branch Offices\",\"Controlling and Monitoring Network Storage\",\"Recovering Network Data and Servers\",\"Monitoring Windows Servers Network Infrastucture Servers\"]}]', '2026-04-13 12:00:59'),
(19, 'PHP', 'PHP (Hypertext Preprocessor) An extremely popular scripting language that is used to create dynamic Web pages. Combining syntax from the C and Java languages, PHP code is embedded within HTML pages for server side execution. It is commonly used to extract data out of a database on the Web server and present it on the Web page. Originally known as “Personal Home Page,” PHP is supported by all Web servers and widely used with the MySQL database.', '2-2.5 Months', '../uploads/courses/1776081888_meta-image.png', '[{\"title\":\"PHP\",\"subparts\":[\"Introduction of PHP\",\"PHP Variables\",\"Operators\",\"Conditional\",\"Switch Statement\",\"Looping\",\"Array\",\"PHP Functions\",\"Working with Form\",\"Isset Include Function\",\"PHP Validations\",\"Working with MYSQL\",\"Database using PHP MYSQL\",\"Session\",\"Cookie\",\"Project\"]}]', '2026-04-13 12:04:48'),
(20, 'Java', 'Java is a programming language and computing platform first released by Sun Microsystems in 1995. It has evolved from humble beginnings to power a large share of today’s digital world, by providing the reliable platform upon which many services and applications are built. New, innovative products and digital services designed for the future continue to rely on Java, as well.', '2 Months', '../uploads/courses/1776083083_what-is-core-java.png', '[{\"title\":\"J2SE (CORE JAVA)\",\"subparts\":[\"Introduction\",\"Installation of JDK, JRE,JVM\",\"Input\\/output\",\"Data types, literals\",\"Primitive and non primitives\",\"variables\",\"Operators\",\"If, If -else, If-elseif -else\",\"Ladder if \\/ Nested If\",\"Switch\",\"Loops\",\"Array\",\"String and string manipulating\",\"Class \\u2013 object\",\"Access specifier\",\"Constructor Destructor\",\"This, instance method\",\"Encapsulation\",\"Method in java\",\"Return parameterized method\",\"Non return parameterized  method\",\"Static variable & method\",\"Recursion method\",\"Inheritance\",\"polymorphism\",\"Super keyword\",\"Abstract class\",\"Type casting (object)\",\"Interface\",\"Exception handling\",\"Wrapper classes\"]},{\"title\":\"Advance Java\",\"subparts\":[\"Collection framework\",\"Collection of Objects\",\"Sets,lists,queue,Maps\",\"Retrieving elements from collection\",\"For-each method\",\"Iterator interface\",\"List Iterator\",\"Enumerations\",\"Linked list class & methods\",\"Array list class & methods\",\"Thread\",\"Single tasking\",\"Multi tasking\"]},{\"title\":\"AWT\",\"subparts\":[\"Introduction\",\"Container\",\"Components\",\"Event & Event Listener Interface\",\"Adapter Class\",\"Window Adapter\",\"Mouse Adapter\",\"Key adapter\",\"MouseMotionAdapter\",\"FocusAdapter\",\"ComponentAdapter\"]},{\"title\":\"Swing\",\"subparts\":[\"Diff btw AWT and SWING\",\"Swing package\",\"Swing container\",\"Top level containers\",\"Light-weight Containers\",\"componenets\",\"Awt+radiobutton\",\"JTable\",\"JCombobox\",\"JList\",\"JMenu\",\"JToggelbutton\",\"Events and events handling\",\"Layouts\"]},{\"title\":\"JDBC\",\"subparts\":[\"Download JAR and build connection\",\"introduction\",\"create database ,table\",\"Insert Query both way\",\"Data fetching\",\"Update data\",\"Select and alter query\",\"Delete data\",\"Drop database\",\"CURD operation\"]},{\"title\":\"JAVA WEB Devlopment\",\"subparts\":[\"Introduction to  servlet\",\"Introduction to  JSP\",\"Diff. bet. Servlet and jsp\",\"Setting tomcat server\",\"Learn how to start project\",\"Build path and connection to server\",\"Life cycle\",\"Syntax of jsp\",\"JSP Implicit Objects\",\"Client Request & Server Response\",\"Methods in Form Processing(post & get)\",\"Sessions\",\"Login & logout\",\"Website creation\"]}]', '2026-04-13 12:24:43'),
(21, 'Android', 'Android is an operating system for mobile devices such as smartphones and tablets that is developed by Google. It is a combination of software packages and Linux kernel.\r\n\r\nIt’s an open-source Google product. Hence, Android mobile users can link it with other Google products like email, cloud storage, etc. The Google-maintained OS system has a wide audience and developer-friendly features. This makes it a must-have skillset for any mobile app developer. If you are starting your career in the mobile app development industry, Android classes can help you develop a fresh perspective and introduce you to many job opportunities.', '5-6 Months', '../uploads/courses/1776084400_images-1-150x150.png', '[{\"title\":\"Android\",\"subparts\":[\"Introduction To Android\",\"Programming Paradigm\",\"Application Components\",\"Introduction to UI Design\",\"Layouts, Adapters & Views\",\"Event Handling\",\"Menus\",\"Action bars & Notifications\",\"Style\",\"Theme\",\"Custom Widget\",\"Focus Event\",\"Android Architecture\",\"Development with Android \\u2013 Platforms, Tools\",\"Setup Android Environment\"]},{\"title\":\"Database Connectivity\",\"subparts\":[\"Storage in Android\",\"Shared Preferences\",\"Shared Preferences Layout\",\"Work with SD Card and Files\",\"Database in Android\",\"Introduction to SQLite\",\"Create, Open and Close Database\",\"Database Insert, Update, Delete\"]},{\"title\":\"ADVANCE ANDROID\",\"subparts\":[\"Google Map, Location Service, and GPS\",\"Creating a Google Map\",\"Work with Location\",\"Location service with Location Manager\",\"Find Current Location\",\"Geocoding\",\"Graphics and Animation\",\"Animation\",\"Multimedia in Android\",\"Play Audio Files\",\"Play Video Files\",\"Work in Background\",\"Services\",\"Notification Services\",\"Firebase\",\"Social Media Integration\"]}]', '2026-04-13 12:46:40'),
(22, 'Graphics Designing', 'Graphic design is a craft where professionals create visual content to communicate messages. By applying visual hierarchy and page layout techniques, designers use typography and pictures to meet users’ specific needs and focus on the logic of displaying elements in interactive designs, to optimize the user experience.', '5-6 Months', '../uploads/courses/1776138247_fe7f88ce6871229f0bf8646aafdefb4d.jpg', '[{\"title\":\"PHOTOSHOP\",\"subparts\":[\"Introduction Of Photoshop\",\"Understanding Tools\",\"Tabs Explanation\",\"Layers Explanation\",\"Color Plate Explanation\",\"Create, Open And Import Image\",\"Customize Indexed Color Tables\",\"Shape Making\",\"Draw With Pen Tool\",\"Background Remove\",\"Background Effect\",\"Background Color\",\"R.G.B Effects\",\"Water Mark\",\"Smooth Skin\",\"Hair Highlighter\",\"Mirror Effects\",\"Create Flower\",\"Remove Object\",\"G.I.F Animation\",\"Set Text On Image\",\"Set Image On Text\",\"Eyes Effects\",\"Red Eyes Remove Image\",\"Autumn Color Effect\",\"Double Expose Face\",\"Sport Light Effect\",\"Underwater Effect\"]},{\"title\":\"Illustrator\",\"subparts\":[\"Tools\",\"Power clip with image\",\"Logos\",\"Text effects\",\"Card Design\",\"Visiting Card\",\"Banner Design\",\"Party Poster\",\"Labels\",\"wedding Card\",\"festival Card\",\"Face Designing\",\"Web Graphics\",\"Brochure Design\",\"Table menu\",\"Line Art\",\"Perspective Building\",\"Face Art\"]},{\"title\":\"Canva\",\"subparts\":[\"Introduction\",\"Design Interface\",\"Canva tool and features\",\"Creating Visual Content\",\"Canva Pro\"]},{\"title\":\"Flash\",\"subparts\":[\"Introduction tools\",\"practice\",\"Convert shape symbols\",\"motion tweens\",\"shape tween motion\",\"Double Shape Motion\",\"Create Shape Animation\",\"Project\",\"Stop frame animation\",\"Frame by frame animation\",\"Project\",\"Animation text\",\"Shape tween text effect\",\"Shape tween loading bar\",\"Text Shape tween explain\",\"Growing moon animation\",\"Project\"]},{\"title\":\"InDesign\",\"subparts\":[\"Understanding tools & work\",\"Visiting Card\",\"Bill Cover\",\"News paper\",\"Indexing\",\"PageMaker basic Layout\",\"Labels\",\"Templates\",\"Wedding Card\",\"Application from\",\"Cover page\",\"InDesign blog\",\"Story book\",\"Certficate\"]}]', '2026-04-14 03:44:07'),
(23, 'UI / UX', 'UI design and UX design are two of the most often confused and conflated terms in web and app design. And understandably so. They’re usually placed together in a single term, UI/UX design, and viewed from the surface they seem to be describing the same thing. It’s often hard to find solid descriptions of the two that don’t descend too far into jargon. But fear not!', '2-3 Months', '../uploads/courses/1776138731_images-1.jpeg', '[{\"title\":\"UI \\/ UX\",\"subparts\":[\"UI \\/ Ux Introduction\",\"Researchs and Interviews\"]},{\"title\":\"Figma\",\"subparts\":[\"Figma Introduction\",\"Figma installation\",\"Figma Tools & Interface\",\"Figma shape & Drawing\",\"Figma Images & Masking\",\"Create Splash Screen\",\"Create Dashboard & Details Screen\",\"Create Login & Signup Screen\",\"Create Project Regarding Screen\",\"Figma Styles & Effects\",\"Figma Components & Constraints\",\"Figma Prototyping & Exporting\",\"Wireframe for app\",\"Wireframe for Website\",\"Food App Design\",\"Travel app Design\",\"Desktop Application Design\",\"Website Design\",\"Portfolio Create with App\",\"Portfolio Create with Website\",\"Exercise\"]},{\"title\":\"Adobe XD\",\"subparts\":[\"Adobe XD Introduction\",\"Adobe XD Installation\",\"Adobe XD user Interface & Artboards\",\"Adobe XD Shapes & Text tool\",\"Adobe XD Assets & Library\",\"Adobe XD Components\",\"Adobe XD Repeat Grid\",\"Responsive Resize\",\"Adobe XD Export Assets and screens\",\"Adobe XD Plugins & Prototyping\",\"Portfolio Create with App\",\"Portfolio Create with Website\",\"Exercises\"]}]', '2026-04-14 03:52:11'),
(24, 'MERN STACK', 'MERN stack is a collection of technologies that enables faster application development. It is used by developers worldwide. The main purpose of using MERN stack is to develop apps using JavaScript only. This is because the four technologies that make up the technology stack are all JS-based. Thus, if one knows JavaScript (and JSON), the backend, frontend, and database can be operated easily. ', '5-6 Months', '../uploads/courses/1776139077_Mern.png', '[{\"title\":\"Frontened\",\"subparts\":[\"HTML\",\"Css\",\"Javascript\"]},{\"title\":\"Mern Stack\",\"subparts\":[\"What is MERN Stack\",\"Advantages Of Mern Stack\",\"Node Js\",\"Implementing Routes in Node JS\",\"Rendering HTML Files in Node Js\",\"Express JS\",\"Express Routing\",\"NPM Node Package Manager\",\"Mongo DB\",\"MongoDB Commands Like Create, Read, Update, Delete\",\"Connecting Node JS With Mongo DB\",\"How To Create a new React Application\",\"Components and Different types of Components\",\"Components Structure and Life Cycle\",\"How to handle events in React\",\"Applying styles to React JS Components\",\"React Hooks\",\"Forms and Form Submissions\",\"Routing in React\",\"Controlling one component from another Component with the help of Context-API\",\"Connecting React Applications to Back-End and build complete full-stack Applications\"]}]', '2026-04-14 03:57:57'),
(25, 'React Js', 'The React.js framework is an open-source JavaScript framework and library developed by Facebook. It’s used for building interactive user interfaces and web applications quickly and efficiently with significantly less code than you would with vanilla JavaScript.\r\n\r\nIn React, you develop your applications by creating reusable components that you can think of as independent Lego blocks. These components are individual pieces of a final interface, which, when assembled, form the application’s entire user interface.  ', '1-2 Months', '../uploads/courses/1776139734_1_vHHBwcUFUaHWXntSnqKdCA-768x432.png', '[{\"title\":\"Requirements\",\"subparts\":[\"JavaScript + HTML + CSS fundamentals are absolutely required\",\"You DON\\u2019T need to be a JavaScript expert to succeed in this course!\",\"ES6+ JavaScript knowledge is beneficial but not a must-have\",\"NO prior React or any other JS framework experience is required!\"]},{\"title\":\"Introduction To React\",\"subparts\":[\"Introduction to React\",\"React Advantage\",\"Setup ReactProject\"]},{\"title\":\". Node Package Manager\",\"subparts\":[\"What is NPM ?\",\"Package.json\",\"Install Module\"]},{\"title\":\"First React App\",\"subparts\":[\"Create React App\",\"Directory Structure\",\"Understanding Virtual DOM\",\"LifeCycle\",\"JSX Introduction\"]},{\"title\":\"Components\",\"subparts\":[\"What is Component\",\"Creating Components\",\"Functional Components\",\"ClassComponents\",\"Component Lifecycle\",\"Nesting Components\",\"Higher-order Components\",\"Pure\",\"Conditional rendering\"]},{\"title\":\"Props\",\"subparts\":[\"What is Props\",\"Create Props\",\"Default Props\",\"Prop Types\",\"Children\"]},{\"title\":\"React Style\",\"subparts\":[\"Css & Inline Style\",\"Template Integration\"]},{\"title\":\"Navigation\",\"subparts\":[\"React Router Library setup\",\"Router Configuration\",\"Passing data using parameters\",\"link and Menu bar\"]},{\"title\":\"Forms\",\"subparts\":[\"Handling Form Events\",\"Controlled Components\",\"Uncontrolled Components\",\"Form Controls\",\"Form validations\"]}]', '2026-04-14 04:08:54'),
(26, 'Web Designing', 'So, when a web designer is given an end goal like “create a webpage that has this header, this font, these colors, these pictures, and an animated unicorn walking across the screen when users click on this button,” the web designer’s job is to take that big idea and break it apart into tiny pieces, and then translate these pieces into instructions that the computer can understand — including putting all these instructions in the correct order or syntax', '3-4 Months', '../uploads/courses/1776145418_web-design-company.jpg', '[{\"title\":\"HTML \\\\ HTML:5\",\"subparts\":[\"HTML introduction\",\"HTML structure\",\"HTML elements\",\"HTML attributes\",\"HTML Comments\",\"HTML tags\",\"head body\",\"heading\",\"paragraph,blockquote,quotes\",\"bold, italic, underline\",\"big, small, strong ins,del,strike,sub,sup\",\"mark tag,marquee\",\"Lists\",\"Tables\",\"HTML Media (Audio , Video , Iframe)\",\"Image\",\"Link\",\"Form\"]},{\"title\":\"CSS\",\"subparts\":[\"Css Types\",\"Color & Background\",\"Box-Model\",\"Class \\/ Id\",\"Text Fonts\",\"Position\",\"Overflow\",\"Float Clear\",\"Hover After Before\",\"Navigation Bar\",\"Dropdown\",\"Image Gallery\",\"Transition \\/ Animations\",\"Gradients\",\"Flex Box\",\"Grid\",\"Media Queries\"]},{\"title\":\"Javascript\",\"subparts\":[\"Introduction\",\"How to apply \\/ Types\",\"Variables \\/ Datatypes\",\"Operator\",\"Conditional Statement\",\"Loops\",\"switch\",\"Functions\",\"Arrays\",\"Object\",\"Event\",\"DOM\",\"BOM\",\"Navigator , GoBack , Forward\",\"Error Handling\",\"Math\",\"Form Validations\"]},{\"title\":\"Bootstrap\",\"subparts\":[\"Grid View\",\"Offset\",\"Reordering\",\"Nesting\",\"Margin & Padding\",\"Flex\",\"Dipslay Utitiles\",\"color & background-color\",\"Pagination & Breadcrumbs\",\"Tables\",\"Image\",\"Buttons\",\"List\",\"Border and Shadow\",\"card\",\"Media Object\",\"Badges\",\"Spinners\",\"Progress Bar\",\"Jumbotron\",\"Dropdowns\",\"Tooltip\",\"Popover\",\"Alert\",\"Collapse & Accordion\",\"Carousel\",\"Toast\",\"Navbar\",\"Forms\",\"Modal\",\"ScrollSpy\"]},{\"title\":\"Jquery\",\"subparts\":[\"Jquery Tutorial\",\"Jquery Effects\",\"Jquery HTML\",\"Jquery Traversing\"]}]', '2026-04-14 05:43:38'),
(27, 'Advanced Excel', 'Advanced Excel Functions refers to the features and functions of Microsoft Excel, which helps the user to perform complex calculations, perform data analysis, and much more. In this article, you will learn some of the most commonly used advanced functions in Excel.', '1-1.5 Months', '../uploads/courses/1776145844_1649397379381advanced-excel-igmguru-960742918-xl.jpg', '[{\"title\":\"Excel\",\"subparts\":[\"Introduction\",\"Downloading & Installing\",\"Basic Functions\",\"All Conditional Base Formula\",\"References\",\"If \\/ Ifs Function\",\"Maxifs \\/ Minifs \\/ SUMIFS Functions\",\"Error Handling\",\"Conditional Formatting\",\"Lookup Functions\",\"VLookup Functions\",\"HLookup Functions\",\"XLookup Functions\",\"Index and Match Functions\",\"Data Validation\",\"Text Functions\",\"Table\",\"Pivot Table\",\"Slicers\",\"Pivot Charts\",\"All Charts\",\"Create a Simple static Dashboard\",\"Create a Dynamic Dashboard\",\"Date & Time Functions\",\"Forecasting\",\"Regression\",\"Image \\/ Hyperlink\",\"Filter\",\"Math Functions\",\"Trignometirc Functions\",\"Complex Functions\",\"Array Functions\",\"Binary to decimal , decimal to binary Functions\",\"How to access Data from outside Excel\",\"Connection with Mysql\"]}]', '2026-04-14 05:50:44'),
(28, 'International Courses', 'Duis aliquam ac pretium molestie, arcu justo mattis dui, sed mattis purus turpis nec leo. Donec cursus ornare maximus et.\r\n\r\nMauris vestibulum mauris quis lorem imperdiet porta. Cras vel magna vitae tortor iaculis rutrum. Phasellus maximus ante id gravida efficitur. Aenean in mauris id tellus ultrices fermentum curabitur nibh mauris.', '5-6 Months', '../uploads/courses/1776146162_hnb44_page-0001.jpg', '[{\"title\":\"Cisco\",\"subparts\":[]},{\"title\":\"Microsoft\",\"subparts\":[]},{\"title\":\"Comptia\",\"subparts\":[]},{\"title\":\"Amazon Cloud\",\"subparts\":[]}]', '2026-04-14 05:56:02');
INSERT INTO `courses` (`id`, `title`, `description`, `duration`, `image`, `chapters`, `created_at`) VALUES
(29, 'Flutter', 'Flutter is an open source framework developed and supported by Google. Frontend and full-stack developers use Flutter to build an application’s user interface (UI) for multiple platforms with a single codebase.\r\n\r\nWhen Flutter launched in 2018, it mainly supported mobile app development. Flutter now supports application development on six platforms: iOS, Android, the web, Windows, MacOS, and Linux.', '3-6 Months', '../uploads/courses/1776146966_download.png', '[{\"title\":\"Introduction to Flutter\",\"subparts\":[\"Overview of Flutter\",\"What is Flutter?\",\"Flutter architecture and components\",\"Advantages of using Flutter\",\"Setting Up the Development Environment\",\"Installing Flutter SDK\",\"Configuring IDE (e.g., Visual Studio Code)\",\"Flutter Basics\",\"Dart programming language basics\",\"Creating a simple Flutter app\",\"Understanding the widget tree\"]},{\"title\":\"Flutter Widgets\",\"subparts\":[\"Introduction to Widgets\",\"Stateless vs. Stateful widgets\",\"Understanding the widget lifecycle\",\"Common Widgets\",\"Text, Image, Container, Row, Column, etc.\",\"Styling widgets with themes\",\"Layouts\",\"Understanding different layout widgets\",\"Creating responsive UIs\"]},{\"title\":\"Navigation and Routing\",\"subparts\":[\"Navigation Basics\",\"Navigating between screens\",\"Passing data between screens\",\"Drawer and Tabs\",\"Implementing drawer navigation\",\"Tab navigation in Flutter\"]},{\"title\":\"State Management\",\"subparts\":[\"State Management Concepts\",\"Managing state in Flutter\",\"Global vs. local state\",\"Provider Package\",\"Using the Provider package for state management\",\"Implementing ChangeNotifier\"]},{\"title\":\"Networking and API Integration\",\"subparts\":[\"Making HTTP Requests\",\"Using the http package\",\"Handling asynchronous operations\",\"Parsing JSON\",\"Converting JSON data to Dart objects\",\"Error handling in network requests\"]},{\"title\":\"Firebase Integration\",\"subparts\":[\"Introduction to Firebase\",\"Setting up Firebase for Flutter\",\"Firebase Authentication\",\"Cloud Firestore\",\"Reading and writing data to Firestore\",\"Real-time updates with Firestore\"]},{\"title\":\"Advanced Topics\",\"subparts\":[\"Flutter Packages\",\"Exploring and using third-party packages\",\"Testing and Debugging\",\"Unit testing in Flutter\",\"Debugging techniques\"]},{\"title\":\"Stateful Animations\",\"subparts\":[]},{\"title\":\"Deployment\",\"subparts\":[]}]', '2026-04-14 06:09:26'),
(30, 'Data Analyst', 'A data analyst course typically provides an overview ot the tools and techniques needed to collect,clean, analyze, and visualize data to extract meaningful sights,focusing on key skills like SQL for database querying, statistical analysis using R or Python, data visualization with tools like Tableau, and Excel proficiency, ultimately preparing students to interpret data and communicate findings to inform business decisions.', '4-5 Months', '../uploads/courses/1776147532_data_analyst.jpg', '[{\"title\":\"Python\",\"subparts\":[\"Overview of Data Analyst\",\"Introduction to Python\",\"Basic of Python\"]},{\"title\":\"Python Library\",\"subparts\":[\"Numpy\",\"Pandas\",\"Matplotlib\",\"Seaborn\",\"Plotly\"]},{\"title\":\"SQL\",\"subparts\":[\"Introduction\",\"Database\",\"Tables\",\"Select Query\",\"Insert data\",\"Alter Table\",\"Update Data\",\"Delete \\/ Drop Data or Tables\",\"Constraints\",\"Aggregrate Functions\",\"Joins\",\"Sub Query\"]},{\"title\":\"Excel\",\"subparts\":[\"Introduction\",\"What is Spreadsheets\",\"All Basic Formula\",\"Error Handling\",\"Lookup Functions\",\"References\",\"Table\",\"Pivot tables\",\"Pivot Charts\",\"All Charts\",\"Create Dashboard\"]},{\"title\":\"PowerBi\",\"subparts\":[\"Introduction\",\"Downloads & Installing\",\"Import Data\",\"Creating a Graph\",\"Table\",\"Matrix\",\"Slicers\",\"Cards\",\"Create a PowerBi Service Account\",\"All Advanced Charts\",\"Filter & Drill Down\",\"Publish Reports\",\"Create a Dynamic Dashboard\"]},{\"title\":\"Project\",\"subparts\":[]}]', '2026-04-14 06:18:52'),
(31, 'Digital Marketing', 'Digital marketing, also known as online marketing, is the use of the internet and other digital channels to promote brands and connect with customers. It includes email, social media, websites, and mobile apps. \r\n\r\nIt mains goals is to  Build a community around a brand or organization, Attract customers to a business, Generate leads and conversions, and Improve conversion rates.', '3-3.5 Months', '../uploads/courses/1776148214_Digital1.png', '[{\"title\":\"Fundamentals of Marketing & Business Model\",\"subparts\":[\"What is marketing\",\"Marketing process\",\"Media selection\",\"Changing Paradigm of Market\",\"Product Life Cycle\",\"Understanding business models\",\"Leveraging Digital Platform\",\"Technology & marketing\",\"Marketing budget models\",\"Segmentation, Targeting, Positioning\",\"Gap model\",\"Types of Customers in B2C\",\"Buying decision process in B2C\",\"Buying decision process in B2B\",\"Brand & Brand identity\"]},{\"title\":\"Website, Server and HTML\",\"subparts\":[\"Building an effective website\",\"Steps to build a website\",\"Select a web development company\",\"Types of website\",\"Client-server architecture\",\"Types of webspace options\",\"SSL\",\"C-panel\",\"HTML tags-SEO focused\",\"Understanding CSS\"]},{\"title\":\"Search Engine Optimization (SEO)\",\"subparts\":[\"What is search engine\",\"History of Search Engine\",\"What is SEO\",\"Understanding WWW\",\"Search Engine Working(Google)\",\"Understanding keywords \\u2013 Lifecycle, Types, Classification, Sources\",\"Search Engine File Creation\",\"Google Search Console\",\"BERT and SMITH updates\",\"SEO techniques\",\"Reddit, Quora, Blog Marketing, Press Release, Social Bookmarking\",\"Understanding EAT\",\"Google Business profile\",\"Understanding International SEO\",\"Google Business Profile\",\"Google Analytics\",\"SEO of WordPress website\",\"Page load time Optimization\",\"Mobile optimization & Page Experience\"]},{\"title\":\"Search Engine Marketing (SEM)\",\"subparts\":[\"What is SEM\",\"Strategy & search Marketing\",\"What is Search Engine Marketing\",\"Keyword planner to forecast keywords\",\"Pillars of Google ads  success\",\"Ad Rank and Ad Rank Thresholds\",\"Understanding search ads, quality scor\",\"\\u2018Goals,\\u2019 \\u2018Campaigns\\u2019 and \\u2018Ad groups\\u2019 in Google ads\",\"Optimize & run AD Campaigns\",\"Run dynamic display ad Campaign\",\"Setting Google Merchant center\",\"Types of ads\",\"Report in ad Campaigans\",\"Report in Google Ads\",\"Negative keywords\",\"Creating remarketing list\"]},{\"title\":\"SOCIAL MEDIA MARKETING\",\"subparts\":[\"Facebook\",\"Instagram\",\"LinkedIn\",\"Twitter\",\"Pinterest\",\"Youtube\"]},{\"title\":\"ONLINE REPUTATION MANAGEMENT (ORM)\",\"subparts\":[\"What is reputation\",\"What is Corporate Reputation\",\"How is it build\",\"Need of ORM\",\"Live cases of ORM steps\",\"Monitoring & protecting Reputation\",\"Benefits of ORM\",\"ORM tools\"]}]', '2026-04-14 06:30:14'),
(32, 'Machine Learning & AI', 'ML & AI course offers a comprehensive journey into Machine Learning (ML) and Artificial Intelligence (AI), equipping learners with the knowledge, tools, and hands-on skills to design, build, and deploy intelligent systems.\r\n\r\nBeginning with the fundamentals of AI, ML, mathematics, and data preprocessing, learners progress through key concepts such as supervised and unsupervised learning, deep learning, neural networks, and reinforcement learning. The course also introduces specialized domains of AI, including Natural Language Processing (NLP), Computer Vision, Time Series Analysis, and Generative AI.', '6-8 Months', '../uploads/courses/1776149887_AI.jpg', '[{\"title\":\"Machine Learning\",\"subparts\":[\"What is Machine Learning ?\",\"Advantages & Disadvantages\",\"Why Machine Learning ?\",\"History of ML\",\"What is Data Mining ?\",\"Difference between AI & ML & DL\",\"Types Of Machine Learning\",\"Supervised Learning\",\"Unsupervised Learning\",\"Reinforcement Learning\"]},{\"title\":\"Python\",\"subparts\":[\"Basics of python\",\"What is IDE\",\"Download Anaconda Navigator & Installing\",\"Variables \\/ Opeartors\",\"Functions\",\"Control Flow Statements\",\"String Functions\",\"Lists\",\"Tuple\",\"Dictionary\",\"Sets\"]},{\"title\":\"Python Library\",\"subparts\":[\"Numpy\",\"Pandas\",\"Matplotlib\",\"Seaborn\",\"TensorFlow\",\"Keras\",\"Scikit-Learn\"]},{\"title\":\"Algorithm\",\"subparts\":[\"Data Preprocessing\",\"Data Cleaning\",\"Data Integration\",\"Data Reduction\",\"Data Transformation\",\"Data Discretization\",\"Feature Engineering\",\"Steps for Data Cleaning\",\"Categorial Variable Encoding\",\"Feature Scaling\",\"MinMax Scale\",\"Train Test Split\",\"StandardScaler\",\"Linear Regression\",\"Multiple Linear Regression\",\"Ridge Regression\",\"Lasso Regression\",\"Mean Squared Error\",\"Root Mean Squared Error\",\"R-squared\",\"Polynomial Regression\",\"SVM \\/ Non Linear SVM \\/SVC\",\"Decision Tree Classifier\",\"Random Forest\",\"Function Transformer\",\"Power Transformer\",\"Binning & Binarization\",\"Handling Date & Time\",\"ZScore\",\"Gradient Descent\",\"Batch Gradient\",\"Stochastic Gradient Descent\",\"Elastic Net Regression\",\"Save Model\",\"Pickle\",\"Joblib\",\"K Nearest Neighbour\",\"Euclidean Distancs\",\"Manhattan Distance\",\"Naive Byes\",\"Gaussian Method\",\"MultinomialNB\",\"BernoulliNB\",\"K-Means Clustering\",\"Elbow method\",\"Hierachical Clustering\",\"Dendrogram\",\"DBSCAN Clustering\",\"Silhouette Score\",\"Knee Locator\",\"PCA\",\"Anomaly Detection\",\"Isolation Tree\",\"Isolation Forest\",\"Dimension Reduction\",\"Factor Analysis\",\"Scree Plot\",\"Linear Discriminant\",\"Association Rule Mining\",\"A-priori Algorithm\",\"Market Basket Analysis\",\"AIS Algorithm\",\"SETM Algorithm\",\"Fp Growth\",\"Reinforcement Learning\",\"Markov Decision Process\",\"Cartpole In OpenAI Gym\",\"Recommedation System\",\"Collaborative Filtering\",\"Time Series Analysis & Forecasting\",\"Seasonality\"]},{\"title\":\"Deep Learning\",\"subparts\":[\"Introduction\",\"Neuron\",\"Neural Networks & Types\",\"Single layer Perceptron\",\"Multilayer perceptron(ANN)\",\"Forward \\/ backward propogation\",\"Activation Functions\",\"Sigmoid \\/ Tanh \\/Softmax \\/ RELU \\/ Loss functions\",\"Normalization\",\"Regularization\",\"Dropout Layer\",\"CNN \\/ ANN\",\"NLP\",\"POS\"]},{\"title\":\"AI\",\"subparts\":[\"Introduction\",\"Types of AI\",\"AI Models\",\"Narrow \\/ General \\/ Super \\/ Agents AI\",\"Problem Solving\",\"N-Queens Solving\",\"Graph Coloring\",\"Search Algorithm\",\"Depth First Search \\/ Breadth First Search\",\"A* \\/ OpenCV \\/generative AI\",\"GAN \\/ CGAN \\/ DCGAN \\/ CNN \\/ LAPGAN\",\"SRGAN \\/ CycleGAN \\/ StyleGAN \\/ GPT \\/ BERT Model\",\"Multilingual language Models\",\"Next Sentence Prediction\",\"Hate Speech Detection\",\"Generative AI Applications\"]},{\"title\":\"Project\",\"subparts\":[]}]', '2026-04-14 06:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `course_chapters`
--

CREATE TABLE `course_chapters` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `chapter_title` varchar(200) NOT NULL,
  `chapter_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `franchise_enquiries`
--

CREATE TABLE `franchise_enquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `franchise_enquiries`
--

INSERT INTO `franchise_enquiries` (`id`, `name`, `email`, `phone`, `city`, `message`, `submitted_at`) VALUES
(1, 'testing', 'testing@gmail.com', '8745963210', 'Ahmedabad', 'Testing', '2026-04-08 11:27:44');

-- --------------------------------------------------------

--
-- Table structure for table `placement_images`
--

CREATE TABLE `placement_images` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `placement_images`
--

INSERT INTO `placement_images` (`id`, `image`, `title`, `created_at`) VALUES
(2, '../uploads/placement/1775733484_placement1.jpeg', '', '2026-04-09 11:18:04'),
(3, '../uploads/placement/1775733492_placement2.jpeg', '', '2026-04-09 11:18:12'),
(4, '../uploads/placement/1775733499_placement3.jpeg', '', '2026-04-09 11:18:19'),
(5, '../uploads/placement/1775733506_placement4.jpeg', '', '2026-04-09 11:18:26'),
(6, '../uploads/placement/1775733513_placement5.jpeg', '', '2026-04-09 11:18:33'),
(7, '../uploads/placement/1775733520_placements6.jpeg', '', '2026-04-09 11:18:40'),
(8, '../uploads/placement/1775733526_placement7.jpeg', '', '2026-04-09 11:18:46'),
(9, '../uploads/placement/1775733531_placement8.jpeg', '', '2026-04-09 11:18:51'),
(10, '../uploads/placement/1775733538_placement9.jpeg', '', '2026-04-09 11:18:58'),
(11, '../uploads/placement/1775733544_placement10.jpeg', '', '2026-04-09 11:19:04'),
(12, '../uploads/placement/1775982218_1-4.png', '', '2026-04-12 08:23:38'),
(13, '../uploads/placement/1775982229_2-4.png', '', '2026-04-12 08:23:49'),
(14, '../uploads/placement/1775982242_3-2.png', '', '2026-04-12 08:24:02'),
(15, '../uploads/placement/1775982253_4-2.png', '', '2026-04-12 08:24:13'),
(16, '../uploads/placement/1775982264_5-1.png', '', '2026-04-12 08:24:24'),
(17, '../uploads/placement/1775982273_6-1.png', '', '2026-04-12 08:24:33'),
(18, '../uploads/placement/1775982282_7.png', '', '2026-04-12 08:24:42'),
(19, '../uploads/placement/1775982292_8-1.png', '', '2026-04-12 08:24:52'),
(20, '../uploads/placement/1775982305_9.png', '', '2026-04-12 08:25:05'),
(21, '../uploads/placement/1775982318_10.png', '', '2026-04-12 08:25:18'),
(22, '../uploads/placement/1775982330_11.png', '', '2026-04-12 08:25:30'),
(23, '../uploads/placement/1775982346_12.png', '', '2026-04-12 08:25:46'),
(24, '../uploads/placement/1775982360_13.png', '', '2026-04-12 08:26:00'),
(25, '../uploads/placement/1775982373_14.png', '', '2026-04-12 08:26:13'),
(26, '../uploads/placement/1775982397_15.png', '', '2026-04-12 08:26:37'),
(27, '../uploads/placement/1775982417_16.png', '', '2026-04-12 08:26:57'),
(28, '../uploads/placement/1775982436_17.png', '', '2026-04-12 08:27:16'),
(29, '../uploads/placement/1775982446_18.png', '', '2026-04-12 08:27:26'),
(30, '../uploads/placement/1775982463_19.png', '', '2026-04-12 08:27:43'),
(31, '../uploads/placement/1775982473_20.png', '', '2026-04-12 08:27:53'),
(32, '../uploads/placement/1775982488_21.png', '', '2026-04-12 08:28:08'),
(33, '../uploads/placement/1775982501_22.png', '', '2026-04-12 08:28:21'),
(34, '../uploads/placement/1775982518_23-1.png', '', '2026-04-12 08:28:38'),
(35, '../uploads/placement/1775982562_24-1.png', '', '2026-04-12 08:29:22'),
(36, '../uploads/placement/1775982577_25-1.png', '', '2026-04-12 08:29:37'),
(37, '../uploads/placement/1775982590_26-1.png', '', '2026-04-12 08:29:50'),
(38, '../uploads/placement/1775982599_27-1.png', '', '2026-04-12 08:29:59'),
(39, '../uploads/placement/1775982612_28-1.png', '', '2026-04-12 08:30:12'),
(40, '../uploads/placement/1775982639_29-1.png', '', '2026-04-12 08:30:39'),
(41, '../uploads/placement/1775982652_30-1.png', '', '2026-04-12 08:30:52'),
(42, '../uploads/placement/1775982667_31.png', '', '2026-04-12 08:31:07'),
(43, '../uploads/placement/1775982676_32.png', '', '2026-04-12 08:31:16'),
(44, '../uploads/placement/1775982775_WhatsApp-Image-2022-11-19-at-2.58.37-PM-5.jpeg', '', '2026-04-12 08:32:55'),
(45, '../uploads/placement/1775982809_WhatsApp-Image-2022-11-19-at-2.58.37-PM-61.jpeg', '', '2026-04-12 08:33:29'),
(46, '../uploads/placement/1775982828_WhatsApp-Image-2022-11-19-at-2.58.37-PM-71.jpeg', '', '2026-04-12 08:33:48'),
(47, '../uploads/placement/1775982864_WhatsApp-Image-2022-11-19-at-2.58.37-PM-81.jpeg', '', '2026-04-12 08:34:24'),
(48, '../uploads/placement/1775982888_WhatsApp-Image-2022-11-21-at-5.16.59-PM.jpeg', '', '2026-04-12 08:34:48'),
(49, '../uploads/placement/1775982900_WhatsApp-Image-2022-11-21-at-5.16.59-PM-1.jpeg', '', '2026-04-12 08:35:00'),
(50, '../uploads/placement/1775982917_WhatsApp-Image-2022-11-21-at-5.16.59-PM-150x150.jpeg', '', '2026-04-12 08:35:17'),
(51, '../uploads/placement/1775982931_WhatsApp-Image-2022-11-21-at-5.17.00-PM.jpeg', '', '2026-04-12 08:35:31'),
(52, '../uploads/placement/1775982949_WhatsApp-Image-2022-11-21-at-5.17.00-PM-1.jpeg', '', '2026-04-12 08:35:49'),
(53, '../uploads/placement/1775982974_WhatsApp-Image-2022-11-21-at-5.17.01-PM-2.jpeg', '', '2026-04-12 08:36:14'),
(54, '../uploads/placement/1775982986_WhatsApp-Image-2022-11-21-at-5.17.03-PM-2.jpeg', '', '2026-04-12 08:36:26'),
(55, '../uploads/placement/1775983086_ca772afb-f5ba-4a62-a965-dbd94542cb6b.jpeg', '', '2026-04-12 08:38:06'),
(56, '../uploads/placement/1775983096_cb1ce5bf-6b75-419f-b97d-1df0b91159ee.jpeg', '', '2026-04-12 08:38:16'),
(57, '../uploads/placement/1775983119_placement2_removed_page-0001.jpg', '', '2026-04-12 08:38:39'),
(58, '../uploads/placement/1775983133_placement2_removed-1_page-0001.jpg', '', '2026-04-12 08:38:53'),
(59, '../uploads/placement/1775983145_placement2_removed-2_page-0001.jpg', '', '2026-04-12 08:39:05'),
(60, '../uploads/placement/1775983169_WhatsApp-Image-2024-01-08-at-13.52.58_7f31ed70.jpg', '', '2026-04-12 08:39:29'),
(61, '../uploads/placement/1775983182_WhatsApp-Image-2024-01-29-at-11.23.09_dcca6b30.jpg', '', '2026-04-12 08:39:42'),
(62, '../uploads/placement/1775983196_WhatsApp-Image-2024-01-29-at-11.23.10_69d38504.jpg', '', '2026-04-12 08:39:56'),
(63, '../uploads/placement/1775983208_WhatsApp-Image-2024-01-29-at-11.23.30_50d1e50a.jpg', '', '2026-04-12 08:40:08'),
(64, '../uploads/placement/1775983228_1.png', '', '2026-04-12 08:40:28'),
(65, '../uploads/placement/1775983240_2.png', '', '2026-04-12 08:40:40'),
(66, '../uploads/placement/1775983249_3.png', '', '2026-04-12 08:40:49'),
(67, '../uploads/placement/1775983262_5.png', '', '2026-04-12 08:41:02'),
(68, '../uploads/placement/1775983272_6.png', '', '2026-04-12 08:41:12'),
(69, '../uploads/placement/1775983282_7.png', '', '2026-04-12 08:41:22'),
(70, '../uploads/placement/1775983309_11.png', '', '2026-04-12 08:41:49'),
(71, '../uploads/placement/1775983321_13.png', '', '2026-04-12 08:42:01'),
(72, '../uploads/placement/1775983334_1447dca4-ef7f-4596-b2c8-abf8456aa8d3.jpeg', '', '2026-04-12 08:42:14'),
(73, '../uploads/placement/1775983371_HB-PLACEMENT-POSTER-2.png', '', '2026-04-12 08:42:51'),
(74, '../uploads/placement/1775983381_HB-PLACEMENT-POSTER-3.png', '', '2026-04-12 08:43:01'),
(75, '../uploads/placement/1775983399_WhatsApp-Image-2024-01-29-at-11.09.01-AM.jpeg', '', '2026-04-12 08:43:19'),
(76, '../uploads/placement/1775983411_WhatsApp-Image-2024-01-29-at-11.09.01-AM-1.jpeg', '', '2026-04-12 08:43:31'),
(77, '../uploads/placement/1775983438_WhatsApp-Image-2024-02-01-at-5.11.26-PM.jpeg', '', '2026-04-12 08:43:58'),
(78, '../uploads/placement/1775983460_WhatsApp-Image-2024-02-02-at-11.33.43-AM.jpeg', '', '2026-04-12 08:44:20'),
(79, '../uploads/placement/1775983474_WhatsApp-Image-2024-02-02-at-12.11.19-PM.jpeg', '', '2026-04-12 08:44:34'),
(80, '../uploads/placement/1775983510_ankit.jpeg', '', '2026-04-12 08:45:10'),
(81, '../uploads/placement/1775983519_ankit.jpg', '', '2026-04-12 08:45:19'),
(82, '../uploads/placement/1775983531_Ashwini.jpeg', '', '2026-04-12 08:45:31'),
(83, '../uploads/placement/1775983541_deep.jpeg', '', '2026-04-12 08:45:41'),
(84, '../uploads/placement/1775983557_dhruvik.jpeg', '', '2026-04-12 08:45:57'),
(85, '../uploads/placement/1775983566_divyesh.jpeg', '', '2026-04-12 08:46:06'),
(86, '../uploads/placement/1775983582_himanshi.jpeg', '', '2026-04-12 08:46:22'),
(87, '../uploads/placement/1775983592_jay.jpg', '', '2026-04-12 08:46:32'),
(88, '../uploads/placement/1775983604_jay1.jpeg', '', '2026-04-12 08:46:44'),
(89, '../uploads/placement/1775983613_Kareena.jpeg', '', '2026-04-12 08:46:53'),
(90, '../uploads/placement/1775983630_mansiba.jpeg', '', '2026-04-12 08:47:10'),
(91, '../uploads/placement/1775983642_manthan.jpeg', '', '2026-04-12 08:47:22'),
(92, '../uploads/placement/1775983652_nidhi.jpeg', '', '2026-04-12 08:47:32'),
(93, '../uploads/placement/1775983666_pradip.jpeg', '', '2026-04-12 08:47:46'),
(94, '../uploads/placement/1775983680_Priyanka.jpeg', '', '2026-04-12 08:48:00'),
(95, '../uploads/placement/1775983697_shailja.jpeg', '', '2026-04-12 08:48:17'),
(96, '../uploads/placement/1775983716_suraj.jpeg', '', '2026-04-12 08:48:36'),
(97, '../uploads/placement/1775983728_tejal.jpeg', '', '2026-04-12 08:48:48'),
(98, '../uploads/placement/1775983741_tilak.jpeg', '', '2026-04-12 08:49:01'),
(99, '../uploads/placement/1775983750_ved.jpeg', '', '2026-04-12 08:49:10'),
(100, '../uploads/placement/1775983804_Ayush.jpeg', '', '2026-04-12 08:50:04'),
(101, '../uploads/placement/1775983813_harshil.jpeg', '', '2026-04-12 08:50:13'),
(102, '../uploads/placement/1775983825_mahipat.jpeg', '', '2026-04-12 08:50:25'),
(103, '../uploads/placement/1775983835_Nimesh.jpeg', '', '2026-04-12 08:50:35'),
(104, '../uploads/placement/1775983843_patel_deep.jpeg', '', '2026-04-12 08:50:43'),
(105, '../uploads/placement/1775983852_varma.jpeg', '', '2026-04-12 08:50:52'),
(106, '../uploads/placement/1775983862_ved_himansh.jpeg', '', '2026-04-12 08:51:02'),
(107, '../uploads/placement/1775983872_virendra.jpeg', '', '2026-04-12 08:51:12'),
(108, '../uploads/placement/1775983894_bhargav_nayak.jpeg', '', '2026-04-12 08:51:34'),
(109, '../uploads/placement/1775983901_Divya_bajaniya.jpeg', '', '2026-04-12 08:51:41'),
(110, '../uploads/placement/1775983911_vaghela_divyara.jpeg', '', '2026-04-12 08:51:51'),
(111, '../uploads/placement/1775983922_Adil_malik.jpeg', '', '2026-04-12 08:52:02'),
(112, '../uploads/placement/1775983932_Damor_tanishKumar.jpeg', '', '2026-04-12 08:52:12'),
(113, '../uploads/placement/1775983942_patgir_pruthviraj.jpeg', '', '2026-04-12 08:52:22'),
(114, '../uploads/placement/1775983952_priyank_agarval.jpeg', '', '2026-04-12 08:52:32'),
(115, '../uploads/placement/1775983961_vivek_gupta.jpeg', '', '2026-04-12 08:52:41'),
(116, '../uploads/placement/1775983988_Anay.jpeg', '', '2026-04-12 08:53:08'),
(117, '../uploads/placement/1775983994_Ayush_patel.jpeg', '', '2026-04-12 08:53:14'),
(118, '../uploads/placement/1775984003_desai_dhruv.jpeg', '', '2026-04-12 08:53:23'),
(119, '../uploads/placement/1775984013_dhruv.jpeg', '', '2026-04-12 08:53:33'),
(120, '../uploads/placement/1775984027_harshil_panchal.jpeg', '', '2026-04-12 08:53:47'),
(121, '../uploads/placement/1775984036_karan.jpeg', '', '2026-04-12 08:53:56'),
(122, '../uploads/placement/1775984045_meet.jpeg', '', '2026-04-12 08:54:05'),
(123, '../uploads/placement/1775984055_parmar_mitraj.jpeg', '', '2026-04-12 08:54:15'),
(124, '../uploads/placement/1775984066_Patel_ankit.jpeg', '', '2026-04-12 08:54:26'),
(125, '../uploads/placement/1775984078_Rathod_Hardik.jpeg', '', '2026-04-12 08:54:38'),
(126, '../uploads/placement/1775984088_Sujal.jpeg', '', '2026-04-12 08:54:48'),
(127, '../uploads/placement/1775984096_Upendra_singh.jpeg', '', '2026-04-12 08:54:56'),
(128, '../uploads/placement/1775984107_Utsav.jpeg', '', '2026-04-12 08:55:07'),
(129, '../uploads/placement/1775984118_ved_himanshu.jpeg', '', '2026-04-12 08:55:18'),
(130, '../uploads/placement/1775984130_dhrumil_khaecha.jpeg', '', '2026-04-12 08:55:30'),
(131, '../uploads/placement/1775984139_krish_sutariya.jpeg', '', '2026-04-12 08:55:39'),
(132, '../uploads/placement/1775984150_Nitish_kumar.jpeg', '', '2026-04-12 08:55:50'),
(133, '../uploads/placement/1775984163_Priyanka_balpande.jpeg', '', '2026-04-12 08:56:03'),
(134, '../uploads/placement/1775984172_roy_ravi.jpeg', '', '2026-04-12 08:56:12'),
(135, '../uploads/placement/1775984187_Sakariya_Dhaval.jpeg', '', '2026-04-12 08:56:27'),
(136, '../uploads/placement/1775984199_vijay_ramand.jpeg', '', '2026-04-12 08:56:39'),
(137, '../uploads/placement/1775984220_Aakash_harendra.jpeg', '', '2026-04-12 08:57:00'),
(138, '../uploads/placement/1775984227_Divyaraj.jpg', '', '2026-04-12 08:57:07'),
(139, '../uploads/placement/1775984234_Drashti_soni.jpeg', '', '2026-04-12 08:57:14'),
(140, '../uploads/placement/1775984241_Mansi_jain.jpeg', '', '2026-04-12 08:57:21'),
(141, '../uploads/placement/1775984250_Megha_bhatt.jpeg', '', '2026-04-12 08:57:30'),
(142, '../uploads/placement/1775984257_mitraj_parmar.jpeg', '', '2026-04-12 08:57:37'),
(143, '../uploads/placement/1775984267_parmar_harshil.jpeg', '', '2026-04-12 08:57:47'),
(144, '../uploads/placement/1775984283_patel_pritiesh.jpeg', '', '2026-04-12 08:58:03'),
(145, '../uploads/placement/1775984298_prajapati_jaimin.jpeg', '', '2026-04-12 08:58:18'),
(146, '../uploads/placement/1775984310_Sajjad_hussain.jpeg', '', '2026-04-12 08:58:30'),
(147, '../uploads/placement/1775984321_shah_devam.jpeg', '', '2026-04-12 08:58:41'),
(148, '../uploads/placement/1775984329_zeel_chauhan.jpeg', '', '2026-04-12 08:58:49'),
(149, '../uploads/placement/1775984338_ankit_prajapati.jpeg', '', '2026-04-12 08:58:58'),
(150, '../uploads/placement/1775984345_barot_brijesh.jpeg', '', '2026-04-12 08:59:05'),
(151, '../uploads/placement/1775984353_deepkumar.jpeg', '', '2026-04-12 08:59:13'),
(152, '../uploads/placement/1775984363_meet_sajnani.jpeg', '', '2026-04-12 08:59:23'),
(153, '../uploads/placement/1775984375_mehta_kedar.jpeg', '', '2026-04-12 08:59:35'),
(154, '../uploads/placement/1775984388_Nitish.jpeg', '', '2026-04-12 08:59:48'),
(155, '../uploads/placement/1775984396_Royal_kumar.jpeg', '', '2026-04-12 08:59:56'),
(156, '../uploads/placement/1775984407_shah_devam.jpeg', '', '2026-04-12 09:00:07'),
(157, '../uploads/placement/1775984418_sojitra_ayush.jpeg', '', '2026-04-12 09:00:18'),
(158, '../uploads/placement/1775984430_Twinkle_Gajera.jpeg', '', '2026-04-12 09:00:30'),
(159, '../uploads/placement/1775984458_Aditya.jpeg', '', '2026-04-12 09:00:58'),
(160, '../uploads/placement/1775984470_ankit_solanki.jpeg', '', '2026-04-12 09:01:10'),
(161, '../uploads/placement/1775984479_chauhan_darshan.jpeg', '', '2026-04-12 09:01:19'),
(162, '../uploads/placement/1775984489_christian_angel.jpeg', '', '2026-04-12 09:01:29'),
(163, '../uploads/placement/1775984499_dipesh_teli.jpeg', '', '2026-04-12 09:01:39'),
(164, '../uploads/placement/1775984511_divya_chavda.jpeg', '', '2026-04-12 09:01:51'),
(165, '../uploads/placement/1775984523_harsh.jpeg', '', '2026-04-12 09:02:03'),
(166, '../uploads/placement/1775984533_Juned_vohra.jpeg', '', '2026-04-12 09:02:13'),
(167, '../uploads/placement/1775984545_khat_jagdish.jpeg', '', '2026-04-12 09:02:25'),
(168, '../uploads/placement/1775984553_priyank_modi.jpeg', '', '2026-04-12 09:02:33'),
(169, '../uploads/placement/1775984562_Rajesh_chauhan.jpeg', '', '2026-04-12 09:02:42'),
(170, '../uploads/placement/1775984572_Rathod_kiran.jpeg', '', '2026-04-12 09:02:52'),
(171, '../uploads/placement/1775984581_sureshbhai.jpeg', '', '2026-04-12 09:03:01'),
(173, '../uploads/placement/1775984615_Ujjval_kumar.jpeg', '', '2026-04-12 09:03:35'),
(174, '../uploads/placement/1775984630_Ved_pandya.jpeg', '', '2026-04-12 09:03:50'),
(175, '../uploads/placement/1775984642_vishal_divakar.jpeg', '', '2026-04-12 09:04:02'),
(176, '../uploads/placement/1775984665_bhatiya.jpeg', '', '2026-04-12 09:04:25'),
(177, '../uploads/placement/1775984674_devang.jpeg', '', '2026-04-12 09:04:34'),
(178, '../uploads/placement/1775984684_dhruv.jpeg', '', '2026-04-12 09:04:44'),
(179, '../uploads/placement/1775984695_dhruvi.jpeg', '', '2026-04-12 09:04:55'),
(180, '../uploads/placement/1775984707_dip.jpeg', '', '2026-04-12 09:05:07'),
(181, '../uploads/placement/1775984715_gopal.jpeg', '', '2026-04-12 09:05:15'),
(182, '../uploads/placement/1775984733_nayi.jpeg', '', '2026-04-12 09:05:33'),
(183, '../uploads/placement/1775984745_pushkar.jpeg', '', '2026-04-12 09:05:45'),
(184, '../uploads/placement/1775984756_saiyed.jpeg', '', '2026-04-12 09:05:56'),
(185, '../uploads/placement/1775984768_shraddha.jpeg', '', '2026-04-12 09:06:08'),
(186, '../uploads/placement/1775984778_shubham.jpeg', '', '2026-04-12 09:06:18'),
(187, '../uploads/placement/1775984788_smit.jpeg', '', '2026-04-12 09:06:28'),
(188, '../uploads/placement/1775984797_yog.jpeg', '', '2026-04-12 09:06:37'),
(189, '../uploads/placement/1776233415_new.jpeg', '', '2026-04-15 06:10:15'),
(190, '../uploads/placement/1776233424_new1.jpeg', '', '2026-04-15 06:10:24');

-- --------------------------------------------------------

--
-- Table structure for table `recruiter_images`
--

CREATE TABLE `recruiter_images` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `company_name` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recruiter_images`
--

INSERT INTO `recruiter_images` (`id`, `image`, `company_name`, `created_at`) VALUES
(2, '../uploads/recruiters/1775974743_1.png', 'Techmona', '2026-04-12 06:19:03'),
(3, '../uploads/recruiters/1775974760_2.png', 'sirius', '2026-04-12 06:19:20'),
(4, '../uploads/recruiters/1775974779_3.png', 'krilton tech', '2026-04-12 06:19:39'),
(5, '../uploads/recruiters/1775975139_4.png', 'Outwork', '2026-04-12 06:25:39'),
(6, '../uploads/recruiters/1775975154_5.png', 'HighSky', '2026-04-12 06:25:54'),
(7, '../uploads/recruiters/1775975175_8.png', 'aforeserve', '2026-04-12 06:26:15'),
(8, '../uploads/recruiters/1775975204_apping_technology_logo-1.png', 'technovo', '2026-04-12 06:26:44'),
(9, '../uploads/recruiters/1775975241_codersh-horizontal-logo-black-transformed.png', 'codersh', '2026-04-12 06:27:21'),
(10, '../uploads/recruiters/1775975259_collabera-removebg-preview-r2jijdxyc2i0jcyp0slvl7objihuvkommicpi042yo.png', 'collabera', '2026-04-12 06:27:39'),
(11, '../uploads/recruiters/1775975280_etech-removebg-preview-r2jij4jkfq58dqxzp3ch6cf7nqjtfhfzn8nj06h9fk.png', 'Etech', '2026-04-12 06:28:00'),
(12, '../uploads/recruiters/1775975300_innov.png', 'innov', '2026-04-12 06:28:20'),
(13, '../uploads/recruiters/1775975324_png-image.png', 'Amnex', '2026-04-12 06:28:44'),
(14, '../uploads/recruiters/1775975361_polotno-1.png', 'SMC', '2026-04-12 06:29:21'),
(15, '../uploads/recruiters/1775975389_Rubik-r2jijszddf2mpy82as1j4go72dcxv0xw592da2tj40.png', 'Rubhik Infotech', '2026-04-12 06:29:49'),
(16, '../uploads/recruiters/1775975407_uttamlogos-r2jijszddf2psftpg6ueej1p4g4kjwqkj9w1l0sruo.png', 'Uttam', '2026-04-12 06:30:07'),
(17, '../uploads/recruiters/1775975432_SOLTRACK-NEW-LOGO-FILE-r2jijtx7k94041scap90z0t5ptzxrluavejj2ardog.png', 'Soltrack', '2026-04-12 06:30:32'),
(18, '../uploads/recruiters/1775975452_WhatsApp-Image-2022-11-15-at-12.50.21-PM.jpeg', 'Sulekha', '2026-04-12 06:30:52'),
(19, '../uploads/recruiters/1775975467_WhatsApp-Image-2023-12-25-at-4.12.17-PM-r2jijtx7k947h813236b8s3ynm8nfbr4lux5e5wrgg.jpeg', 'Waterino', '2026-04-12 06:31:07'),
(20, '../uploads/recruiters/1775985093_aaa.png', 'Decimal Point', '2026-04-12 09:11:33'),
(21, '../uploads/recruiters/1775985113_Artboard-1_1.png', 'Microland', '2026-04-12 09:11:53'),
(22, '../uploads/recruiters/1775985132_Artboard-1_4.png', 'Artboard', '2026-04-12 09:12:12'),
(23, '../uploads/recruiters/1775985153_as.png', 'Progst', '2026-04-12 09:12:33'),
(24, '../uploads/recruiters/1775985192_compinfo-logo.jpg', 'Computer Infotech', '2026-04-12 09:13:12'),
(25, '../uploads/recruiters/1775985211_dfcswfd.png', 'CH', '2026-04-12 09:13:31'),
(26, '../uploads/recruiters/1775985237_Active-Security-And-Labour.png', 'Active Security', '2026-04-12 09:13:57'),
(27, '../uploads/recruiters/1775985259_Arham-Wealth.png', 'Arham Wealth', '2026-04-12 09:14:19'),
(28, '../uploads/recruiters/1775985278_Beekay-IT.png', 'Beekay IT', '2026-04-12 09:14:38'),
(29, '../uploads/recruiters/1775985343_Bhau-Consultancy.png', 'Bhau', '2026-04-12 09:15:43'),
(30, '../uploads/recruiters/1775985366_Choice-Solution-Limited.png', 'Choice Solution Limited', '2026-04-12 09:16:06'),
(31, '../uploads/recruiters/1775985383_Climber-Software-Inc.png', 'Climber Software', '2026-04-12 09:16:23'),
(32, '../uploads/recruiters/1775985397_Conifra-Machinery.png', 'Conifra', '2026-04-12 09:16:37'),
(33, '../uploads/recruiters/1775985412_CTPL.png', 'CTPL', '2026-04-12 09:16:52'),
(34, '../uploads/recruiters/1775985454_Deep-Masterbatches.png', 'Deep Masterbatches', '2026-04-12 09:17:34'),
(35, '../uploads/recruiters/1775985466_DS-.png', 'DS', '2026-04-12 09:17:46'),
(36, '../uploads/recruiters/1775985482_EVISION.png', 'Evision', '2026-04-12 09:18:02'),
(37, '../uploads/recruiters/1775985497_IST-4.png', 'IST', '2026-04-12 09:18:17'),
(38, '../uploads/recruiters/1775985510_Ktein-Costmetics.png', 'Ktein', '2026-04-12 09:18:30'),
(39, '../uploads/recruiters/1775985525_Mantra.png', 'Mantra', '2026-04-12 09:18:45'),
(40, '../uploads/recruiters/1775985548_Micro-boilers-Pvt.-Ltd.png', 'Micro Biolers', '2026-04-12 09:19:08'),
(41, '../uploads/recruiters/1775985568_Midocean.png', 'Midocean', '2026-04-12 09:19:28'),
(42, '../uploads/recruiters/1775985586_Mega-Max.png', 'Mega', '2026-04-12 09:19:46'),
(43, '../uploads/recruiters/1775985609_Ncon-Infra.png', 'Ncon', '2026-04-12 09:20:09'),
(44, '../uploads/recruiters/1775985623_Prompt-Dairy.png', 'Prompt', '2026-04-12 09:20:23'),
(45, '../uploads/recruiters/1775985651_RAYVAT.png', 'Rayvat', '2026-04-12 09:20:51'),
(46, '../uploads/recruiters/1775985665_SGP.png', 'SGP', '2026-04-12 09:21:05'),
(47, '../uploads/recruiters/1775985679_Shuban-Solutions.png', 'Shubhan', '2026-04-12 09:21:19'),
(48, '../uploads/recruiters/1775985693_SISL.png', 'SISL', '2026-04-12 09:21:33'),
(49, '../uploads/recruiters/1775985706_Sky-Star.png', 'Sky Star', '2026-04-12 09:21:46'),
(50, '../uploads/recruiters/1775985727_Strawberry-Studio.jpg', 'Strawberry Studio', '2026-04-12 09:22:07'),
(51, '../uploads/recruiters/1775985738_Sucess-Consultancy.png', 'SC', '2026-04-12 09:22:18'),
(52, '../uploads/recruiters/1775985763_Tech-Holding.png', 'Tech Holding', '2026-04-12 09:22:43'),
(53, '../uploads/recruiters/1775985784_Techmonarch.png', 'Techmonarch', '2026-04-12 09:23:04'),
(54, '../uploads/recruiters/1775985807_TRC.png', 'Torret Pharmcy', '2026-04-12 09:23:27'),
(55, '../uploads/recruiters/1775985826_Umiya-Auto-care.png', 'Umiya Auto Care', '2026-04-12 09:23:46'),
(56, '../uploads/recruiters/1775985850_UP-Raqx.png', 'Up-Raqx', '2026-04-12 09:24:10'),
(57, '../uploads/recruiters/1775985865_VPT.png', 'VPT', '2026-04-12 09:24:25'),
(58, '../uploads/recruiters/1775985882_World-Link-System-LLP.png', 'WorldLink System', '2026-04-12 09:24:42'),
(59, '../uploads/recruiters/1775985901_Yashvi-Print-Pack.png', 'Yashvii Print Packages', '2026-04-12 09:25:01'),
(60, '../uploads/recruiters/1775985935_1-2.png', 'Crayo', '2026-04-12 09:25:35'),
(61, '../uploads/recruiters/1775985964_2-2.png', 'cc', '2026-04-12 09:26:04'),
(62, '../uploads/recruiters/1775985981_3-2.png', 'Phenucons', '2026-04-12 09:26:21'),
(63, '../uploads/recruiters/1775986001_4-2-150x90.png', 'Shreeji Infotech', '2026-04-12 09:26:41'),
(64, '../uploads/recruiters/1775986023_5-2-150x90.png', 'Veda ', '2026-04-12 09:27:03'),
(65, '../uploads/recruiters/1775986041_6-150x90.png', 'Maga Max', '2026-04-12 09:27:21'),
(66, '../uploads/recruiters/1775986057_8-150x90.png', 'SGP', '2026-04-12 09:27:37'),
(67, '../uploads/recruiters/1775986083_10.png', 'Arham Wealth', '2026-04-12 09:28:03'),
(68, '../uploads/recruiters/1775986100_11-150x90.png', 'CTPL', '2026-04-12 09:28:20'),
(69, '../uploads/recruiters/1775986128_12-300x73.png', 'Security and Labour Wealth', '2026-04-12 09:28:48'),
(70, '../uploads/recruiters/1775986166_14.png', 'A', '2026-04-12 09:29:26'),
(71, '../uploads/recruiters/1775986179_15-150x90.png', 'H', '2026-04-12 09:29:39'),
(72, '../uploads/recruiters/1775986191_16.png', 'Vision', '2026-04-12 09:29:51'),
(73, '../uploads/recruiters/1775986204_17.png', 'Beekay IT', '2026-04-12 09:30:04'),
(74, '../uploads/recruiters/1775986222_19.png', 'ConFira', '2026-04-12 09:30:22'),
(75, '../uploads/recruiters/1775986243_20.png', 'Ravyat', '2026-04-12 09:30:43'),
(76, '../uploads/recruiters/1775986262_21-150x90.png', 'MicroTech', '2026-04-12 09:31:02'),
(77, '../uploads/recruiters/1775986284_22-150x90.png', 'IST', '2026-04-12 09:31:24'),
(78, '../uploads/recruiters/1775986313_30.png', 'DS', '2026-04-12 09:31:53'),
(79, '../uploads/recruiters/1775986327_31.png', 'NCON', '2026-04-12 09:32:07'),
(80, '../uploads/recruiters/1775986360_36-150x90.png', 'Home Shopee', '2026-04-12 09:32:40'),
(81, '../uploads/recruiters/1775986377_Untitled-373-x-105-px-373-x-105-px-150x105.png', 'Gajanand', '2026-04-12 09:32:57'),
(82, '../uploads/recruiters/1775986409_1-Vinayak-Infosof.png', 'Vinayak Solutions', '2026-04-12 09:33:29'),
(83, '../uploads/recruiters/1775986418_accurate.jpeg', 'Accurate', '2026-04-12 09:33:38'),
(84, '../uploads/recruiters/1775986428_acute.png', 'Acute', '2026-04-12 09:33:48'),
(85, '../uploads/recruiters/1775986440_Apps-tech.png', 'Apps-Tech', '2026-04-12 09:34:00'),
(86, '../uploads/recruiters/1775986460_devpriya.jpg', 'Devpuriya', '2026-04-12 09:34:20'),
(87, '../uploads/recruiters/1775986475_dhan_laxmi.jpeg', 'Dhan Laxmi', '2026-04-12 09:34:35'),
(88, '../uploads/recruiters/1775986491_images.jpg', 'Shreeji Infotech', '2026-04-12 09:34:51'),
(89, '../uploads/recruiters/1775986503_images-1.jpg', 'Retro', '2026-04-12 09:35:03'),
(90, '../uploads/recruiters/1775986529_mbhj.jpg', 'Rushabh Finance Services', '2026-04-12 09:35:29'),
(91, '../uploads/recruiters/1775986551_sdcomputronix_cover.jpg', 'Sdcomputer', '2026-04-12 09:35:51'),
(92, '../uploads/recruiters/1775986585_KEVIN_LOGO40.webp', 'Kevin', '2026-04-12 09:36:25'),
(93, '../uploads/recruiters/1775986602_openview_technologies_pvt_ltd_logo.jpg', 'OpenView Technologies', '2026-04-12 09:36:42'),
(94, '../uploads/recruiters/1775986613_rudra.png', 'Rudra', '2026-04-12 09:36:53'),
(95, '../uploads/recruiters/1775986625_tekcare-.jpg', 'TekCare', '2026-04-12 09:37:05'),
(96, '../uploads/recruiters/1775986640_TenonFM-col.png', 'TenonFM', '2026-04-12 09:37:20'),
(97, '../uploads/recruiters/1775986653_triveni_global_software_services_llp_logo.jpg', 'Triveni', '2026-04-12 09:37:33');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `rating` int(11) DEFAULT 5,
  `review_text` text NOT NULL,
  `date_posted` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `student_name`, `rating`, `review_text`, `date_posted`, `created_at`, `status`) VALUES
(1, 'Testing', 4, 'Testing', '2026-04-08', '2026-04-08 11:24:09', 'approved'),
(2, 'Patel Amit', 4, 'Nice Education', '2026-04-11', '2026-04-11 04:43:12', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `subtitle` varchar(300) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `image`, `title`, `subtitle`, `active`, `created_at`) VALUES
(7, '../uploads/sliders/1776149963_banner4.jpeg', 'WELCOME TO GUJARAT\'S #NO.1 IT TRAINING INSTITUTE', '', 1, '2026-04-14 06:59:23'),
(8, '../uploads/sliders/1776165718_banner5.jpeg', '20,000+ Students Trained and Placed', '', 1, '2026-04-14 11:21:58'),
(9, '../uploads/sliders/1776165750_banner6.jpeg', '25+ Skill Courses Basic to Advanced', '', 1, '2026-04-14 11:22:30');

-- --------------------------------------------------------

--
-- Table structure for table `trainers`
--

CREATE TABLE `trainers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainers`
--

INSERT INTO `trainers` (`id`, `name`, `position`, `image`, `created_at`) VALUES
(5, 'Hitesh Patel', 'CEO / Founder', '../uploads/trainers/1776162312_1-2.png', '2026-04-14 08:54:08'),
(6, 'Brijesh Patel', 'CEO / Founder', '../uploads/trainers/1776159175_2-2.png', '2026-04-14 09:32:55'),
(7, 'ANKITA DABGAR', 'NIKOL CENTER HEAD', '../uploads/trainers/1776159542_9f4487a8-b0c5-49ea-9a4a-9abf8280475b.jpeg', '2026-04-14 09:38:00'),
(8, 'JANKEEBA BIHOLA', 'KUDASAN CENTER HEAD', '../uploads/trainers/1776161975_jankeba.jpeg', '2026-04-14 10:18:28'),
(9, 'DEV JOSHI', 'MEHSANA CENTER HEAD', '../uploads/trainers/1776162069_dev_sir.png', '2026-04-14 10:21:09'),
(10, 'BINA B PATEL', 'GURUKUL CENTER HEAD', '../uploads/trainers/1776162127_bina.png', '2026-04-14 10:22:07'),
(11, 'SUPRIYA SHARMA', 'HUMAN RESOURCES (HR MANAGER)', '../uploads/trainers/1776162171_supriya_mam.png', '2026-04-14 10:22:51'),
(12, 'GAURAV PATEL', 'SOFTWARE TRAINER & TECHNICIAN HEAD', '../uploads/trainers/1776232725_gaurav.png', '2026-04-14 10:23:29'),
(13, 'HANI PRAJAPATI', 'CCC/TALLY GRAPHICS TRAINER', '../uploads/trainers/1776170939_Hani_prajapati.png', '2026-04-14 12:48:59'),
(14, 'RAVAL ISHIKA', 'CYBER SECURITY TRAINER', '../uploads/trainers/1776171006_raval_ishika1.png', '2026-04-14 12:50:06'),
(15, 'NANDINI PATEL', 'GRAPHICS DESIGNER & TRAINER', '../uploads/trainers/1776224557_nandini-768x1163.jpeg', '2026-04-15 03:41:56'),
(16, 'MALI MANISHA', 'GRAPHICS DESIGNER TRAINER', '../uploads/trainers/1776225089_mali.png', '2026-04-15 03:51:29'),
(17, 'CHINMAY BHATT', 'CYBER SECURITY TRAINER', '../uploads/trainers/1776225285_Chinmay_bhatt1.png', '2026-04-15 03:54:45'),
(18, 'AYMAN MANSURI', 'CCC & TALLY TRAINER', '../uploads/trainers/1776226881_masuri.jpeg', '2026-04-15 04:21:21'),
(19, 'MANSURI MUSKAN', 'CCC & TALLY TRAINER', '../uploads/trainers/1776227071_mansuri_muskan.png', '2026-04-15 04:24:31'),
(20, 'LAVINA KHINCHI', 'SOFTWARE TRAINER', '../uploads/trainers/1776227288_lavina.jpeg', '2026-04-15 04:28:08'),
(21, 'ANISHA RAVAL', 'CCC & TALLY TRAINER', '../uploads/trainers/1776227360_Anisha_Raval.png', '2026-04-15 04:29:20'),
(22, 'KRISHI MITREJA', 'SOFTWARE TRAINER', '../uploads/trainers/1776227400_krishi_sir1.jpeg', '2026-04-15 04:30:00'),
(23, 'GOHIL ARATIBA', 'CCC & TALLY TRAINER', '../uploads/trainers/1776227476_aarti_mam.png', '2026-04-15 04:31:16'),
(24, 'SIDDHI SHAH', 'CYBER SECURITY TRAINER', '../uploads/trainers/1776233285_siddhi.jpeg', '2026-04-15 04:34:40'),
(25, 'JANKI PATEL', 'SOFTWARE TRAINER', '../uploads/trainers/1776227776_janki.jpeg', '2026-04-15 04:36:16'),
(26, 'HIR SINHA', 'CYBER SECURITY TRAINER', '../uploads/trainers/1776227852_hir_sinha.jpeg', '2026-04-15 04:37:32'),
(27, 'KARM PATEL', 'CYBER SECURITY TRAINER', '../uploads/trainers/1776227908_karm.png', '2026-04-15 04:38:28'),
(28, 'KHUSHBU PATEL', 'SOFTWARE TRAINER', '../uploads/trainers/1776227967_khushbu_patel.jpeg', '2026-04-15 04:39:27'),
(29, 'VEDANSHI RANA', 'CCC \\ TALLY \\ FINTECH TRAINER', '../uploads/trainers/1776228137_Vedanshi_rana_mam-150x150.png', '2026-04-15 04:41:21'),
(30, 'VISHAL PATEL', 'CYBER SECURITY TRAINER', '../uploads/trainers/1776228201_vishal_patel.png', '2026-04-15 04:43:21'),
(31, 'VAIBHAVI BIHOLA', 'SOFTWARE TRAINER', '../uploads/trainers/1776228227_Vaibahavi.png', '2026-04-15 04:43:47'),
(32, 'MEMON SEJAN', 'CYBER SECURITY TRAINER', '../uploads/trainers/1776228300_sejan_sir.png', '2026-04-15 04:45:00'),
(33, 'NIDHI RAVAL', 'ADMIN & TELECALLER', '../uploads/trainers/1776228460_nidhi.png', '2026-04-15 04:47:40'),
(34, 'MOGAL MOHAMED FAIZ', 'CYBER SECURITY TRAINER', '../uploads/trainers/1776229463_faiz.png', '2026-04-15 05:04:23'),
(35, 'KHUSHBOO DAVE', 'CCC & TALLY TRAINER', '../uploads/trainers/1776229521_khushboo_dave.jpeg', '2026-04-15 05:05:21'),
(36, 'Riddhi Makwana', 'ADMIN & TELECALLER', '../uploads/trainers/1776232819_riddhi.png', '2026-04-15 05:55:32'),
(37, 'PRIYAL DAVE', 'ADMIN & TELECALLER', '../uploads/trainers/1776233052_Priyal.png', '2026-04-15 06:04:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chapter_subparts`
--
ALTER TABLE `chapter_subparts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chapter_id` (`chapter_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_chapters`
--
ALTER TABLE `course_chapters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `franchise_enquiries`
--
ALTER TABLE `franchise_enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `placement_images`
--
ALTER TABLE `placement_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recruiter_images`
--
ALTER TABLE `recruiter_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `chapter_subparts`
--
ALTER TABLE `chapter_subparts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `course_chapters`
--
ALTER TABLE `course_chapters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `franchise_enquiries`
--
ALTER TABLE `franchise_enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `placement_images`
--
ALTER TABLE `placement_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=191;

--
-- AUTO_INCREMENT for table `recruiter_images`
--
ALTER TABLE `recruiter_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chapter_subparts`
--
ALTER TABLE `chapter_subparts`
  ADD CONSTRAINT `chapter_subparts_ibfk_1` FOREIGN KEY (`chapter_id`) REFERENCES `course_chapters` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_chapters`
--
ALTER TABLE `course_chapters`
  ADD CONSTRAINT `course_chapters_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
