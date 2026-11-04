-- Clean BMIS database for a barangay of the City of Vigan, Ilocos Sur.
-- Tables and reference lists only: no residents, cases or transactions.
-- First login: admin / admin (change the password right away).
-- Demo records for the automated tests are in db/demo_data.sql (optional).
--
-- Based on: phpMyAdmin SQL Dump
-- version 4.7.7
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 15, 2018 at 03:20 PM
-- Server version: 10.1.26-MariaDB
-- PHP Version: 7.1.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bmis_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `ID` int(11) NOT NULL,
  `Fullname` varchar(100) NOT NULL,
  `Username` varchar(100) NOT NULL,
  `Emailaddress` varchar(100) NOT NULL,
  `device_Id` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Position` varchar(100) NOT NULL,
  `Committee` varchar(100) NOT NULL,
  `position_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`ID`, `Fullname`, `Username`, `Emailaddress`, `device_Id`, `Password`, `Position`, `Committee`, `position_id`) VALUES
(1, 'Administrator', 'admin', '', '', 'admin', 'Barangay Secretary', 'None', 3);

-- --------------------------------------------------------

--
-- Table structure for table `announce`
--

CREATE TABLE `announce` (
  `announceId` int(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `announcement` varchar(1000) NOT NULL,
  `image` varchar(250) NOT NULL,
  `date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `receiver` varchar(255) NOT NULL COMMENT 'officials_or_residents_or_all'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `announce`
--



-- --------------------------------------------------------

--
-- Table structure for table `annual_project`
--

CREATE TABLE `annual_project` (
  `project_id` int(11) NOT NULL,
  `aip` int(11) NOT NULL,
  `program` varchar(200) NOT NULL,
  `department` varchar(200) NOT NULL,
  `start` date NOT NULL,
  `end` date NOT NULL,
  `e_output` varchar(200) NOT NULL,
  `source` varchar(200) NOT NULL,
  `amount` int(20) NOT NULL,
  `status` varchar(200) NOT NULL,
  `year` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `annual_project`
--



-- --------------------------------------------------------

--
-- Table structure for table `anouncement_raw`
--

CREATE TABLE `anouncement_raw` (
  `ann_ID` int(11) UNSIGNED NOT NULL COMMENT 'primary key',
  `receiver_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'category of receiver',
  `ann_Title` varchar(255) DEFAULT NULL COMMENT 'Announcement title',
  `ann_Detail` text COMMENT 'Announcement Detail',
  `ann_detail_sms_format` text COMMENT 'Announcement Detail SMS Format without HTML/or other web codes',
  `ann_Date` timestamp NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Announce date created '
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `anouncement_raw`
--



-- --------------------------------------------------------

--
-- Table structure for table `blotter_complain_defendant`
--

CREATE TABLE `blotter_complain_defendant` (
  `cdef_ID` int(11) UNSIGNED NOT NULL,
  `blotter_ID` int(11) UNSIGNED DEFAULT NULL,
  `defendant_ID` int(11) UNSIGNED DEFAULT NULL,
  `complainantType_ID` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blotter_complain_defendant`
--



-- --------------------------------------------------------

--
-- Table structure for table `blotter_incident_witnesses`
--

CREATE TABLE `blotter_incident_witnesses` (
  `witness_ID` int(11) UNSIGNED NOT NULL,
  `blotter_ID` int(11) UNSIGNED DEFAULT NULL,
  `witness_P_ID` int(11) NOT NULL COMMENT 'witness outsider/resident ID',
  `complainantType_ID` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blotter_incident_witnesses`
--



-- --------------------------------------------------------

--
-- Table structure for table `brgy_address_info`
--

CREATE TABLE `brgy_address_info` (
  `brgy_Name` varchar(100) DEFAULT NULL,
  `citymun_Name` varchar(100) DEFAULT NULL,
  `province_Name` varchar(100) DEFAULT NULL,
  `caller_Code` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `brgy_address_info`
--

INSERT INTO `brgy_address_info` (`brgy_Name`, `citymun_Name`, `province_Name`, `caller_Code`) VALUES
('Mindoro', 'CITY OF VIGAN', 'ILOCOS SUR', 'setter');

-- --------------------------------------------------------

--
-- Table structure for table `brgy_official_detail`
--

CREATE TABLE `brgy_official_detail` (
  `official_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `res_ID` int(11) UNSIGNED DEFAULT NULL,
  `commitee_assignID` int(11) UNSIGNED DEFAULT NULL,
  `official_Start` date DEFAULT NULL COMMENT 'Elected / Norminate / Appointed Started',
  `official_End` date DEFAULT NULL COMMENT 'Elected / Norminate / Appointed Endded',
  `visibility` tinyint(1) UNSIGNED DEFAULT '1' COMMENT 'if ''0'' hide info /if ''1'' show info in the organization chart'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `brgy_official_detail`
--



-- --------------------------------------------------------

--
-- Table structure for table `brgy_official_position`
--

CREATE TABLE `brgy_official_position` (
  `bop_ID` int(11) UNSIGNED NOT NULL,
  `official_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'official_id',
  `position_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'this position_ID is required from ref_position, to indicate their respective positions',
  `res_ID` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `certificate of validation`
--

CREATE TABLE `certificate of validation` (
  `barangay` varchar(50) NOT NULL,
  `startdate` int(2) NOT NULL,
  `enddate` varchar(50) NOT NULL,
  `barangaychairman` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `device_setting`
--

CREATE TABLE `device_setting` (
  `device_ID` int(11) NOT NULL,
  `reg_email` varchar(250) DEFAULT NULL,
  `reg_pass` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `device_setting`
--

-- (device_setting data removed)

-- --------------------------------------------------------

--
-- Table structure for table `finance_clearance_list`
--

CREATE TABLE `finance_clearance_list` (
  `clearance_id` int(11) NOT NULL,
  `clearance_form` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_clearance_list`
--

INSERT INTO `finance_clearance_list` (`clearance_id`, `clearance_form`) VALUES
(33, 'Barangay Clearance'),
(34, 'Building Permit'),
(35, 'Business Permit'),
(36, 'Certificate of Indigency'),
(37, 'Cutting Trees'),
(38, 'Electrical Permit'),
(39, 'Fencing Permit'),
(40, 'Film Making'),
(41, 'Transient Information'),
(42, 'Working Permit');

-- --------------------------------------------------------

--
-- Table structure for table `finance_clearance_set`
--

CREATE TABLE `finance_clearance_set` (
  `clearance_id` int(11) NOT NULL,
  `purpose_id` int(10) NOT NULL,
  `purpose` varchar(100) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_clearance_set`
--



-- --------------------------------------------------------

--
-- Table structure for table `finance_collection`
--

CREATE TABLE `finance_collection` (
  `collection_id` int(10) NOT NULL,
  `collection_date` date NOT NULL,
  `collection_particular` varchar(50) NOT NULL,
  `collection_amount` double NOT NULL,
  `col` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_collection`
--



-- --------------------------------------------------------

--
-- Table structure for table `finance_disbursement`
--

CREATE TABLE `finance_disbursement` (
  `disbursement_id` int(10) NOT NULL,
  `disbursement_date` date NOT NULL,
  `disbursement_particular` varchar(50) NOT NULL,
  `disbursement_amount` double NOT NULL,
  `dis` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_disbursement`
--



-- --------------------------------------------------------

--
-- Table structure for table `finance_fundoperation_income`
--

CREATE TABLE `finance_fundoperation_income` (
  `income_id` int(11) NOT NULL,
  `income_code` int(11) NOT NULL,
  `income_type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_fundoperation_income`
--

INSERT INTO `finance_fundoperation_income` (`income_id`, `income_code`, `income_type`) VALUES
(16, 1233, 'Community Tax'),
(19, 678, 'Local tax'),
(21, 6533, 'Internal Revenue Allotment'),
(23, 234, 'Real Property Tax'),
(24, 567, 'Service Income');

-- --------------------------------------------------------

--
-- Table structure for table `finance_fundoperation_incomeset`
--

CREATE TABLE `finance_fundoperation_incomeset` (
  `income_id` int(11) NOT NULL,
  `income_setid` int(11) NOT NULL,
  `income_amount` double NOT NULL,
  `income_year` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_fundoperation_incomeset`
--



-- --------------------------------------------------------

--
-- Table structure for table `finance_fundoperation_mooe`
--

CREATE TABLE `finance_fundoperation_mooe` (
  `mooe_id` int(11) NOT NULL,
  `mooe_code` int(11) NOT NULL,
  `mooe_type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_fundoperation_mooe`
--



-- --------------------------------------------------------

--
-- Table structure for table `finance_fundoperation_mooeset`
--

CREATE TABLE `finance_fundoperation_mooeset` (
  `mooe_id` int(11) NOT NULL,
  `mooe_setid` int(11) NOT NULL,
  `mooe_amount` double NOT NULL,
  `mooe_year` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_fundoperation_mooeset`
--



-- --------------------------------------------------------

--
-- Table structure for table `finance_fundoperation_noe`
--

CREATE TABLE `finance_fundoperation_noe` (
  `noe_id` int(11) NOT NULL,
  `noe_type` varchar(100) NOT NULL,
  `noe_code` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_fundoperation_noe`
--

INSERT INTO `finance_fundoperation_noe` (`noe_id`, `noe_type`, `noe_code`) VALUES
(1, 'Barangay Development Fund', 1000),
(2, 'Sangguniang Kabataan Fund', 2000),
(3, 'Senior Citizen Persons With Disability Fund', 3000),
(4, 'Barangay Council For The Protection Of Children Fund', 4000),
(5, 'Barangay Disaster Risk Reduction Mangement Fund', 5000),
(6, 'Barangay Annual Fund', 6000),
(7, 'Youth Investment Plan', 7000);

-- --------------------------------------------------------

--
-- Table structure for table `finance_fundoperation_noeset`
--

CREATE TABLE `finance_fundoperation_noeset` (
  `noe_id` int(11) NOT NULL,
  `noe_setid` int(11) NOT NULL,
  `noe_amount` double NOT NULL,
  `noe_year` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_fundoperation_noeset`
--



-- --------------------------------------------------------

--
-- Table structure for table `finance_fundoperation_ps`
--

CREATE TABLE `finance_fundoperation_ps` (
  `service_id` int(11) NOT NULL,
  `service_code` int(11) NOT NULL,
  `service_type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_fundoperation_ps`
--



-- --------------------------------------------------------

--
-- Table structure for table `finance_fundoperation_psset`
--

CREATE TABLE `finance_fundoperation_psset` (
  `service_id` int(11) NOT NULL,
  `service_setid` int(11) NOT NULL,
  `service_position` varchar(100) NOT NULL,
  `service_amount` double NOT NULL,
  `service_year` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `finance_fundoperation_psset`
--



-- --------------------------------------------------------

--
-- Table structure for table `form_release`
--

CREATE TABLE `form_release` (
  `release_ID` int(11) UNSIGNED NOT NULL,
  `res_ID` int(11) UNSIGNED DEFAULT NULL,
  `form_ID` int(11) UNSIGNED DEFAULT NULL,
  `purpose_ID` int(11) UNSIGNED DEFAULT NULL,
  `release_Date` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `form_release`
--



-- --------------------------------------------------------

--
-- Table structure for table `form_request`
--

CREATE TABLE `form_request` (
  `res_ID` int(11) NOT NULL,
  `purpose_ID` int(11) DEFAULT NULL,
  `request_Date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `form_request`
--



-- --------------------------------------------------------

--
-- Table structure for table `inventory_drugs`
--

CREATE TABLE `inventory_drugs` (
  `drug_ID` int(11) UNSIGNED NOT NULL,
  `drug_Name` varchar(250) DEFAULT NULL,
  `unit_ID` int(11) UNSIGNED DEFAULT NULL,
  `drug_Qnty` int(11) UNSIGNED DEFAULT NULL,
  `drug_Description` varchar(250) DEFAULT NULL,
  `drug_Expiration_Date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inventory_drugs`
--



-- --------------------------------------------------------

--
-- Table structure for table `inventory_drugs_release`
--

CREATE TABLE `inventory_drugs_release` (
  `drgrelease_ID` int(11) UNSIGNED NOT NULL,
  `res_ID` int(11) UNSIGNED DEFAULT NULL,
  `drug_ID` int(11) UNSIGNED DEFAULT NULL,
  `drgrelease_Qnty` int(11) UNSIGNED DEFAULT NULL,
  `drgrelease_Date_Record` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inventory_drugs_release`
--



-- --------------------------------------------------------

--
-- Table structure for table `log_resident_sms_send`
--

CREATE TABLE `log_resident_sms_send` (
  `send_id` int(10) UNSIGNED NOT NULL COMMENT 'primary key',
  `contact_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'contact_ID from resident_contact table',
  `receiver_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'status_ID from ref_sms_status table',
  `ann_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'ann_ID from communication_announcement',
  `send_Date` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `log_resident_sms_send`
--



-- --------------------------------------------------------

--
-- Table structure for table `log_visit`
--

CREATE TABLE `log_visit` (
  `visit_ID` int(10) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `visitor_fName` varchar(50) DEFAULT NULL,
  `visitor_mName` varchar(50) DEFAULT NULL,
  `visitor_lName` varchar(50) DEFAULT NULL,
  `suffix_ID` int(11) UNSIGNED DEFAULT NULL,
  `purpose_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'visitor purpose'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `log_visit`
--



-- --------------------------------------------------------

--
-- Table structure for table `manila_step`
--

CREATE TABLE `manila_step` (
  `step_id` int(15) NOT NULL,
  `k` varchar(100) NOT NULL,
  `l` varchar(100) NOT NULL,
  `r` varchar(100) NOT NULL,
  `n` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `manila_step`
--



-- --------------------------------------------------------

--
-- Table structure for table `ms_blotter_type`
--

CREATE TABLE `ms_blotter_type` (
  `blotterType_id` int(11) NOT NULL,
  `blotterType_name` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ms_blotter_type`
--

INSERT INTO `ms_blotter_type` (`blotterType_id`, `blotterType_name`) VALUES
(1, 'Complaint'),
(2, 'Incident');

-- --------------------------------------------------------

--
-- Table structure for table `ms_incident`
--

CREATE TABLE `ms_incident` (
  `incident_id` int(11) NOT NULL,
  `case_incident` varchar(250) DEFAULT NULL,
  `incident_title` varchar(255) DEFAULT NULL,
  `date_incident` date DEFAULT NULL,
  `time_incident` time DEFAULT NULL,
  `date_reported` timestamp NULL DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `narrative` longtext,
  `status` int(11) DEFAULT '1',
  `blotterType_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `ms_incident_offender`
--

CREATE TABLE `ms_incident_offender` (
  `offender_id` int(11) NOT NULL,
  `incident_id` int(11) NOT NULL,
  `res_ID` int(11) DEFAULT NULL,
  `offender_name` varchar(255) DEFAULT NULL,
  `offender_gender` varchar(6) DEFAULT NULL,
  `offender_address` varchar(255) DEFAULT NULL,
  `description` mediumtext,
  `complainantType_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `ms_reporting_person`
--

CREATE TABLE `ms_reporting_person` (
  `person_id` int(11) NOT NULL,
  `incident_id` int(11) NOT NULL,
  `res_ID` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `gender` varchar(6) NOT NULL,
  `phone_number` varchar(13) NOT NULL,
  `address` varchar(255) NOT NULL,
  `complainantType_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `names`
--

CREATE TABLE `names` (
  `id` int(3) NOT NULL,
  `official_fName` varchar(50) NOT NULL,
  `official_mName` varchar(20) NOT NULL,
  `official_lName` varchar(50) NOT NULL,
  `gender` varchar(200) NOT NULL,
  `position` varchar(50) NOT NULL,
  `DateA` date NOT NULL,
  `DateE` date NOT NULL,
  `images` varchar(200) NOT NULL,
  `Description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `names`
--



-- --------------------------------------------------------

--
-- Table structure for table `outsider_details`
--

CREATE TABLE `outsider_details` (
  `outsider_ID` int(11) UNSIGNED NOT NULL,
  `outsider_fName` varchar(50) DEFAULT NULL,
  `outsider_mName` varchar(50) DEFAULT NULL,
  `outsider_lName` varchar(50) DEFAULT NULL,
  `suffix_ID` int(11) UNSIGNED DEFAULT NULL,
  `gender_ID` int(11) UNSIGNED DEFAULT NULL,
  `outsider_telnum` varchar(9) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `outsider_details`
--



-- --------------------------------------------------------

--
-- Table structure for table `ref_address`
--

CREATE TABLE `ref_address` (
  `addressType_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `addressType_Name` varchar(25) DEFAULT NULL COMMENT 'addressType Name like/Prmy/Scnd'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `ref_address`
--

INSERT INTO `ref_address` (`addressType_ID`, `addressType_Name`) VALUES
(1, 'Permanent'),
(2, 'Present'),
(3, 'Birth Place');

-- --------------------------------------------------------

--
-- Table structure for table `ref_blotter`
--

CREATE TABLE `ref_blotter` (
  `blotterType_ID` int(11) UNSIGNED NOT NULL,
  `blotterType_Name` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_blotter`
--

INSERT INTO `ref_blotter` (`blotterType_ID`, `blotterType_Name`) VALUES
(1, 'Complain'),
(2, 'Incident');

-- --------------------------------------------------------

--
-- Table structure for table `ref_blotter_status`
--

CREATE TABLE `ref_blotter_status` (
  `bStat_ID` int(11) UNSIGNED NOT NULL,
  `bState_Name` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_blotter_status`
--

INSERT INTO `ref_blotter_status` (`bStat_ID`, `bState_Name`) VALUES
(1, 'Solved'),
(2, 'Unsolved');

-- --------------------------------------------------------

--
-- Table structure for table `ref_brgy`
--

CREATE TABLE `ref_brgy` (
  `brgy_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `brgy_psgcCode` varchar(100) DEFAULT NULL,
  `brgy_Name` varchar(100) DEFAULT NULL,
  `region_Code` varchar(100) DEFAULT NULL,
  `province_Code` varchar(100) DEFAULT NULL,
  `citymun_Code` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `ref_brgy`
--

-- Barangays of the City of Vigan, Ilocos Sur (PSGC). brgy_ID is the 9-digit PSGC code.
INSERT INTO `ref_brgy` (`brgy_ID`, `brgy_psgcCode`, `brgy_Name`, `region_Code`, `province_Code`, `citymun_Code`) VALUES
(12934001, '012934001', 'Ayusan Norte', '01', '0129', '012934'),
(12934002, '012934002', 'Ayusan Sur', '01', '0129', '012934'),
(12934003, '012934003', 'Barangay I (Pob.)', '01', '0129', '012934'),
(12934004, '012934004', 'Barangay II (Pob.)', '01', '0129', '012934'),
(12934005, '012934005', 'Barangay III (Pob.)', '01', '0129', '012934'),
(12934006, '012934006', 'Barangay IV (Pob.)', '01', '0129', '012934'),
(12934007, '012934007', 'Barangay V (Pob.)', '01', '0129', '012934'),
(12934008, '012934008', 'Barangay VI (Pob.)', '01', '0129', '012934'),
(12934009, '012934009', 'Barraca', '01', '0129', '012934'),
(12934010, '012934010', 'Beddeng Laud', '01', '0129', '012934'),
(12934011, '012934011', 'Beddeng Daya', '01', '0129', '012934'),
(12934012, '012934012', 'Bongtolan', '01', '0129', '012934'),
(12934013, '012934013', 'Bulala', '01', '0129', '012934'),
(12934014, '012934014', 'Cabalangegan', '01', '0129', '012934'),
(12934015, '012934015', 'Cabaroan Daya', '01', '0129', '012934'),
(12934016, '012934016', 'Cabaroan Laud', '01', '0129', '012934'),
(12934017, '012934017', 'Camangaan', '01', '0129', '012934'),
(12934018, '012934018', 'Capangpangan', '01', '0129', '012934'),
(12934020, '012934020', 'Mindoro', '01', '0129', '012934'),
(12934021, '012934021', 'Nagsangalan', '01', '0129', '012934'),
(12934022, '012934022', 'Pantay Daya', '01', '0129', '012934'),
(12934023, '012934023', 'Pantay Fatima', '01', '0129', '012934'),
(12934024, '012934024', 'Pantay Laud', '01', '0129', '012934'),
(12934025, '012934025', 'Paoa', '01', '0129', '012934'),
(12934026, '012934026', 'Paratong', '01', '0129', '012934'),
(12934027, '012934027', 'Pong-ol', '01', '0129', '012934'),
(12934028, '012934028', 'Purok-a-bassit', '01', '0129', '012934'),
(12934029, '012934029', 'Purok-a-dackel', '01', '0129', '012934'),
(12934030, '012934030', 'Raois', '01', '0129', '012934'),
(12934031, '012934031', 'Rugsuanan', '01', '0129', '012934'),
(12934032, '012934032', 'Salindeg', '01', '0129', '012934'),
(12934033, '012934033', 'San Jose', '01', '0129', '012934'),
(12934034, '012934034', 'San Julian Norte', '01', '0129', '012934'),
(12934035, '012934035', 'San Julian Sur', '01', '0129', '012934'),
(12934036, '012934036', 'San Pedro', '01', '0129', '012934'),
(12934037, '012934037', 'Tamag', '01', '0129', '012934'),
(12934038, '012934038', 'Barangay VII', '01', '0129', '012934'),
(12934039, '012934039', 'Barangay VIII', '01', '0129', '012934'),
(12934040, '012934040', 'Barangay IX', '01', '0129', '012934');

-- --------------------------------------------------------

--
-- Table structure for table `ref_brgy_info`
--

CREATE TABLE `ref_brgy_info` (
  `brgyInfo_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `brgyInfo_History` text,
  `brgyInfo_Mission` text,
  `brgyInfo_Vision` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_brgy_info`
--

INSERT INTO `ref_brgy_info` (`brgyInfo_ID`, `brgyInfo_History`, `brgyInfo_Mission`, `brgyInfo_Vision`) VALUES
(1, '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `ref_citymun`
--

CREATE TABLE `ref_citymun` (
  `citymun_ID` int(255) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `citymun_psgcCode` varchar(100) DEFAULT NULL,
  `citymun_Name` varchar(100) DEFAULT NULL,
  `region_Code` varchar(100) DEFAULT NULL,
  `province_Code` varchar(100) DEFAULT NULL,
  `citymun_Code` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `ref_citymun`
--

INSERT INTO `ref_citymun` (`citymun_ID`, `citymun_psgcCode`, `citymun_Name`, `region_Code`, `province_Code`, `citymun_Code`) VALUES
(1, '012801000', 'ADAMS', '01', '0128', '012801'),
(2, '012802000', 'BACARRA', '01', '0128', '012802'),
(3, '012803000', 'BADOC', '01', '0128', '012803'),
(4, '012804000', 'BANGUI', '01', '0128', '012804'),
(5, '012805000', 'CITY OF BATAC', '01', '0128', '012805'),
(6, '012806000', 'BURGOS', '01', '0128', '012806'),
(7, '012807000', 'CARASI', '01', '0128', '012807'),
(8, '012808000', 'CURRIMAO', '01', '0128', '012808'),
(9, '012809000', 'DINGRAS', '01', '0128', '012809'),
(10, '012810000', 'DUMALNEG', '01', '0128', '012810'),
(11, '012811000', 'BANNA (ESPIRITU)', '01', '0128', '012811'),
(12, '012812000', 'LAOAG CITY (Capital)', '01', '0128', '012812'),
(13, '012813000', 'MARCOS', '01', '0128', '012813'),
(14, '012814000', 'NUEVA ERA', '01', '0128', '012814'),
(15, '012815000', 'PAGUDPUD', '01', '0128', '012815'),
(16, '012816000', 'PAOAY', '01', '0128', '012816'),
(17, '012817000', 'PASUQUIN', '01', '0128', '012817'),
(18, '012818000', 'PIDDIG', '01', '0128', '012818'),
(19, '012819000', 'PINILI', '01', '0128', '012819'),
(20, '012820000', 'SAN NICOLAS', '01', '0128', '012820'),
(21, '012821000', 'SARRAT', '01', '0128', '012821'),
(22, '012822000', 'SOLSONA', '01', '0128', '012822'),
(23, '012823000', 'VINTAR', '01', '0128', '012823'),
(24, '012901000', 'ALILEM', '01', '0129', '012901'),
(25, '012902000', 'BANAYOYO', '01', '0129', '012902'),
(26, '012903000', 'BANTAY', '01', '0129', '012903'),
(27, '012904000', 'BURGOS', '01', '0129', '012904'),
(28, '012905000', 'CABUGAO', '01', '0129', '012905'),
(29, '012906000', 'CITY OF CANDON', '01', '0129', '012906'),
(30, '012907000', 'CAOAYAN', '01', '0129', '012907'),
(31, '012908000', 'CERVANTES', '01', '0129', '012908'),
(32, '012909000', 'GALIMUYOD', '01', '0129', '012909'),
(33, '012910000', 'GREGORIO DEL PILAR (CONCEPCION)', '01', '0129', '012910'),
(34, '012911000', 'LIDLIDDA', '01', '0129', '012911'),
(35, '012912000', 'MAGSINGAL', '01', '0129', '012912'),
(36, '012913000', 'NAGBUKEL', '01', '0129', '012913'),
(37, '012914000', 'NARVACAN', '01', '0129', '012914'),
(38, '012915000', 'QUIRINO (ANGKAKI)', '01', '0129', '012915'),
(39, '012916000', 'SALCEDO (BAUGEN)', '01', '0129', '012916'),
(40, '012917000', 'SAN EMILIO', '01', '0129', '012917'),
(41, '012918000', 'SAN ESTEBAN', '01', '0129', '012918'),
(42, '012919000', 'SAN ILDEFONSO', '01', '0129', '012919'),
(43, '012920000', 'SAN JUAN (LAPOG)', '01', '0129', '012920'),
(44, '012921000', 'SAN VICENTE', '01', '0129', '012921'),
(45, '012922000', 'SANTA', '01', '0129', '012922'),
(46, '012923000', 'SANTA CATALINA', '01', '0129', '012923'),
(47, '012924000', 'SANTA CRUZ', '01', '0129', '012924'),
(48, '012925000', 'SANTA LUCIA', '01', '0129', '012925'),
(49, '012926000', 'SANTA MARIA', '01', '0129', '012926'),
(50, '012927000', 'SANTIAGO', '01', '0129', '012927'),
(51, '012928000', 'SANTO DOMINGO', '01', '0129', '012928'),
(52, '012929000', 'SIGAY', '01', '0129', '012929'),
(53, '012930000', 'SINAIT', '01', '0129', '012930'),
(54, '012931000', 'SUGPON', '01', '0129', '012931'),
(55, '012932000', 'SUYO', '01', '0129', '012932'),
(56, '012933000', 'TAGUDIN', '01', '0129', '012933'),
(57, '012934000', 'CITY OF VIGAN (Capital)', '01', '0129', '012934'),
(58, '013301000', 'AGOO', '01', '0133', '013301'),
(59, '013302000', 'ARINGAY', '01', '0133', '013302'),
(60, '013303000', 'BACNOTAN', '01', '0133', '013303'),
(61, '013304000', 'BAGULIN', '01', '0133', '013304'),
(62, '013305000', 'BALAOAN', '01', '0133', '013305'),
(63, '013306000', 'BANGAR', '01', '0133', '013306'),
(64, '013307000', 'BAUANG', '01', '0133', '013307'),
(65, '013308000', 'BURGOS', '01', '0133', '013308'),
(66, '013309000', 'CABA', '01', '0133', '013309'),
(67, '013310000', 'LUNA', '01', '0133', '013310'),
(68, '013311000', 'NAGUILIAN', '01', '0133', '013311'),
(69, '013312000', 'PUGO', '01', '0133', '013312'),
(70, '013313000', 'ROSARIO', '01', '0133', '013313'),
(71, '013314000', 'CITY OF SAN FERNANDO (Capital)', '01', '0133', '013314'),
(72, '013315000', 'SAN GABRIEL', '01', '0133', '013315'),
(73, '013316000', 'SAN JUAN', '01', '0133', '013316'),
(74, '013317000', 'SANTO TOMAS', '01', '0133', '013317'),
(75, '013318000', 'SANTOL', '01', '0133', '013318'),
(76, '013319000', 'SUDIPEN', '01', '0133', '013319'),
(77, '013320000', 'TUBAO', '01', '0133', '013320'),
(78, '015501000', 'AGNO', '01', '0155', '015501'),
(79, '015502000', 'AGUILAR', '01', '0155', '015502'),
(80, '015503000', 'CITY OF ALAMINOS', '01', '0155', '015503'),
(81, '015504000', 'ALCALA', '01', '0155', '015504'),
(82, '015505000', 'ANDA', '01', '0155', '015505'),
(83, '015506000', 'ASINGAN', '01', '0155', '015506'),
(84, '015507000', 'BALUNGAO', '01', '0155', '015507'),
(85, '015508000', 'BANI', '01', '0155', '015508'),
(86, '015509000', 'BASISTA', '01', '0155', '015509'),
(87, '015510000', 'BAUTISTA', '01', '0155', '015510'),
(88, '015511000', 'BAYAMBANG', '01', '0155', '015511'),
(89, '015512000', 'BINALONAN', '01', '0155', '015512'),
(90, '015513000', 'BINMALEY', '01', '0155', '015513'),
(91, '015514000', 'BOLINAO', '01', '0155', '015514'),
(92, '015515000', 'BUGALLON', '01', '0155', '015515'),
(93, '015516000', 'BURGOS', '01', '0155', '015516'),
(94, '015517000', 'CALASIAO', '01', '0155', '015517'),
(95, '015518000', 'DAGUPAN CITY', '01', '0155', '015518'),
(96, '015519000', 'DASOL', '01', '0155', '015519'),
(97, '015520000', 'INFANTA', '01', '0155', '015520'),
(98, '015521000', 'LABRADOR', '01', '0155', '015521'),
(99, '015522000', 'LINGAYEN (Capital)', '01', '0155', '015522'),
(100, '015523000', 'MABINI', '01', '0155', '015523'),
(101, '015524000', 'MALASIQUI', '01', '0155', '015524'),
(102, '015525000', 'MANAOAG', '01', '0155', '015525'),
(103, '015526000', 'MANGALDAN', '01', '0155', '015526'),
(104, '015527000', 'MANGATAREM', '01', '0155', '015527'),
(105, '015528000', 'MAPANDAN', '01', '0155', '015528'),
(106, '015529000', 'NATIVIDAD', '01', '0155', '015529'),
(107, '015530000', 'POZORRUBIO', '01', '0155', '015530'),
(108, '015531000', 'ROSALES', '01', '0155', '015531'),
(109, '015532000', 'SAN CARLOS CITY', '01', '0155', '015532'),
(110, '015533000', 'SAN FABIAN', '01', '0155', '015533'),
(111, '015534000', 'SAN JACINTO', '01', '0155', '015534'),
(112, '015535000', 'SAN MANUEL', '01', '0155', '015535'),
(113, '015536000', 'SAN NICOLAS', '01', '0155', '015536'),
(114, '015537000', 'SAN QUINTIN', '01', '0155', '015537'),
(115, '015538000', 'SANTA BARBARA', '01', '0155', '015538'),
(116, '015539000', 'SANTA MARIA', '01', '0155', '015539'),
(117, '015540000', 'SANTO TOMAS', '01', '0155', '015540'),
(118, '015541000', 'SISON', '01', '0155', '015541'),
(119, '015542000', 'SUAL', '01', '0155', '015542'),
(120, '015543000', 'TAYUG', '01', '0155', '015543'),
(121, '015544000', 'UMINGAN', '01', '0155', '015544'),
(122, '015545000', 'URBIZTONDO', '01', '0155', '015545'),
(123, '015546000', 'CITY OF URDANETA', '01', '0155', '015546'),
(124, '015547000', 'VILLASIS', '01', '0155', '015547'),
(125, '015548000', 'LAOAC', '01', '0155', '015548'),
(126, '020901000', 'BASCO (Capital)', '02', '0209', '020901'),
(127, '020902000', 'ITBAYAT', '02', '0209', '020902'),
(128, '020903000', 'IVANA', '02', '0209', '020903'),
(129, '020904000', 'MAHATAO', '02', '0209', '020904'),
(130, '020905000', 'SABTANG', '02', '0209', '020905'),
(131, '020906000', 'UYUGAN', '02', '0209', '020906'),
(132, '021501000', 'ABULUG', '02', '0215', '021501'),
(133, '021502000', 'ALCALA', '02', '0215', '021502'),
(134, '021503000', 'ALLACAPAN', '02', '0215', '021503'),
(135, '021504000', 'AMULUNG', '02', '0215', '021504'),
(136, '021505000', 'APARRI', '02', '0215', '021505'),
(137, '021506000', 'BAGGAO', '02', '0215', '021506'),
(138, '021507000', 'BALLESTEROS', '02', '0215', '021507'),
(139, '021508000', 'BUGUEY', '02', '0215', '021508'),
(140, '021509000', 'CALAYAN', '02', '0215', '021509'),
(141, '021510000', 'CAMALANIUGAN', '02', '0215', '021510'),
(142, '021511000', 'CLAVERIA', '02', '0215', '021511'),
(143, '021512000', 'ENRILE', '02', '0215', '021512'),
(144, '021513000', 'GATTARAN', '02', '0215', '021513'),
(145, '021514000', 'GONZAGA', '02', '0215', '021514'),
(146, '021515000', 'IGUIG', '02', '0215', '021515'),
(147, '021516000', 'LAL-LO', '02', '0215', '021516'),
(148, '021517000', 'LASAM', '02', '0215', '021517'),
(149, '021518000', 'PAMPLONA', '02', '0215', '021518'),
(150, '021519000', 'PEÑABLANCA', '02', '0215', '021519'),
(151, '021520000', 'PIAT', '02', '0215', '021520'),
(152, '021521000', 'RIZAL', '02', '0215', '021521'),
(153, '021522000', 'SANCHEZ-MIRA', '02', '0215', '021522'),
(154, '021523000', 'SANTA ANA', '02', '0215', '021523'),
(155, '021524000', 'SANTA PRAXEDES', '02', '0215', '021524'),
(156, '021525000', 'SANTA TERESITA', '02', '0215', '021525'),
(157, '021526000', 'SANTO NIÑO (FAIRE)', '02', '0215', '021526'),
(158, '021527000', 'SOLANA', '02', '0215', '021527'),
(159, '021528000', 'TUAO', '02', '0215', '021528'),
(160, '021529000', 'TUGUEGARAO CITY (Capital)', '02', '0215', '021529'),
(161, '023101000', 'ALICIA', '02', '0231', '023101'),
(162, '023102000', 'ANGADANAN', '02', '0231', '023102'),
(163, '023103000', 'AURORA', '02', '0231', '023103'),
(164, '023104000', 'BENITO SOLIVEN', '02', '0231', '023104'),
(165, '023105000', 'BURGOS', '02', '0231', '023105'),
(166, '023106000', 'CABAGAN', '02', '0231', '023106'),
(167, '023107000', 'CABATUAN', '02', '0231', '023107'),
(168, '023108000', 'CITY OF CAUAYAN', '02', '0231', '023108'),
(169, '023109000', 'CORDON', '02', '0231', '023109'),
(170, '023110000', 'DINAPIGUE', '02', '0231', '023110'),
(171, '023111000', 'DIVILACAN', '02', '0231', '023111'),
(172, '023112000', 'ECHAGUE', '02', '0231', '023112'),
(173, '023113000', 'GAMU', '02', '0231', '023113'),
(174, '023114000', 'ILAGAN CITY (Capital)', '02', '0231', '023114'),
(175, '023115000', 'JONES', '02', '0231', '023115'),
(176, '023116000', 'LUNA', '02', '0231', '023116'),
(177, '023117000', 'MACONACON', '02', '0231', '023117'),
(178, '023118000', 'DELFIN ALBANO (MAGSAYSAY)', '02', '0231', '023118'),
(179, '023119000', 'MALLIG', '02', '0231', '023119'),
(180, '023120000', 'NAGUILIAN', '02', '0231', '023120'),
(181, '023121000', 'PALANAN', '02', '0231', '023121'),
(182, '023122000', 'QUEZON', '02', '0231', '023122'),
(183, '023123000', 'QUIRINO', '02', '0231', '023123'),
(184, '023124000', 'RAMON', '02', '0231', '023124'),
(185, '023125000', 'REINA MERCEDES', '02', '0231', '023125'),
(186, '023126000', 'ROXAS', '02', '0231', '023126'),
(187, '023127000', 'SAN AGUSTIN', '02', '0231', '023127'),
(188, '023128000', 'SAN GUILLERMO', '02', '0231', '023128'),
(189, '023129000', 'SAN ISIDRO', '02', '0231', '023129'),
(190, '023130000', 'SAN MANUEL', '02', '0231', '023130'),
(191, '023131000', 'SAN MARIANO', '02', '0231', '023131'),
(192, '023132000', 'SAN MATEO', '02', '0231', '023132'),
(193, '023133000', 'SAN PABLO', '02', '0231', '023133'),
(194, '023134000', 'SANTA MARIA', '02', '0231', '023134'),
(195, '023135000', 'CITY OF SANTIAGO', '02', '0231', '023135'),
(196, '023136000', 'SANTO TOMAS', '02', '0231', '023136'),
(197, '023137000', 'TUMAUINI', '02', '0231', '023137'),
(198, '025001000', 'AMBAGUIO', '02', '0250', '025001'),
(199, '025002000', 'ARITAO', '02', '0250', '025002'),
(200, '025003000', 'BAGABAG', '02', '0250', '025003'),
(201, '025004000', 'BAMBANG', '02', '0250', '025004'),
(202, '025005000', 'BAYOMBONG (Capital)', '02', '0250', '025005'),
(203, '025006000', 'DIADI', '02', '0250', '025006'),
(204, '025007000', 'DUPAX DEL NORTE', '02', '0250', '025007'),
(205, '025008000', 'DUPAX DEL SUR', '02', '0250', '025008'),
(206, '025009000', 'KASIBU', '02', '0250', '025009'),
(207, '025010000', 'KAYAPA', '02', '0250', '025010'),
(208, '025011000', 'QUEZON', '02', '0250', '025011'),
(209, '025012000', 'SANTA FE', '02', '0250', '025012'),
(210, '025013000', 'SOLANO', '02', '0250', '025013'),
(211, '025014000', 'VILLAVERDE', '02', '0250', '025014'),
(212, '025015000', 'ALFONSO CASTANEDA', '02', '0250', '025015'),
(213, '025701000', 'AGLIPAY', '02', '0257', '025701'),
(214, '025702000', 'CABARROGUIS (Capital)', '02', '0257', '025702'),
(215, '025703000', 'DIFFUN', '02', '0257', '025703'),
(216, '025704000', 'MADDELA', '02', '0257', '025704'),
(217, '025705000', 'SAGUDAY', '02', '0257', '025705'),
(218, '025706000', 'NAGTIPUNAN', '02', '0257', '025706'),
(219, '030801000', 'ABUCAY', '03', '0308', '030801'),
(220, '030802000', 'BAGAC', '03', '0308', '030802'),
(221, '030803000', 'CITY OF BALANGA (Capital)', '03', '0308', '030803'),
(222, '030804000', 'DINALUPIHAN', '03', '0308', '030804'),
(223, '030805000', 'HERMOSA', '03', '0308', '030805'),
(224, '030806000', 'LIMAY', '03', '0308', '030806'),
(225, '030807000', 'MARIVELES', '03', '0308', '030807'),
(226, '030808000', 'MORONG', '03', '0308', '030808'),
(227, '030809000', 'ORANI', '03', '0308', '030809'),
(228, '030810000', 'ORION', '03', '0308', '030810'),
(229, '030811000', 'PILAR', '03', '0308', '030811'),
(230, '030812000', 'SAMAL', '03', '0308', '030812'),
(231, '031401000', 'ANGAT', '03', '0314', '031401'),
(232, '031402000', 'BALAGTAS (BIGAA)', '03', '0314', '031402'),
(233, '031403000', 'BALIUAG', '03', '0314', '031403'),
(234, '031404000', 'BOCAUE', '03', '0314', '031404'),
(235, '031405000', 'BULACAN', '03', '0314', '031405'),
(236, '031406000', 'BUSTOS', '03', '0314', '031406'),
(237, '031407000', 'CALUMPIT', '03', '0314', '031407'),
(238, '031408000', 'GUIGUINTO', '03', '0314', '031408'),
(239, '031409000', 'HAGONOY', '03', '0314', '031409'),
(240, '031410000', 'CITY OF MALOLOS (Capital)', '03', '0314', '031410'),
(241, '031411000', 'MARILAO', '03', '0314', '031411'),
(242, '031412000', 'CITY OF MEYCAUAYAN', '03', '0314', '031412'),
(243, '031413000', 'NORZAGARAY', '03', '0314', '031413'),
(244, '031414000', 'OBANDO', '03', '0314', '031414'),
(245, '031415000', 'PANDI', '03', '0314', '031415'),
(246, '031416000', 'PAOMBONG', '03', '0314', '031416'),
(247, '031417000', 'PLARIDEL', '03', '0314', '031417'),
(248, '031418000', 'PULILAN', '03', '0314', '031418'),
(249, '031419000', 'SAN ILDEFONSO', '03', '0314', '031419'),
(250, '031420000', 'CITY OF SAN JOSE DEL MONTE', '03', '0314', '031420'),
(251, '031421000', 'SAN MIGUEL', '03', '0314', '031421'),
(252, '031422000', 'SAN RAFAEL', '03', '0314', '031422'),
(253, '031423000', 'SANTA MARIA', '03', '0314', '031423'),
(254, '031424000', 'DOÑA REMEDIOS TRINIDAD', '03', '0314', '031424'),
(255, '034901000', 'ALIAGA', '03', '0349', '034901'),
(256, '034902000', 'BONGABON', '03', '0349', '034902'),
(257, '034903000', 'CABANATUAN CITY', '03', '0349', '034903'),
(258, '034904000', 'CABIAO', '03', '0349', '034904'),
(259, '034905000', 'CARRANGLAN', '03', '0349', '034905'),
(260, '034906000', 'CUYAPO', '03', '0349', '034906'),
(261, '034907000', 'GABALDON (BITULOK & SABANI)', '03', '0349', '034907'),
(262, '034908000', 'CITY OF GAPAN', '03', '0349', '034908'),
(263, '034909000', 'GENERAL MAMERTO NATIVIDAD', '03', '0349', '034909'),
(264, '034910000', 'GENERAL TINIO (PAPAYA)', '03', '0349', '034910'),
(265, '034911000', 'GUIMBA', '03', '0349', '034911'),
(266, '034912000', 'JAEN', '03', '0349', '034912'),
(267, '034913000', 'LAUR', '03', '0349', '034913'),
(268, '034914000', 'LICAB', '03', '0349', '034914'),
(269, '034915000', 'LLANERA', '03', '0349', '034915'),
(270, '034916000', 'LUPAO', '03', '0349', '034916'),
(271, '034917000', 'SCIENCE CITY OF MUÑOZ', '03', '0349', '034917'),
(272, '034918000', 'NAMPICUAN', '03', '0349', '034918'),
(273, '034919000', 'PALAYAN CITY (Capital)', '03', '0349', '034919'),
(274, '034920000', 'PANTABANGAN', '03', '0349', '034920'),
(275, '034921000', 'PEÑARANDA', '03', '0349', '034921'),
(276, '034922000', 'QUEZON', '03', '0349', '034922'),
(277, '034923000', 'RIZAL', '03', '0349', '034923'),
(278, '034924000', 'SAN ANTONIO', '03', '0349', '034924'),
(279, '034925000', 'SAN ISIDRO', '03', '0349', '034925'),
(280, '034926000', 'SAN JOSE CITY', '03', '0349', '034926'),
(281, '034927000', 'SAN LEONARDO', '03', '0349', '034927'),
(282, '034928000', 'SANTA ROSA', '03', '0349', '034928'),
(283, '034929000', 'SANTO DOMINGO', '03', '0349', '034929'),
(284, '034930000', 'TALAVERA', '03', '0349', '034930'),
(285, '034931000', 'TALUGTUG', '03', '0349', '034931'),
(286, '034932000', 'ZARAGOZA', '03', '0349', '034932'),
(287, '035401000', 'ANGELES CITY', '03', '0354', '035401'),
(288, '035402000', 'APALIT', '03', '0354', '035402'),
(289, '035403000', 'ARAYAT', '03', '0354', '035403'),
(290, '035404000', 'BACOLOR', '03', '0354', '035404'),
(291, '035405000', 'CANDABA', '03', '0354', '035405'),
(292, '035406000', 'FLORIDABLANCA', '03', '0354', '035406'),
(293, '035407000', 'GUAGUA', '03', '0354', '035407'),
(294, '035408000', 'LUBAO', '03', '0354', '035408'),
(295, '035409000', 'MABALACAT CITY', '03', '0354', '035409'),
(296, '035410000', 'MACABEBE', '03', '0354', '035410'),
(297, '035411000', 'MAGALANG', '03', '0354', '035411'),
(298, '035412000', 'MASANTOL', '03', '0354', '035412'),
(299, '035413000', 'MEXICO', '03', '0354', '035413'),
(300, '035414000', 'MINALIN', '03', '0354', '035414'),
(301, '035415000', 'PORAC', '03', '0354', '035415'),
(302, '035416000', 'CITY OF SAN FERNANDO (Capital)', '03', '0354', '035416'),
(303, '035417000', 'SAN LUIS', '03', '0354', '035417'),
(304, '035418000', 'SAN SIMON', '03', '0354', '035418'),
(305, '035419000', 'SANTA ANA', '03', '0354', '035419'),
(306, '035420000', 'SANTA RITA', '03', '0354', '035420'),
(307, '035421000', 'SANTO TOMAS', '03', '0354', '035421'),
(308, '035422000', 'SASMUAN (Sexmoan)', '03', '0354', '035422'),
(309, '036901000', 'ANAO', '03', '0369', '036901'),
(310, '036902000', 'BAMBAN', '03', '0369', '036902'),
(311, '036903000', 'CAMILING', '03', '0369', '036903'),
(312, '036904000', 'CAPAS', '03', '0369', '036904'),
(313, '036905000', 'CONCEPCION', '03', '0369', '036905'),
(314, '036906000', 'GERONA', '03', '0369', '036906'),
(315, '036907000', 'LA PAZ', '03', '0369', '036907'),
(316, '036908000', 'MAYANTOC', '03', '0369', '036908'),
(317, '036909000', 'MONCADA', '03', '0369', '036909'),
(318, '036910000', 'PANIQUI', '03', '0369', '036910'),
(319, '036911000', 'PURA', '03', '0369', '036911'),
(320, '036912000', 'RAMOS', '03', '0369', '036912'),
(321, '036913000', 'SAN CLEMENTE', '03', '0369', '036913'),
(322, '036914000', 'SAN MANUEL', '03', '0369', '036914'),
(323, '036915000', 'SANTA IGNACIA', '03', '0369', '036915'),
(324, '036916000', 'CITY OF TARLAC (Capital)', '03', '0369', '036916'),
(325, '036917000', 'VICTORIA', '03', '0369', '036917'),
(326, '036918000', 'SAN JOSE', '03', '0369', '036918'),
(327, '037101000', 'BOTOLAN', '03', '0371', '037101'),
(328, '037102000', 'CABANGAN', '03', '0371', '037102'),
(329, '037103000', 'CANDELARIA', '03', '0371', '037103'),
(330, '037104000', 'CASTILLEJOS', '03', '0371', '037104'),
(331, '037105000', 'IBA (Capital)', '03', '0371', '037105'),
(332, '037106000', 'MASINLOC', '03', '0371', '037106'),
(333, '037107000', 'OLONGAPO CITY', '03', '0371', '037107'),
(334, '037108000', 'PALAUIG', '03', '0371', '037108'),
(335, '037109000', 'SAN ANTONIO', '03', '0371', '037109'),
(336, '037110000', 'SAN FELIPE', '03', '0371', '037110'),
(337, '037111000', 'SAN MARCELINO', '03', '0371', '037111'),
(338, '037112000', 'SAN NARCISO', '03', '0371', '037112'),
(339, '037113000', 'SANTA CRUZ', '03', '0371', '037113'),
(340, '037114000', 'SUBIC', '03', '0371', '037114'),
(341, '037701000', 'BALER (Capital)', '03', '0377', '037701'),
(342, '037702000', 'CASIGURAN', '03', '0377', '037702'),
(343, '037703000', 'DILASAG', '03', '0377', '037703'),
(344, '037704000', 'DINALUNGAN', '03', '0377', '037704'),
(345, '037705000', 'DINGALAN', '03', '0377', '037705'),
(346, '037706000', 'DIPACULAO', '03', '0377', '037706'),
(347, '037707000', 'MARIA AURORA', '03', '0377', '037707'),
(348, '037708000', 'SAN LUIS', '03', '0377', '037708'),
(349, '041001000', 'AGONCILLO', '04', '0410', '041001'),
(350, '041002000', 'ALITAGTAG', '04', '0410', '041002'),
(351, '041003000', 'BALAYAN', '04', '0410', '041003'),
(352, '041004000', 'BALETE', '04', '0410', '041004'),
(353, '041005000', 'BATANGAS CITY (Capital)', '04', '0410', '041005'),
(354, '041006000', 'BAUAN', '04', '0410', '041006'),
(355, '041007000', 'CALACA', '04', '0410', '041007'),
(356, '041008000', 'CALATAGAN', '04', '0410', '041008'),
(357, '041009000', 'CUENCA', '04', '0410', '041009'),
(358, '041010000', 'IBAAN', '04', '0410', '041010'),
(359, '041011000', 'LAUREL', '04', '0410', '041011'),
(360, '041012000', 'LEMERY', '04', '0410', '041012'),
(361, '041013000', 'LIAN', '04', '0410', '041013'),
(362, '041014000', 'LIPA CITY', '04', '0410', '041014'),
(363, '041015000', 'LOBO', '04', '0410', '041015'),
(364, '041016000', 'MABINI', '04', '0410', '041016'),
(365, '041017000', 'MALVAR', '04', '0410', '041017'),
(366, '041018000', 'MATAASNAKAHOY', '04', '0410', '041018'),
(367, '041019000', 'NASUGBU', '04', '0410', '041019'),
(368, '041020000', 'PADRE GARCIA', '04', '0410', '041020'),
(369, '041021000', 'ROSARIO', '04', '0410', '041021'),
(370, '041022000', 'SAN JOSE', '04', '0410', '041022'),
(371, '041023000', 'SAN JUAN', '04', '0410', '041023'),
(372, '041024000', 'SAN LUIS', '04', '0410', '041024'),
(373, '041025000', 'SAN NICOLAS', '04', '0410', '041025'),
(374, '041026000', 'SAN PASCUAL', '04', '0410', '041026'),
(375, '041027000', 'SANTA TERESITA', '04', '0410', '041027'),
(376, '041028000', 'SANTO TOMAS', '04', '0410', '041028'),
(377, '041029000', 'TAAL', '04', '0410', '041029'),
(378, '041030000', 'TALISAY', '04', '0410', '041030'),
(379, '041031000', 'CITY OF TANAUAN', '04', '0410', '041031'),
(380, '041032000', 'TAYSAN', '04', '0410', '041032'),
(381, '041033000', 'TINGLOY', '04', '0410', '041033'),
(382, '041034000', 'TUY', '04', '0410', '041034'),
(383, '042101000', 'ALFONSO', '04', '0421', '042101'),
(384, '042102000', 'AMADEO', '04', '0421', '042102'),
(385, '042103000', 'BACOOR CITY', '04', '0421', '042103'),
(386, '042104000', 'CARMONA', '04', '0421', '042104'),
(387, '042105000', 'CAVITE CITY', '04', '0421', '042105'),
(388, '042106000', 'CITY OF DASMARIÑAS', '04', '0421', '042106'),
(389, '042107000', 'GENERAL EMILIO AGUINALDO', '04', '0421', '042107'),
(390, '042108000', 'GENERAL TRIAS', '04', '0421', '042108'),
(391, '042109000', 'IMUS CITY', '04', '0421', '042109'),
(392, '042110000', 'INDANG', '04', '0421', '042110'),
(393, '042111000', 'KAWIT', '04', '0421', '042111'),
(394, '042112000', 'MAGALLANES', '04', '0421', '042112'),
(395, '042113000', 'MARAGONDON', '04', '0421', '042113'),
(396, '042114000', 'MENDEZ (MENDEZ-NUÑEZ)', '04', '0421', '042114'),
(397, '042115000', 'NAIC', '04', '0421', '042115'),
(398, '042116000', 'NOVELETA', '04', '0421', '042116'),
(399, '042117000', 'ROSARIO', '04', '0421', '042117'),
(400, '042118000', 'SILANG', '04', '0421', '042118'),
(401, '042119000', 'TAGAYTAY CITY', '04', '0421', '042119'),
(402, '042120000', 'TANZA', '04', '0421', '042120'),
(403, '042121000', 'TERNATE', '04', '0421', '042121'),
(404, '042122000', 'TRECE MARTIRES CITY (Capital)', '04', '0421', '042122'),
(405, '042123000', 'GEN. MARIANO ALVAREZ', '04', '0421', '042123'),
(406, '043401000', 'ALAMINOS', '04', '0434', '043401'),
(407, '043402000', 'BAY', '04', '0434', '043402'),
(408, '043403000', 'CITY OF BIÑAN', '04', '0434', '043403'),
(409, '043404000', 'CABUYAO CITY', '04', '0434', '043404'),
(410, '043405000', 'CITY OF CALAMBA', '04', '0434', '043405'),
(411, '043406000', 'CALAUAN', '04', '0434', '043406'),
(412, '043407000', 'CAVINTI', '04', '0434', '043407'),
(413, '043408000', 'FAMY', '04', '0434', '043408'),
(414, '043409000', 'KALAYAAN', '04', '0434', '043409'),
(415, '043410000', 'LILIW', '04', '0434', '043410'),
(416, '043411000', 'LOS BAÑOS', '04', '0434', '043411'),
(417, '043412000', 'LUISIANA', '04', '0434', '043412'),
(418, '043413000', 'LUMBAN', '04', '0434', '043413'),
(419, '043414000', 'MABITAC', '04', '0434', '043414'),
(420, '043415000', 'MAGDALENA', '04', '0434', '043415'),
(421, '043416000', 'MAJAYJAY', '04', '0434', '043416'),
(422, '043417000', 'NAGCARLAN', '04', '0434', '043417'),
(423, '043418000', 'PAETE', '04', '0434', '043418'),
(424, '043419000', 'PAGSANJAN', '04', '0434', '043419'),
(425, '043420000', 'PAKIL', '04', '0434', '043420'),
(426, '043421000', 'PANGIL', '04', '0434', '043421'),
(427, '043422000', 'PILA', '04', '0434', '043422'),
(428, '043423000', 'RIZAL', '04', '0434', '043423'),
(429, '043424000', 'SAN PABLO CITY', '04', '0434', '043424'),
(430, '043425000', 'CITY OF SAN PEDRO', '04', '0434', '043425'),
(431, '043426000', 'SANTA CRUZ (Capital)', '04', '0434', '043426'),
(432, '043427000', 'SANTA MARIA', '04', '0434', '043427'),
(433, '043428000', 'CITY OF SANTA ROSA', '04', '0434', '043428'),
(434, '043429000', 'SINILOAN', '04', '0434', '043429'),
(435, '043430000', 'VICTORIA', '04', '0434', '043430'),
(436, '045601000', 'AGDANGAN', '04', '0456', '045601'),
(437, '045602000', 'ALABAT', '04', '0456', '045602'),
(438, '045603000', 'ATIMONAN', '04', '0456', '045603'),
(439, '045605000', 'BUENAVISTA', '04', '0456', '045605'),
(440, '045606000', 'BURDEOS', '04', '0456', '045606'),
(441, '045607000', 'CALAUAG', '04', '0456', '045607'),
(442, '045608000', 'CANDELARIA', '04', '0456', '045608'),
(443, '045610000', 'CATANAUAN', '04', '0456', '045610'),
(444, '045615000', 'DOLORES', '04', '0456', '045615'),
(445, '045616000', 'GENERAL LUNA', '04', '0456', '045616'),
(446, '045617000', 'GENERAL NAKAR', '04', '0456', '045617'),
(447, '045618000', 'GUINAYANGAN', '04', '0456', '045618'),
(448, '045619000', 'GUMACA', '04', '0456', '045619'),
(449, '045620000', 'INFANTA', '04', '0456', '045620'),
(450, '045621000', 'JOMALIG', '04', '0456', '045621'),
(451, '045622000', 'LOPEZ', '04', '0456', '045622'),
(452, '045623000', 'LUCBAN', '04', '0456', '045623'),
(453, '045624000', 'LUCENA CITY (Capital)', '04', '0456', '045624'),
(454, '045625000', 'MACALELON', '04', '0456', '045625'),
(455, '045627000', 'MAUBAN', '04', '0456', '045627'),
(456, '045628000', 'MULANAY', '04', '0456', '045628'),
(457, '045629000', 'PADRE BURGOS', '04', '0456', '045629'),
(458, '045630000', 'PAGBILAO', '04', '0456', '045630'),
(459, '045631000', 'PANUKULAN', '04', '0456', '045631'),
(460, '045632000', 'PATNANUNGAN', '04', '0456', '045632'),
(461, '045633000', 'PEREZ', '04', '0456', '045633'),
(462, '045634000', 'PITOGO', '04', '0456', '045634'),
(463, '045635000', 'PLARIDEL', '04', '0456', '045635'),
(464, '045636000', 'POLILLO', '04', '0456', '045636'),
(465, '045637000', 'QUEZON', '04', '0456', '045637'),
(466, '045638000', 'REAL', '04', '0456', '045638'),
(467, '045639000', 'SAMPALOC', '04', '0456', '045639'),
(468, '045640000', 'SAN ANDRES', '04', '0456', '045640'),
(469, '045641000', 'SAN ANTONIO', '04', '0456', '045641'),
(470, '045642000', 'SAN FRANCISCO (AURORA)', '04', '0456', '045642'),
(471, '045644000', 'SAN NARCISO', '04', '0456', '045644'),
(472, '045645000', 'SARIAYA', '04', '0456', '045645'),
(473, '045646000', 'TAGKAWAYAN', '04', '0456', '045646'),
(474, '045647000', 'CITY OF TAYABAS', '04', '0456', '045647'),
(475, '045648000', 'TIAONG', '04', '0456', '045648'),
(476, '045649000', 'UNISAN', '04', '0456', '045649'),
(477, '045801000', 'ANGONO', '04', '0458', '045801'),
(478, '045802000', 'CITY OF ANTIPOLO', '04', '0458', '045802'),
(479, '045803000', 'BARAS', '04', '0458', '045803'),
(480, '045804000', 'BINANGONAN', '04', '0458', '045804'),
(481, '045805000', 'CAINTA', '04', '0458', '045805'),
(482, '045806000', 'CARDONA', '04', '0458', '045806'),
(483, '045807000', 'JALA-JALA', '04', '0458', '045807'),
(484, '045808000', 'RODRIGUEZ (MONTALBAN)', '04', '0458', '045808'),
(485, '045809000', 'MORONG', '04', '0458', '045809'),
(486, '045810000', 'PILILLA', '04', '0458', '045810'),
(487, '045811000', 'SAN MATEO', '04', '0458', '045811'),
(488, '045812000', 'TANAY', '04', '0458', '045812'),
(489, '045813000', 'TAYTAY', '04', '0458', '045813'),
(490, '045814000', 'TERESA', '04', '0458', '045814'),
(491, '174001000', 'BOAC (Capital)', '17', '1740', '174001'),
(492, '174002000', 'BUENAVISTA', '17', '1740', '174002'),
(493, '174003000', 'GASAN', '17', '1740', '174003'),
(494, '174004000', 'MOGPOG', '17', '1740', '174004'),
(495, '174005000', 'SANTA CRUZ', '17', '1740', '174005'),
(496, '174006000', 'TORRIJOS', '17', '1740', '174006'),
(497, '175101000', 'ABRA DE ILOG', '17', '1751', '175101'),
(498, '175102000', 'CALINTAAN', '17', '1751', '175102'),
(499, '175103000', 'LOOC', '17', '1751', '175103'),
(500, '175104000', 'LUBANG', '17', '1751', '175104'),
(501, '175105000', 'MAGSAYSAY', '17', '1751', '175105'),
(502, '175106000', 'MAMBURAO (Capital)', '17', '1751', '175106'),
(503, '175107000', 'PALUAN', '17', '1751', '175107'),
(504, '175108000', 'RIZAL', '17', '1751', '175108'),
(505, '175109000', 'SABLAYAN', '17', '1751', '175109'),
(506, '175110000', 'SAN JOSE', '17', '1751', '175110'),
(507, '175111000', 'SANTA CRUZ', '17', '1751', '175111'),
(508, '175201000', 'BACO', '17', '1752', '175201'),
(509, '175202000', 'BANSUD', '17', '1752', '175202'),
(510, '175203000', 'BONGABONG', '17', '1752', '175203'),
(511, '175204000', 'BULALACAO (SAN PEDRO)', '17', '1752', '175204'),
(512, '175205000', 'CITY OF CALAPAN (Capital)', '17', '1752', '175205'),
(513, '175206000', 'GLORIA', '17', '1752', '175206'),
(514, '175207000', 'MANSALAY', '17', '1752', '175207'),
(515, '175208000', 'NAUJAN', '17', '1752', '175208'),
(516, '175209000', 'PINAMALAYAN', '17', '1752', '175209'),
(517, '175210000', 'POLA', '17', '1752', '175210'),
(518, '175211000', 'PUERTO GALERA', '17', '1752', '175211'),
(519, '175212000', 'ROXAS', '17', '1752', '175212'),
(520, '175213000', 'SAN TEODORO', '17', '1752', '175213'),
(521, '175214000', 'SOCORRO', '17', '1752', '175214'),
(522, '175215000', 'VICTORIA', '17', '1752', '175215'),
(523, '175301000', 'ABORLAN', '17', '1753', '175301'),
(524, '175302000', 'AGUTAYA', '17', '1753', '175302'),
(525, '175303000', 'ARACELI', '17', '1753', '175303'),
(526, '175304000', 'BALABAC', '17', '1753', '175304'),
(527, '175305000', 'BATARAZA', '17', '1753', '175305'),
(528, '175306000', 'BROOKE\'S POINT', '17', '1753', '175306'),
(529, '175307000', 'BUSUANGA', '17', '1753', '175307'),
(530, '175308000', 'CAGAYANCILLO', '17', '1753', '175308'),
(531, '175309000', 'CORON', '17', '1753', '175309'),
(532, '175310000', 'CUYO', '17', '1753', '175310'),
(533, '175311000', 'DUMARAN', '17', '1753', '175311'),
(534, '175312000', 'EL NIDO (BACUIT)', '17', '1753', '175312'),
(535, '175313000', 'LINAPACAN', '17', '1753', '175313'),
(536, '175314000', 'MAGSAYSAY', '17', '1753', '175314'),
(537, '175315000', 'NARRA', '17', '1753', '175315'),
(538, '175316000', 'PUERTO PRINCESA CITY (Capital)', '17', '1753', '175316'),
(539, '175317000', 'QUEZON', '17', '1753', '175317'),
(540, '175318000', 'ROXAS', '17', '1753', '175318'),
(541, '175319000', 'SAN VICENTE', '17', '1753', '175319'),
(542, '175320000', 'TAYTAY', '17', '1753', '175320'),
(543, '175321000', 'KALAYAAN', '17', '1753', '175321'),
(544, '175322000', 'CULION', '17', '1753', '175322'),
(545, '175323000', 'RIZAL (MARCOS)', '17', '1753', '175323'),
(546, '175324000', 'SOFRONIO ESPAÑOLA', '17', '1753', '175324'),
(547, '175901000', 'ALCANTARA', '17', '1759', '175901'),
(548, '175902000', 'BANTON', '17', '1759', '175902'),
(549, '175903000', 'CAJIDIOCAN', '17', '1759', '175903'),
(550, '175904000', 'CALATRAVA', '17', '1759', '175904'),
(551, '175905000', 'CONCEPCION', '17', '1759', '175905'),
(552, '175906000', 'CORCUERA', '17', '1759', '175906'),
(553, '175907000', 'LOOC', '17', '1759', '175907'),
(554, '175908000', 'MAGDIWANG', '17', '1759', '175908'),
(555, '175909000', 'ODIONGAN', '17', '1759', '175909'),
(556, '175910000', 'ROMBLON (Capital)', '17', '1759', '175910'),
(557, '175911000', 'SAN AGUSTIN', '17', '1759', '175911'),
(558, '175912000', 'SAN ANDRES', '17', '1759', '175912'),
(559, '175913000', 'SAN FERNANDO', '17', '1759', '175913'),
(560, '175914000', 'SAN JOSE', '17', '1759', '175914'),
(561, '175915000', 'SANTA FE', '17', '1759', '175915'),
(562, '175916000', 'FERROL', '17', '1759', '175916'),
(563, '175917000', 'SANTA MARIA (IMELDA)', '17', '1759', '175917'),
(564, '050501000', 'BACACAY', '05', '0505', '050501'),
(565, '050502000', 'CAMALIG', '05', '0505', '050502'),
(566, '050503000', 'DARAGA (LOCSIN)', '05', '0505', '050503'),
(567, '050504000', 'GUINOBATAN', '05', '0505', '050504'),
(568, '050505000', 'JOVELLAR', '05', '0505', '050505'),
(569, '050506000', 'LEGAZPI CITY (Capital)', '05', '0505', '050506'),
(570, '050507000', 'LIBON', '05', '0505', '050507'),
(571, '050508000', 'CITY OF LIGAO', '05', '0505', '050508'),
(572, '050509000', 'MALILIPOT', '05', '0505', '050509'),
(573, '050510000', 'MALINAO', '05', '0505', '050510'),
(574, '050511000', 'MANITO', '05', '0505', '050511'),
(575, '050512000', 'OAS', '05', '0505', '050512'),
(576, '050513000', 'PIO DURAN', '05', '0505', '050513'),
(577, '050514000', 'POLANGUI', '05', '0505', '050514'),
(578, '050515000', 'RAPU-RAPU', '05', '0505', '050515'),
(579, '050516000', 'SANTO DOMINGO (LIBOG)', '05', '0505', '050516'),
(580, '050517000', 'CITY OF TABACO', '05', '0505', '050517'),
(581, '050518000', 'TIWI', '05', '0505', '050518'),
(582, '051601000', 'BASUD', '05', '0516', '051601'),
(583, '051602000', 'CAPALONGA', '05', '0516', '051602'),
(584, '051603000', 'DAET (Capital)', '05', '0516', '051603'),
(585, '051604000', 'SAN LORENZO RUIZ (IMELDA)', '05', '0516', '051604'),
(586, '051605000', 'JOSE PANGANIBAN', '05', '0516', '051605'),
(587, '051606000', 'LABO', '05', '0516', '051606'),
(588, '051607000', 'MERCEDES', '05', '0516', '051607'),
(589, '051608000', 'PARACALE', '05', '0516', '051608'),
(590, '051609000', 'SAN VICENTE', '05', '0516', '051609'),
(591, '051610000', 'SANTA ELENA', '05', '0516', '051610'),
(592, '051611000', 'TALISAY', '05', '0516', '051611'),
(593, '051612000', 'VINZONS', '05', '0516', '051612'),
(594, '051701000', 'BAAO', '05', '0517', '051701'),
(595, '051702000', 'BALATAN', '05', '0517', '051702'),
(596, '051703000', 'BATO', '05', '0517', '051703'),
(597, '051704000', 'BOMBON', '05', '0517', '051704'),
(598, '051705000', 'BUHI', '05', '0517', '051705'),
(599, '051706000', 'BULA', '05', '0517', '051706'),
(600, '051707000', 'CABUSAO', '05', '0517', '051707'),
(601, '051708000', 'CALABANGA', '05', '0517', '051708'),
(602, '051709000', 'CAMALIGAN', '05', '0517', '051709'),
(603, '051710000', 'CANAMAN', '05', '0517', '051710'),
(604, '051711000', 'CARAMOAN', '05', '0517', '051711'),
(605, '051712000', 'DEL GALLEGO', '05', '0517', '051712'),
(606, '051713000', 'GAINZA', '05', '0517', '051713'),
(607, '051714000', 'GARCHITORENA', '05', '0517', '051714'),
(608, '051715000', 'GOA', '05', '0517', '051715'),
(609, '051716000', 'IRIGA CITY', '05', '0517', '051716'),
(610, '051717000', 'LAGONOY', '05', '0517', '051717'),
(611, '051718000', 'LIBMANAN', '05', '0517', '051718'),
(612, '051719000', 'LUPI', '05', '0517', '051719'),
(613, '051720000', 'MAGARAO', '05', '0517', '051720'),
(614, '051721000', 'MILAOR', '05', '0517', '051721'),
(615, '051722000', 'MINALABAC', '05', '0517', '051722'),
(616, '051723000', 'NABUA', '05', '0517', '051723'),
(617, '051724000', 'NAGA CITY', '05', '0517', '051724'),
(618, '051725000', 'OCAMPO', '05', '0517', '051725'),
(619, '051726000', 'PAMPLONA', '05', '0517', '051726'),
(620, '051727000', 'PASACAO', '05', '0517', '051727'),
(621, '051728000', 'PILI (Capital)', '05', '0517', '051728'),
(622, '051729000', 'PRESENTACION (PARUBCAN)', '05', '0517', '051729'),
(623, '051730000', 'RAGAY', '05', '0517', '051730'),
(624, '051731000', 'SAGÑAY', '05', '0517', '051731'),
(625, '051732000', 'SAN FERNANDO', '05', '0517', '051732'),
(626, '051733000', 'SAN JOSE', '05', '0517', '051733'),
(627, '051734000', 'SIPOCOT', '05', '0517', '051734'),
(628, '051735000', 'SIRUMA', '05', '0517', '051735'),
(629, '051736000', 'TIGAON', '05', '0517', '051736'),
(630, '051737000', 'TINAMBAC', '05', '0517', '051737'),
(631, '052001000', 'BAGAMANOC', '05', '0520', '052001'),
(632, '052002000', 'BARAS', '05', '0520', '052002'),
(633, '052003000', 'BATO', '05', '0520', '052003'),
(634, '052004000', 'CARAMORAN', '05', '0520', '052004'),
(635, '052005000', 'GIGMOTO', '05', '0520', '052005'),
(636, '052006000', 'PANDAN', '05', '0520', '052006'),
(637, '052007000', 'PANGANIBAN (PAYO)', '05', '0520', '052007'),
(638, '052008000', 'SAN ANDRES (CALOLBON)', '05', '0520', '052008'),
(639, '052009000', 'SAN MIGUEL', '05', '0520', '052009'),
(640, '052010000', 'VIGA', '05', '0520', '052010'),
(641, '052011000', 'VIRAC (Capital)', '05', '0520', '052011'),
(642, '054101000', 'AROROY', '05', '0541', '054101'),
(643, '054102000', 'BALENO', '05', '0541', '054102'),
(644, '054103000', 'BALUD', '05', '0541', '054103'),
(645, '054104000', 'BATUAN', '05', '0541', '054104'),
(646, '054105000', 'CATAINGAN', '05', '0541', '054105'),
(647, '054106000', 'CAWAYAN', '05', '0541', '054106'),
(648, '054107000', 'CLAVERIA', '05', '0541', '054107'),
(649, '054108000', 'DIMASALANG', '05', '0541', '054108'),
(650, '054109000', 'ESPERANZA', '05', '0541', '054109'),
(651, '054110000', 'MANDAON', '05', '0541', '054110'),
(652, '054111000', 'CITY OF MASBATE (Capital)', '05', '0541', '054111'),
(653, '054112000', 'MILAGROS', '05', '0541', '054112'),
(654, '054113000', 'MOBO', '05', '0541', '054113'),
(655, '054114000', 'MONREAL', '05', '0541', '054114'),
(656, '054115000', 'PALANAS', '05', '0541', '054115'),
(657, '054116000', 'PIO V. CORPUZ (LIMBUHAN)', '05', '0541', '054116'),
(658, '054117000', 'PLACER', '05', '0541', '054117'),
(659, '054118000', 'SAN FERNANDO', '05', '0541', '054118'),
(660, '054119000', 'SAN JACINTO', '05', '0541', '054119'),
(661, '054120000', 'SAN PASCUAL', '05', '0541', '054120'),
(662, '054121000', 'USON', '05', '0541', '054121'),
(663, '056202000', 'BARCELONA', '05', '0562', '056202'),
(664, '056203000', 'BULAN', '05', '0562', '056203'),
(665, '056204000', 'BULUSAN', '05', '0562', '056204'),
(666, '056205000', 'CASIGURAN', '05', '0562', '056205'),
(667, '056206000', 'CASTILLA', '05', '0562', '056206'),
(668, '056207000', 'DONSOL', '05', '0562', '056207'),
(669, '056208000', 'GUBAT', '05', '0562', '056208'),
(670, '056209000', 'IROSIN', '05', '0562', '056209'),
(671, '056210000', 'JUBAN', '05', '0562', '056210'),
(672, '056211000', 'MAGALLANES', '05', '0562', '056211'),
(673, '056212000', 'MATNOG', '05', '0562', '056212'),
(674, '056213000', 'PILAR', '05', '0562', '056213'),
(675, '056214000', 'PRIETO DIAZ', '05', '0562', '056214'),
(676, '056215000', 'SANTA MAGDALENA', '05', '0562', '056215'),
(677, '056216000', 'CITY OF SORSOGON (Capital)', '05', '0562', '056216'),
(678, '060401000', 'ALTAVAS', '06', '0604', '060401'),
(679, '060402000', 'BALETE', '06', '0604', '060402'),
(680, '060403000', 'BANGA', '06', '0604', '060403'),
(681, '060404000', 'BATAN', '06', '0604', '060404'),
(682, '060405000', 'BURUANGA', '06', '0604', '060405'),
(683, '060406000', 'IBAJAY', '06', '0604', '060406'),
(684, '060407000', 'KALIBO (Capital)', '06', '0604', '060407'),
(685, '060408000', 'LEZO', '06', '0604', '060408'),
(686, '060409000', 'LIBACAO', '06', '0604', '060409'),
(687, '060410000', 'MADALAG', '06', '0604', '060410'),
(688, '060411000', 'MAKATO', '06', '0604', '060411'),
(689, '060412000', 'MALAY', '06', '0604', '060412'),
(690, '060413000', 'MALINAO', '06', '0604', '060413'),
(691, '060414000', 'NABAS', '06', '0604', '060414'),
(692, '060415000', 'NEW WASHINGTON', '06', '0604', '060415'),
(693, '060416000', 'NUMANCIA', '06', '0604', '060416'),
(694, '060417000', 'TANGALAN', '06', '0604', '060417'),
(695, '060601000', 'ANINI-Y', '06', '0606', '060601'),
(696, '060602000', 'BARBAZA', '06', '0606', '060602'),
(697, '060603000', 'BELISON', '06', '0606', '060603'),
(698, '060604000', 'BUGASONG', '06', '0606', '060604'),
(699, '060605000', 'CALUYA', '06', '0606', '060605'),
(700, '060606000', 'CULASI', '06', '0606', '060606'),
(701, '060607000', 'TOBIAS FORNIER (DAO)', '06', '0606', '060607'),
(702, '060608000', 'HAMTIC', '06', '0606', '060608'),
(703, '060609000', 'LAUA-AN', '06', '0606', '060609'),
(704, '060610000', 'LIBERTAD', '06', '0606', '060610'),
(705, '060611000', 'PANDAN', '06', '0606', '060611'),
(706, '060612000', 'PATNONGON', '06', '0606', '060612'),
(707, '060613000', 'SAN JOSE (Capital)', '06', '0606', '060613'),
(708, '060614000', 'SAN REMIGIO', '06', '0606', '060614'),
(709, '060615000', 'SEBASTE', '06', '0606', '060615'),
(710, '060616000', 'SIBALOM', '06', '0606', '060616'),
(711, '060617000', 'TIBIAO', '06', '0606', '060617'),
(712, '060618000', 'VALDERRAMA', '06', '0606', '060618'),
(713, '061901000', 'CUARTERO', '06', '0619', '061901'),
(714, '061902000', 'DAO', '06', '0619', '061902'),
(715, '061903000', 'DUMALAG', '06', '0619', '061903'),
(716, '061904000', 'DUMARAO', '06', '0619', '061904'),
(717, '061905000', 'IVISAN', '06', '0619', '061905'),
(718, '061906000', 'JAMINDAN', '06', '0619', '061906'),
(719, '061907000', 'MA-AYON', '06', '0619', '061907'),
(720, '061908000', 'MAMBUSAO', '06', '0619', '061908'),
(721, '061909000', 'PANAY', '06', '0619', '061909'),
(722, '061910000', 'PANITAN', '06', '0619', '061910'),
(723, '061911000', 'PILAR', '06', '0619', '061911'),
(724, '061912000', 'PONTEVEDRA', '06', '0619', '061912'),
(725, '061913000', 'PRESIDENT ROXAS', '06', '0619', '061913'),
(726, '061914000', 'ROXAS CITY (Capital)', '06', '0619', '061914'),
(727, '061915000', 'SAPI-AN', '06', '0619', '061915'),
(728, '061916000', 'SIGMA', '06', '0619', '061916'),
(729, '061917000', 'TAPAZ', '06', '0619', '061917'),
(730, '063001000', 'AJUY', '06', '0630', '063001'),
(731, '063002000', 'ALIMODIAN', '06', '0630', '063002'),
(732, '063003000', 'ANILAO', '06', '0630', '063003'),
(733, '063004000', 'BADIANGAN', '06', '0630', '063004'),
(734, '063005000', 'BALASAN', '06', '0630', '063005'),
(735, '063006000', 'BANATE', '06', '0630', '063006'),
(736, '063007000', 'BAROTAC NUEVO', '06', '0630', '063007'),
(737, '063008000', 'BAROTAC VIEJO', '06', '0630', '063008'),
(738, '063009000', 'BATAD', '06', '0630', '063009'),
(739, '063010000', 'BINGAWAN', '06', '0630', '063010'),
(740, '063012000', 'CABATUAN', '06', '0630', '063012'),
(741, '063013000', 'CALINOG', '06', '0630', '063013'),
(742, '063014000', 'CARLES', '06', '0630', '063014'),
(743, '063015000', 'CONCEPCION', '06', '0630', '063015'),
(744, '063016000', 'DINGLE', '06', '0630', '063016'),
(745, '063017000', 'DUEÑAS', '06', '0630', '063017'),
(746, '063018000', 'DUMANGAS', '06', '0630', '063018'),
(747, '063019000', 'ESTANCIA', '06', '0630', '063019'),
(748, '063020000', 'GUIMBAL', '06', '0630', '063020'),
(749, '063021000', 'IGBARAS', '06', '0630', '063021'),
(750, '063022000', 'ILOILO CITY (Capital)', '06', '0630', '063022'),
(751, '063023000', 'JANIUAY', '06', '0630', '063023'),
(752, '063025000', 'LAMBUNAO', '06', '0630', '063025'),
(753, '063026000', 'LEGANES', '06', '0630', '063026'),
(754, '063027000', 'LEMERY', '06', '0630', '063027'),
(755, '063028000', 'LEON', '06', '0630', '063028'),
(756, '063029000', 'MAASIN', '06', '0630', '063029'),
(757, '063030000', 'MIAGAO', '06', '0630', '063030'),
(758, '063031000', 'MINA', '06', '0630', '063031'),
(759, '063032000', 'NEW LUCENA', '06', '0630', '063032'),
(760, '063034000', 'OTON', '06', '0630', '063034'),
(761, '063035000', 'CITY OF PASSI', '06', '0630', '063035'),
(762, '063036000', 'PAVIA', '06', '0630', '063036'),
(763, '063037000', 'POTOTAN', '06', '0630', '063037'),
(764, '063038000', 'SAN DIONISIO', '06', '0630', '063038'),
(765, '063039000', 'SAN ENRIQUE', '06', '0630', '063039'),
(766, '063040000', 'SAN JOAQUIN', '06', '0630', '063040'),
(767, '063041000', 'SAN MIGUEL', '06', '0630', '063041'),
(768, '063042000', 'SAN RAFAEL', '06', '0630', '063042'),
(769, '063043000', 'SANTA BARBARA', '06', '0630', '063043'),
(770, '063044000', 'SARA', '06', '0630', '063044'),
(771, '063045000', 'TIGBAUAN', '06', '0630', '063045'),
(772, '063046000', 'TUBUNGAN', '06', '0630', '063046'),
(773, '063047000', 'ZARRAGA', '06', '0630', '063047'),
(774, '064501000', 'BACOLOD CITY (Capital)', '06', '0645', '064501'),
(775, '064502000', 'BAGO CITY', '06', '0645', '064502'),
(776, '064503000', 'BINALBAGAN', '06', '0645', '064503'),
(777, '064504000', 'CADIZ CITY', '06', '0645', '064504'),
(778, '064505000', 'CALATRAVA', '06', '0645', '064505'),
(779, '064506000', 'CANDONI', '06', '0645', '064506'),
(780, '064507000', 'CAUAYAN', '06', '0645', '064507'),
(781, '064508000', 'ENRIQUE B. MAGALONA (SARAVIA)', '06', '0645', '064508'),
(782, '064509000', 'CITY OF ESCALANTE', '06', '0645', '064509'),
(783, '064510000', 'CITY OF HIMAMAYLAN', '06', '0645', '064510'),
(784, '064511000', 'HINIGARAN', '06', '0645', '064511'),
(785, '064512000', 'HINOBA-AN (ASIA)', '06', '0645', '064512'),
(786, '064513000', 'ILOG', '06', '0645', '064513'),
(787, '064514000', 'ISABELA', '06', '0645', '064514'),
(788, '064515000', 'CITY OF KABANKALAN', '06', '0645', '064515'),
(789, '064516000', 'LA CARLOTA CITY', '06', '0645', '064516'),
(790, '064517000', 'LA CASTELLANA', '06', '0645', '064517'),
(791, '064518000', 'MANAPLA', '06', '0645', '064518'),
(792, '064519000', 'MOISES PADILLA (MAGALLON)', '06', '0645', '064519'),
(793, '064520000', 'MURCIA', '06', '0645', '064520'),
(794, '064521000', 'PONTEVEDRA', '06', '0645', '064521'),
(795, '064522000', 'PULUPANDAN', '06', '0645', '064522'),
(796, '064523000', 'SAGAY CITY', '06', '0645', '064523'),
(797, '064524000', 'SAN CARLOS CITY', '06', '0645', '064524'),
(798, '064525000', 'SAN ENRIQUE', '06', '0645', '064525'),
(799, '064526000', 'SILAY CITY', '06', '0645', '064526'),
(800, '064527000', 'CITY OF SIPALAY', '06', '0645', '064527'),
(801, '064528000', 'CITY OF TALISAY', '06', '0645', '064528'),
(802, '064529000', 'TOBOSO', '06', '0645', '064529'),
(803, '064530000', 'VALLADOLID', '06', '0645', '064530'),
(804, '064531000', 'CITY OF VICTORIAS', '06', '0645', '064531'),
(805, '064532000', 'SALVADOR BENEDICTO', '06', '0645', '064532'),
(806, '067901000', 'BUENAVISTA', '06', '0679', '067901'),
(807, '067902000', 'JORDAN (Capital)', '06', '0679', '067902'),
(808, '067903000', 'NUEVA VALENCIA', '06', '0679', '067903'),
(809, '067904000', 'SAN LORENZO', '06', '0679', '067904'),
(810, '067905000', 'SIBUNAG', '06', '0679', '067905'),
(811, '071201000', 'ALBURQUERQUE', '07', '0712', '071201'),
(812, '071202000', 'ALICIA', '07', '0712', '071202'),
(813, '071203000', 'ANDA', '07', '0712', '071203'),
(814, '071204000', 'ANTEQUERA', '07', '0712', '071204'),
(815, '071205000', 'BACLAYON', '07', '0712', '071205'),
(816, '071206000', 'BALILIHAN', '07', '0712', '071206'),
(817, '071207000', 'BATUAN', '07', '0712', '071207'),
(818, '071208000', 'BILAR', '07', '0712', '071208'),
(819, '071209000', 'BUENAVISTA', '07', '0712', '071209'),
(820, '071210000', 'CALAPE', '07', '0712', '071210'),
(821, '071211000', 'CANDIJAY', '07', '0712', '071211'),
(822, '071212000', 'CARMEN', '07', '0712', '071212'),
(823, '071213000', 'CATIGBIAN', '07', '0712', '071213'),
(824, '071214000', 'CLARIN', '07', '0712', '071214'),
(825, '071215000', 'CORELLA', '07', '0712', '071215'),
(826, '071216000', 'CORTES', '07', '0712', '071216'),
(827, '071217000', 'DAGOHOY', '07', '0712', '071217'),
(828, '071218000', 'DANAO', '07', '0712', '071218'),
(829, '071219000', 'DAUIS', '07', '0712', '071219'),
(830, '071220000', 'DIMIAO', '07', '0712', '071220'),
(831, '071221000', 'DUERO', '07', '0712', '071221'),
(832, '071222000', 'GARCIA HERNANDEZ', '07', '0712', '071222'),
(833, '071223000', 'GUINDULMAN', '07', '0712', '071223'),
(834, '071224000', 'INABANGA', '07', '0712', '071224'),
(835, '071225000', 'JAGNA', '07', '0712', '071225'),
(836, '071226000', 'JETAFE', '07', '0712', '071226'),
(837, '071227000', 'LILA', '07', '0712', '071227'),
(838, '071228000', 'LOAY', '07', '0712', '071228'),
(839, '071229000', 'LOBOC', '07', '0712', '071229'),
(840, '071230000', 'LOON', '07', '0712', '071230'),
(841, '071231000', 'MABINI', '07', '0712', '071231'),
(842, '071232000', 'MARIBOJOC', '07', '0712', '071232'),
(843, '071233000', 'PANGLAO', '07', '0712', '071233'),
(844, '071234000', 'PILAR', '07', '0712', '071234'),
(845, '071235000', 'PRES. CARLOS P. GARCIA (PITOGO)', '07', '0712', '071235'),
(846, '071236000', 'SAGBAYAN (BORJA)', '07', '0712', '071236'),
(847, '071237000', 'SAN ISIDRO', '07', '0712', '071237'),
(848, '071238000', 'SAN MIGUEL', '07', '0712', '071238'),
(849, '071239000', 'SEVILLA', '07', '0712', '071239'),
(850, '071240000', 'SIERRA BULLONES', '07', '0712', '071240'),
(851, '071241000', 'SIKATUNA', '07', '0712', '071241'),
(852, '071242000', 'TAGBILARAN CITY (Capital)', '07', '0712', '071242'),
(853, '071243000', 'TALIBON', '07', '0712', '071243'),
(854, '071244000', 'TRINIDAD', '07', '0712', '071244'),
(855, '071245000', 'TUBIGON', '07', '0712', '071245'),
(856, '071246000', 'UBAY', '07', '0712', '071246'),
(857, '071247000', 'VALENCIA', '07', '0712', '071247'),
(858, '071248000', 'BIEN UNIDO', '07', '0712', '071248'),
(859, '072201000', 'ALCANTARA', '07', '0722', '072201'),
(860, '072202000', 'ALCOY', '07', '0722', '072202'),
(861, '072203000', 'ALEGRIA', '07', '0722', '072203'),
(862, '072204000', 'ALOGUINSAN', '07', '0722', '072204'),
(863, '072205000', 'ARGAO', '07', '0722', '072205'),
(864, '072206000', 'ASTURIAS', '07', '0722', '072206'),
(865, '072207000', 'BADIAN', '07', '0722', '072207'),
(866, '072208000', 'BALAMBAN', '07', '0722', '072208'),
(867, '072209000', 'BANTAYAN', '07', '0722', '072209'),
(868, '072210000', 'BARILI', '07', '0722', '072210'),
(869, '072211000', 'CITY OF BOGO', '07', '0722', '072211'),
(870, '072212000', 'BOLJOON', '07', '0722', '072212'),
(871, '072213000', 'BORBON', '07', '0722', '072213'),
(872, '072214000', 'CITY OF CARCAR', '07', '0722', '072214'),
(873, '072215000', 'CARMEN', '07', '0722', '072215'),
(874, '072216000', 'CATMON', '07', '0722', '072216'),
(875, '072217000', 'CEBU CITY (Capital)', '07', '0722', '072217'),
(876, '072218000', 'COMPOSTELA', '07', '0722', '072218'),
(877, '072219000', 'CONSOLACION', '07', '0722', '072219'),
(878, '072220000', 'CORDOVA', '07', '0722', '072220'),
(879, '072221000', 'DAANBANTAYAN', '07', '0722', '072221'),
(880, '072222000', 'DALAGUETE', '07', '0722', '072222'),
(881, '072223000', 'DANAO CITY', '07', '0722', '072223'),
(882, '072224000', 'DUMANJUG', '07', '0722', '072224'),
(883, '072225000', 'GINATILAN', '07', '0722', '072225'),
(884, '072226000', 'LAPU-LAPU CITY (OPON)', '07', '0722', '072226'),
(885, '072227000', 'LILOAN', '07', '0722', '072227'),
(886, '072228000', 'MADRIDEJOS', '07', '0722', '072228'),
(887, '072229000', 'MALABUYOC', '07', '0722', '072229'),
(888, '072230000', 'MANDAUE CITY', '07', '0722', '072230'),
(889, '072231000', 'MEDELLIN', '07', '0722', '072231'),
(890, '072232000', 'MINGLANILLA', '07', '0722', '072232'),
(891, '072233000', 'MOALBOAL', '07', '0722', '072233'),
(892, '072234000', 'CITY OF NAGA', '07', '0722', '072234'),
(893, '072235000', 'OSLOB', '07', '0722', '072235'),
(894, '072236000', 'PILAR', '07', '0722', '072236'),
(895, '072237000', 'PINAMUNGAHAN', '07', '0722', '072237'),
(896, '072238000', 'PORO', '07', '0722', '072238'),
(897, '072239000', 'RONDA', '07', '0722', '072239'),
(898, '072240000', 'SAMBOAN', '07', '0722', '072240'),
(899, '072241000', 'SAN FERNANDO', '07', '0722', '072241'),
(900, '072242000', 'SAN FRANCISCO', '07', '0722', '072242'),
(901, '072243000', 'SAN REMIGIO', '07', '0722', '072243'),
(902, '072244000', 'SANTA FE', '07', '0722', '072244'),
(903, '072245000', 'SANTANDER', '07', '0722', '072245'),
(904, '072246000', 'SIBONGA', '07', '0722', '072246'),
(905, '072247000', 'SOGOD', '07', '0722', '072247'),
(906, '072248000', 'TABOGON', '07', '0722', '072248');
INSERT INTO `ref_citymun` (`citymun_ID`, `citymun_psgcCode`, `citymun_Name`, `region_Code`, `province_Code`, `citymun_Code`) VALUES
(907, '072249000', 'TABUELAN', '07', '0722', '072249'),
(908, '072250000', 'CITY OF TALISAY', '07', '0722', '072250'),
(909, '072251000', 'TOLEDO CITY', '07', '0722', '072251'),
(910, '072252000', 'TUBURAN', '07', '0722', '072252'),
(911, '072253000', 'TUDELA', '07', '0722', '072253'),
(912, '074601000', 'AMLAN (AYUQUITAN)', '07', '0746', '074601'),
(913, '074602000', 'AYUNGON', '07', '0746', '074602'),
(914, '074603000', 'BACONG', '07', '0746', '074603'),
(915, '074604000', 'BAIS CITY', '07', '0746', '074604'),
(916, '074605000', 'BASAY', '07', '0746', '074605'),
(917, '074606000', 'CITY OF BAYAWAN (TULONG)', '07', '0746', '074606'),
(918, '074607000', 'BINDOY (PAYABON)', '07', '0746', '074607'),
(919, '074608000', 'CANLAON CITY', '07', '0746', '074608'),
(920, '074609000', 'DAUIN', '07', '0746', '074609'),
(921, '074610000', 'DUMAGUETE CITY (Capital)', '07', '0746', '074610'),
(922, '074611000', 'CITY OF GUIHULNGAN', '07', '0746', '074611'),
(923, '074612000', 'JIMALALUD', '07', '0746', '074612'),
(924, '074613000', 'LA LIBERTAD', '07', '0746', '074613'),
(925, '074614000', 'MABINAY', '07', '0746', '074614'),
(926, '074615000', 'MANJUYOD', '07', '0746', '074615'),
(927, '074616000', 'PAMPLONA', '07', '0746', '074616'),
(928, '074617000', 'SAN JOSE', '07', '0746', '074617'),
(929, '074618000', 'SANTA CATALINA', '07', '0746', '074618'),
(930, '074619000', 'SIATON', '07', '0746', '074619'),
(931, '074620000', 'SIBULAN', '07', '0746', '074620'),
(932, '074621000', 'CITY OF TANJAY', '07', '0746', '074621'),
(933, '074622000', 'TAYASAN', '07', '0746', '074622'),
(934, '074623000', 'VALENCIA (LUZURRIAGA)', '07', '0746', '074623'),
(935, '074624000', 'VALLEHERMOSO', '07', '0746', '074624'),
(936, '074625000', 'ZAMBOANGUITA', '07', '0746', '074625'),
(937, '076101000', 'ENRIQUE VILLANUEVA', '07', '0761', '076101'),
(938, '076102000', 'LARENA', '07', '0761', '076102'),
(939, '076103000', 'LAZI', '07', '0761', '076103'),
(940, '076104000', 'MARIA', '07', '0761', '076104'),
(941, '076105000', 'SAN JUAN', '07', '0761', '076105'),
(942, '076106000', 'SIQUIJOR (Capital)', '07', '0761', '076106'),
(943, '082601000', 'ARTECHE', '08', '0826', '082601'),
(944, '082602000', 'BALANGIGA', '08', '0826', '082602'),
(945, '082603000', 'BALANGKAYAN', '08', '0826', '082603'),
(946, '082604000', 'CITY OF BORONGAN (Capital)', '08', '0826', '082604'),
(947, '082605000', 'CAN-AVID', '08', '0826', '082605'),
(948, '082606000', 'DOLORES', '08', '0826', '082606'),
(949, '082607000', 'GENERAL MACARTHUR', '08', '0826', '082607'),
(950, '082608000', 'GIPORLOS', '08', '0826', '082608'),
(951, '082609000', 'GUIUAN', '08', '0826', '082609'),
(952, '082610000', 'HERNANI', '08', '0826', '082610'),
(953, '082611000', 'JIPAPAD', '08', '0826', '082611'),
(954, '082612000', 'LAWAAN', '08', '0826', '082612'),
(955, '082613000', 'LLORENTE', '08', '0826', '082613'),
(956, '082614000', 'MASLOG', '08', '0826', '082614'),
(957, '082615000', 'MAYDOLONG', '08', '0826', '082615'),
(958, '082616000', 'MERCEDES', '08', '0826', '082616'),
(959, '082617000', 'ORAS', '08', '0826', '082617'),
(960, '082618000', 'QUINAPONDAN', '08', '0826', '082618'),
(961, '082619000', 'SALCEDO', '08', '0826', '082619'),
(962, '082620000', 'SAN JULIAN', '08', '0826', '082620'),
(963, '082621000', 'SAN POLICARPO', '08', '0826', '082621'),
(964, '082622000', 'SULAT', '08', '0826', '082622'),
(965, '082623000', 'TAFT', '08', '0826', '082623'),
(966, '083701000', 'ABUYOG', '08', '0837', '083701'),
(967, '083702000', 'ALANGALANG', '08', '0837', '083702'),
(968, '083703000', 'ALBUERA', '08', '0837', '083703'),
(969, '083705000', 'BABATNGON', '08', '0837', '083705'),
(970, '083706000', 'BARUGO', '08', '0837', '083706'),
(971, '083707000', 'BATO', '08', '0837', '083707'),
(972, '083708000', 'CITY OF BAYBAY', '08', '0837', '083708'),
(973, '083710000', 'BURAUEN', '08', '0837', '083710'),
(974, '083713000', 'CALUBIAN', '08', '0837', '083713'),
(975, '083714000', 'CAPOOCAN', '08', '0837', '083714'),
(976, '083715000', 'CARIGARA', '08', '0837', '083715'),
(977, '083717000', 'DAGAMI', '08', '0837', '083717'),
(978, '083718000', 'DULAG', '08', '0837', '083718'),
(979, '083719000', 'HILONGOS', '08', '0837', '083719'),
(980, '083720000', 'HINDANG', '08', '0837', '083720'),
(981, '083721000', 'INOPACAN', '08', '0837', '083721'),
(982, '083722000', 'ISABEL', '08', '0837', '083722'),
(983, '083723000', 'JARO', '08', '0837', '083723'),
(984, '083724000', 'JAVIER (BUGHO)', '08', '0837', '083724'),
(985, '083725000', 'JULITA', '08', '0837', '083725'),
(986, '083726000', 'KANANGA', '08', '0837', '083726'),
(987, '083728000', 'LA PAZ', '08', '0837', '083728'),
(988, '083729000', 'LEYTE', '08', '0837', '083729'),
(989, '083730000', 'MACARTHUR', '08', '0837', '083730'),
(990, '083731000', 'MAHAPLAG', '08', '0837', '083731'),
(991, '083733000', 'MATAG-OB', '08', '0837', '083733'),
(992, '083734000', 'MATALOM', '08', '0837', '083734'),
(993, '083735000', 'MAYORGA', '08', '0837', '083735'),
(994, '083736000', 'MERIDA', '08', '0837', '083736'),
(995, '083738000', 'ORMOC CITY', '08', '0837', '083738'),
(996, '083739000', 'PALO', '08', '0837', '083739'),
(997, '083740000', 'PALOMPON', '08', '0837', '083740'),
(998, '083741000', 'PASTRANA', '08', '0837', '083741'),
(999, '083742000', 'SAN ISIDRO', '08', '0837', '083742'),
(1000, '083743000', 'SAN MIGUEL', '08', '0837', '083743'),
(1001, '083744000', 'SANTA FE', '08', '0837', '083744'),
(1002, '083745000', 'TABANGO', '08', '0837', '083745'),
(1003, '083746000', 'TABONTABON', '08', '0837', '083746'),
(1004, '083747000', 'TACLOBAN CITY (Capital)', '08', '0837', '083747'),
(1005, '083748000', 'TANAUAN', '08', '0837', '083748'),
(1006, '083749000', 'TOLOSA', '08', '0837', '083749'),
(1007, '083750000', 'TUNGA', '08', '0837', '083750'),
(1008, '083751000', 'VILLABA', '08', '0837', '083751'),
(1009, '084801000', 'ALLEN', '08', '0848', '084801'),
(1010, '084802000', 'BIRI', '08', '0848', '084802'),
(1011, '084803000', 'BOBON', '08', '0848', '084803'),
(1012, '084804000', 'CAPUL', '08', '0848', '084804'),
(1013, '084805000', 'CATARMAN (Capital)', '08', '0848', '084805'),
(1014, '084806000', 'CATUBIG', '08', '0848', '084806'),
(1015, '084807000', 'GAMAY', '08', '0848', '084807'),
(1016, '084808000', 'LAOANG', '08', '0848', '084808'),
(1017, '084809000', 'LAPINIG', '08', '0848', '084809'),
(1018, '084810000', 'LAS NAVAS', '08', '0848', '084810'),
(1019, '084811000', 'LAVEZARES', '08', '0848', '084811'),
(1020, '084812000', 'MAPANAS', '08', '0848', '084812'),
(1021, '084813000', 'MONDRAGON', '08', '0848', '084813'),
(1022, '084814000', 'PALAPAG', '08', '0848', '084814'),
(1023, '084815000', 'PAMBUJAN', '08', '0848', '084815'),
(1024, '084816000', 'ROSARIO', '08', '0848', '084816'),
(1025, '084817000', 'SAN ANTONIO', '08', '0848', '084817'),
(1026, '084818000', 'SAN ISIDRO', '08', '0848', '084818'),
(1027, '084819000', 'SAN JOSE', '08', '0848', '084819'),
(1028, '084820000', 'SAN ROQUE', '08', '0848', '084820'),
(1029, '084821000', 'SAN VICENTE', '08', '0848', '084821'),
(1030, '084822000', 'SILVINO LOBOS', '08', '0848', '084822'),
(1031, '084823000', 'VICTORIA', '08', '0848', '084823'),
(1032, '084824000', 'LOPE DE VEGA', '08', '0848', '084824'),
(1033, '086001000', 'ALMAGRO', '08', '0860', '086001'),
(1034, '086002000', 'BASEY', '08', '0860', '086002'),
(1035, '086003000', 'CALBAYOG CITY', '08', '0860', '086003'),
(1036, '086004000', 'CALBIGA', '08', '0860', '086004'),
(1037, '086005000', 'CITY OF CATBALOGAN (Capital)', '08', '0860', '086005'),
(1038, '086006000', 'DARAM', '08', '0860', '086006'),
(1039, '086007000', 'GANDARA', '08', '0860', '086007'),
(1040, '086008000', 'HINABANGAN', '08', '0860', '086008'),
(1041, '086009000', 'JIABONG', '08', '0860', '086009'),
(1042, '086010000', 'MARABUT', '08', '0860', '086010'),
(1043, '086011000', 'MATUGUINAO', '08', '0860', '086011'),
(1044, '086012000', 'MOTIONG', '08', '0860', '086012'),
(1045, '086013000', 'PINABACDAO', '08', '0860', '086013'),
(1046, '086014000', 'SAN JOSE DE BUAN', '08', '0860', '086014'),
(1047, '086015000', 'SAN SEBASTIAN', '08', '0860', '086015'),
(1048, '086016000', 'SANTA MARGARITA', '08', '0860', '086016'),
(1049, '086017000', 'SANTA RITA', '08', '0860', '086017'),
(1050, '086018000', 'SANTO NIÑO', '08', '0860', '086018'),
(1051, '086019000', 'TALALORA', '08', '0860', '086019'),
(1052, '086020000', 'TARANGNAN', '08', '0860', '086020'),
(1053, '086021000', 'VILLAREAL', '08', '0860', '086021'),
(1054, '086022000', 'PARANAS (WRIGHT)', '08', '0860', '086022'),
(1055, '086023000', 'ZUMARRAGA', '08', '0860', '086023'),
(1056, '086024000', 'TAGAPUL-AN', '08', '0860', '086024'),
(1057, '086025000', 'SAN JORGE', '08', '0860', '086025'),
(1058, '086026000', 'PAGSANGHAN', '08', '0860', '086026'),
(1059, '086401000', 'ANAHAWAN', '08', '0864', '086401'),
(1060, '086402000', 'BONTOC', '08', '0864', '086402'),
(1061, '086403000', 'HINUNANGAN', '08', '0864', '086403'),
(1062, '086404000', 'HINUNDAYAN', '08', '0864', '086404'),
(1063, '086405000', 'LIBAGON', '08', '0864', '086405'),
(1064, '086406000', 'LILOAN', '08', '0864', '086406'),
(1065, '086407000', 'CITY OF MAASIN (Capital)', '08', '0864', '086407'),
(1066, '086408000', 'MACROHON', '08', '0864', '086408'),
(1067, '086409000', 'MALITBOG', '08', '0864', '086409'),
(1068, '086410000', 'PADRE BURGOS', '08', '0864', '086410'),
(1069, '086411000', 'PINTUYAN', '08', '0864', '086411'),
(1070, '086412000', 'SAINT BERNARD', '08', '0864', '086412'),
(1071, '086413000', 'SAN FRANCISCO', '08', '0864', '086413'),
(1072, '086414000', 'SAN JUAN (CABALIAN)', '08', '0864', '086414'),
(1073, '086415000', 'SAN RICARDO', '08', '0864', '086415'),
(1074, '086416000', 'SILAGO', '08', '0864', '086416'),
(1075, '086417000', 'SOGOD', '08', '0864', '086417'),
(1076, '086418000', 'TOMAS OPPUS', '08', '0864', '086418'),
(1077, '086419000', 'LIMASAWA', '08', '0864', '086419'),
(1078, '087801000', 'ALMERIA', '08', '0878', '087801'),
(1079, '087802000', 'BILIRAN', '08', '0878', '087802'),
(1080, '087803000', 'CABUCGAYAN', '08', '0878', '087803'),
(1081, '087804000', 'CAIBIRAN', '08', '0878', '087804'),
(1082, '087805000', 'CULABA', '08', '0878', '087805'),
(1083, '087806000', 'KAWAYAN', '08', '0878', '087806'),
(1084, '087807000', 'MARIPIPI', '08', '0878', '087807'),
(1085, '087808000', 'NAVAL (Capital)', '08', '0878', '087808'),
(1086, '097201000', 'DAPITAN CITY', '09', '0972', '097201'),
(1087, '097202000', 'DIPOLOG CITY (Capital)', '09', '0972', '097202'),
(1088, '097203000', 'KATIPUNAN', '09', '0972', '097203'),
(1089, '097204000', 'LA LIBERTAD', '09', '0972', '097204'),
(1090, '097205000', 'LABASON', '09', '0972', '097205'),
(1091, '097206000', 'LILOY', '09', '0972', '097206'),
(1092, '097207000', 'MANUKAN', '09', '0972', '097207'),
(1093, '097208000', 'MUTIA', '09', '0972', '097208'),
(1094, '097209000', 'PIÑAN (NEW PIÑAN)', '09', '0972', '097209'),
(1095, '097210000', 'POLANCO', '09', '0972', '097210'),
(1096, '097211000', 'PRES. MANUEL A. ROXAS', '09', '0972', '097211'),
(1097, '097212000', 'RIZAL', '09', '0972', '097212'),
(1098, '097213000', 'SALUG', '09', '0972', '097213'),
(1099, '097214000', 'SERGIO OSMEÑA SR.', '09', '0972', '097214'),
(1100, '097215000', 'SIAYAN', '09', '0972', '097215'),
(1101, '097216000', 'SIBUCO', '09', '0972', '097216'),
(1102, '097217000', 'SIBUTAD', '09', '0972', '097217'),
(1103, '097218000', 'SINDANGAN', '09', '0972', '097218'),
(1104, '097219000', 'SIOCON', '09', '0972', '097219'),
(1105, '097220000', 'SIRAWAI', '09', '0972', '097220'),
(1106, '097221000', 'TAMPILISAN', '09', '0972', '097221'),
(1107, '097222000', 'JOSE DALMAN (PONOT)', '09', '0972', '097222'),
(1108, '097223000', 'GUTALAC', '09', '0972', '097223'),
(1109, '097224000', 'BALIGUIAN', '09', '0972', '097224'),
(1110, '097225000', 'GODOD', '09', '0972', '097225'),
(1111, '097226000', 'BACUNGAN (Leon T. Postigo)', '09', '0972', '097226'),
(1112, '097227000', 'KALAWIT', '09', '0972', '097227'),
(1113, '097302000', 'AURORA', '09', '0973', '097302'),
(1114, '097303000', 'BAYOG', '09', '0973', '097303'),
(1115, '097305000', 'DIMATALING', '09', '0973', '097305'),
(1116, '097306000', 'DINAS', '09', '0973', '097306'),
(1117, '097307000', 'DUMALINAO', '09', '0973', '097307'),
(1118, '097308000', 'DUMINGAG', '09', '0973', '097308'),
(1119, '097311000', 'KUMALARANG', '09', '0973', '097311'),
(1120, '097312000', 'LABANGAN', '09', '0973', '097312'),
(1121, '097313000', 'LAPUYAN', '09', '0973', '097313'),
(1122, '097315000', 'MAHAYAG', '09', '0973', '097315'),
(1123, '097317000', 'MARGOSATUBIG', '09', '0973', '097317'),
(1124, '097318000', 'MIDSALIP', '09', '0973', '097318'),
(1125, '097319000', 'MOLAVE', '09', '0973', '097319'),
(1126, '097322000', 'PAGADIAN CITY (Capital)', '09', '0973', '097322'),
(1127, '097323000', 'RAMON MAGSAYSAY (LIARGO)', '09', '0973', '097323'),
(1128, '097324000', 'SAN MIGUEL', '09', '0973', '097324'),
(1129, '097325000', 'SAN PABLO', '09', '0973', '097325'),
(1130, '097327000', 'TABINA', '09', '0973', '097327'),
(1131, '097328000', 'TAMBULIG', '09', '0973', '097328'),
(1132, '097330000', 'TUKURAN', '09', '0973', '097330'),
(1133, '097332000', 'ZAMBOANGA CITY', '09', '0973', '097332'),
(1134, '097333000', 'LAKEWOOD', '09', '0973', '097333'),
(1135, '097337000', 'JOSEFINA', '09', '0973', '097337'),
(1136, '097338000', 'PITOGO', '09', '0973', '097338'),
(1137, '097340000', 'SOMINOT (DON MARIANO MARCOS)', '09', '0973', '097340'),
(1138, '097341000', 'VINCENZO A. SAGUN', '09', '0973', '097341'),
(1139, '097343000', 'GUIPOS', '09', '0973', '097343'),
(1140, '097344000', 'TIGBAO', '09', '0973', '097344'),
(1141, '098301000', 'ALICIA', '09', '0983', '098301'),
(1142, '098302000', 'BUUG', '09', '0983', '098302'),
(1143, '098303000', 'DIPLAHAN', '09', '0983', '098303'),
(1144, '098304000', 'IMELDA', '09', '0983', '098304'),
(1145, '098305000', 'IPIL (Capital)', '09', '0983', '098305'),
(1146, '098306000', 'KABASALAN', '09', '0983', '098306'),
(1147, '098307000', 'MABUHAY', '09', '0983', '098307'),
(1148, '098308000', 'MALANGAS', '09', '0983', '098308'),
(1149, '098309000', 'NAGA', '09', '0983', '098309'),
(1150, '098310000', 'OLUTANGA', '09', '0983', '098310'),
(1151, '098311000', 'PAYAO', '09', '0983', '098311'),
(1152, '098312000', 'ROSELLER LIM', '09', '0983', '098312'),
(1153, '098313000', 'SIAY', '09', '0983', '098313'),
(1154, '098314000', 'TALUSAN', '09', '0983', '098314'),
(1155, '098315000', 'TITAY', '09', '0983', '098315'),
(1156, '098316000', 'TUNGAWAN', '09', '0983', '098316'),
(1157, '099701000', 'CITY OF ISABELA', '09', '0997', '099701'),
(1158, '101301000', 'BAUNGON', '10', '1013', '101301'),
(1159, '101302000', 'DAMULOG', '10', '1013', '101302'),
(1160, '101303000', 'DANGCAGAN', '10', '1013', '101303'),
(1161, '101304000', 'DON CARLOS', '10', '1013', '101304'),
(1162, '101305000', 'IMPASUG-ONG', '10', '1013', '101305'),
(1163, '101306000', 'KADINGILAN', '10', '1013', '101306'),
(1164, '101307000', 'KALILANGAN', '10', '1013', '101307'),
(1165, '101308000', 'KIBAWE', '10', '1013', '101308'),
(1166, '101309000', 'KITAOTAO', '10', '1013', '101309'),
(1167, '101310000', 'LANTAPAN', '10', '1013', '101310'),
(1168, '101311000', 'LIBONA', '10', '1013', '101311'),
(1169, '101312000', 'CITY OF MALAYBALAY (Capital)', '10', '1013', '101312'),
(1170, '101313000', 'MALITBOG', '10', '1013', '101313'),
(1171, '101314000', 'MANOLO FORTICH', '10', '1013', '101314'),
(1172, '101315000', 'MARAMAG', '10', '1013', '101315'),
(1173, '101316000', 'PANGANTUCAN', '10', '1013', '101316'),
(1174, '101317000', 'QUEZON', '10', '1013', '101317'),
(1175, '101318000', 'SAN FERNANDO', '10', '1013', '101318'),
(1176, '101319000', 'SUMILAO', '10', '1013', '101319'),
(1177, '101320000', 'TALAKAG', '10', '1013', '101320'),
(1178, '101321000', 'CITY OF VALENCIA', '10', '1013', '101321'),
(1179, '101322000', 'CABANGLASAN', '10', '1013', '101322'),
(1180, '101801000', 'CATARMAN', '10', '1018', '101801'),
(1181, '101802000', 'GUINSILIBAN', '10', '1018', '101802'),
(1182, '101803000', 'MAHINOG', '10', '1018', '101803'),
(1183, '101804000', 'MAMBAJAO (Capital)', '10', '1018', '101804'),
(1184, '101805000', 'SAGAY', '10', '1018', '101805'),
(1185, '103501000', 'BACOLOD', '10', '1035', '103501'),
(1186, '103502000', 'BALOI', '10', '1035', '103502'),
(1187, '103503000', 'BAROY', '10', '1035', '103503'),
(1188, '103504000', 'ILIGAN CITY', '10', '1035', '103504'),
(1189, '103505000', 'KAPATAGAN', '10', '1035', '103505'),
(1190, '103506000', 'SULTAN NAGA DIMAPORO (KAROMATAN)', '10', '1035', '103506'),
(1191, '103507000', 'KAUSWAGAN', '10', '1035', '103507'),
(1192, '103508000', 'KOLAMBUGAN', '10', '1035', '103508'),
(1193, '103509000', 'LALA', '10', '1035', '103509'),
(1194, '103510000', 'LINAMON', '10', '1035', '103510'),
(1195, '103511000', 'MAGSAYSAY', '10', '1035', '103511'),
(1196, '103512000', 'MAIGO', '10', '1035', '103512'),
(1197, '103513000', 'MATUNGAO', '10', '1035', '103513'),
(1198, '103514000', 'MUNAI', '10', '1035', '103514'),
(1199, '103515000', 'NUNUNGAN', '10', '1035', '103515'),
(1200, '103516000', 'PANTAO RAGAT', '10', '1035', '103516'),
(1201, '103517000', 'POONA PIAGAPO', '10', '1035', '103517'),
(1202, '103518000', 'SALVADOR', '10', '1035', '103518'),
(1203, '103519000', 'SAPAD', '10', '1035', '103519'),
(1204, '103520000', 'TAGOLOAN', '10', '1035', '103520'),
(1205, '103521000', 'TANGCAL', '10', '1035', '103521'),
(1206, '103522000', 'TUBOD (Capital)', '10', '1035', '103522'),
(1207, '103523000', 'PANTAR', '10', '1035', '103523'),
(1208, '104201000', 'ALORAN', '10', '1042', '104201'),
(1209, '104202000', 'BALIANGAO', '10', '1042', '104202'),
(1210, '104203000', 'BONIFACIO', '10', '1042', '104203'),
(1211, '104204000', 'CALAMBA', '10', '1042', '104204'),
(1212, '104205000', 'CLARIN', '10', '1042', '104205'),
(1213, '104206000', 'CONCEPCION', '10', '1042', '104206'),
(1214, '104207000', 'JIMENEZ', '10', '1042', '104207'),
(1215, '104208000', 'LOPEZ JAENA', '10', '1042', '104208'),
(1216, '104209000', 'OROQUIETA CITY (Capital)', '10', '1042', '104209'),
(1217, '104210000', 'OZAMIS CITY', '10', '1042', '104210'),
(1218, '104211000', 'PANAON', '10', '1042', '104211'),
(1219, '104212000', 'PLARIDEL', '10', '1042', '104212'),
(1220, '104213000', 'SAPANG DALAGA', '10', '1042', '104213'),
(1221, '104214000', 'SINACABAN', '10', '1042', '104214'),
(1222, '104215000', 'TANGUB CITY', '10', '1042', '104215'),
(1223, '104216000', 'TUDELA', '10', '1042', '104216'),
(1224, '104217000', 'DON VICTORIANO CHIONGBIAN  (DON MARIANO MARCOS)', '10', '1042', '104217'),
(1225, '104301000', 'ALUBIJID', '10', '1043', '104301'),
(1226, '104302000', 'BALINGASAG', '10', '1043', '104302'),
(1227, '104303000', 'BALINGOAN', '10', '1043', '104303'),
(1228, '104304000', 'BINUANGAN', '10', '1043', '104304'),
(1229, '104305000', 'CAGAYAN DE ORO CITY (Capital)', '10', '1043', '104305'),
(1230, '104306000', 'CLAVERIA', '10', '1043', '104306'),
(1231, '104307000', 'CITY OF EL SALVADOR', '10', '1043', '104307'),
(1232, '104308000', 'GINGOOG CITY', '10', '1043', '104308'),
(1233, '104309000', 'GITAGUM', '10', '1043', '104309'),
(1234, '104310000', 'INITAO', '10', '1043', '104310'),
(1235, '104311000', 'JASAAN', '10', '1043', '104311'),
(1236, '104312000', 'KINOGUITAN', '10', '1043', '104312'),
(1237, '104313000', 'LAGONGLONG', '10', '1043', '104313'),
(1238, '104314000', 'LAGUINDINGAN', '10', '1043', '104314'),
(1239, '104315000', 'LIBERTAD', '10', '1043', '104315'),
(1240, '104316000', 'LUGAIT', '10', '1043', '104316'),
(1241, '104317000', 'MAGSAYSAY (LINUGOS)', '10', '1043', '104317'),
(1242, '104318000', 'MANTICAO', '10', '1043', '104318'),
(1243, '104319000', 'MEDINA', '10', '1043', '104319'),
(1244, '104320000', 'NAAWAN', '10', '1043', '104320'),
(1245, '104321000', 'OPOL', '10', '1043', '104321'),
(1246, '104322000', 'SALAY', '10', '1043', '104322'),
(1247, '104323000', 'SUGBONGCOGON', '10', '1043', '104323'),
(1248, '104324000', 'TAGOLOAN', '10', '1043', '104324'),
(1249, '104325000', 'TALISAYAN', '10', '1043', '104325'),
(1250, '104326000', 'VILLANUEVA', '10', '1043', '104326'),
(1251, '112301000', 'ASUNCION (SAUG)', '11', '1123', '112301'),
(1252, '112303000', 'CARMEN', '11', '1123', '112303'),
(1253, '112305000', 'KAPALONG', '11', '1123', '112305'),
(1254, '112314000', 'NEW CORELLA', '11', '1123', '112314'),
(1255, '112315000', 'CITY OF PANABO', '11', '1123', '112315'),
(1256, '112317000', 'ISLAND GARDEN CITY OF SAMAL', '11', '1123', '112317'),
(1257, '112318000', 'SANTO TOMAS', '11', '1123', '112318'),
(1258, '112319000', 'CITY OF TAGUM (Capital)', '11', '1123', '112319'),
(1259, '112322000', 'TALAINGOD', '11', '1123', '112322'),
(1260, '112323000', 'BRAULIO E. DUJALI', '11', '1123', '112323'),
(1261, '112324000', 'SAN ISIDRO', '11', '1123', '112324'),
(1262, '112401000', 'BANSALAN', '11', '1124', '112401'),
(1263, '112402000', 'DAVAO CITY', '11', '1124', '112402'),
(1264, '112403000', 'CITY OF DIGOS (Capital)', '11', '1124', '112403'),
(1265, '112404000', 'HAGONOY', '11', '1124', '112404'),
(1266, '112406000', 'KIBLAWAN', '11', '1124', '112406'),
(1267, '112407000', 'MAGSAYSAY', '11', '1124', '112407'),
(1268, '112408000', 'MALALAG', '11', '1124', '112408'),
(1269, '112410000', 'MATANAO', '11', '1124', '112410'),
(1270, '112411000', 'PADADA', '11', '1124', '112411'),
(1271, '112412000', 'SANTA CRUZ', '11', '1124', '112412'),
(1272, '112414000', 'SULOP', '11', '1124', '112414'),
(1273, '112501000', 'BAGANGA', '11', '1125', '112501'),
(1274, '112502000', 'BANAYBANAY', '11', '1125', '112502'),
(1275, '112503000', 'BOSTON', '11', '1125', '112503'),
(1276, '112504000', 'CARAGA', '11', '1125', '112504'),
(1277, '112505000', 'CATEEL', '11', '1125', '112505'),
(1278, '112506000', 'GOVERNOR GENEROSO', '11', '1125', '112506'),
(1279, '112507000', 'LUPON', '11', '1125', '112507'),
(1280, '112508000', 'MANAY', '11', '1125', '112508'),
(1281, '112509000', 'CITY OF MATI (Capital)', '11', '1125', '112509'),
(1282, '112510000', 'SAN ISIDRO', '11', '1125', '112510'),
(1283, '112511000', 'TARRAGONA', '11', '1125', '112511'),
(1284, '118201000', 'COMPOSTELA', '11', '1182', '118201'),
(1285, '118202000', 'LAAK (SAN VICENTE)', '11', '1182', '118202'),
(1286, '118203000', 'MABINI (DOÑA ALICIA)', '11', '1182', '118203'),
(1287, '118204000', 'MACO', '11', '1182', '118204'),
(1288, '118205000', 'MARAGUSAN (SAN MARIANO)', '11', '1182', '118205'),
(1289, '118206000', 'MAWAB', '11', '1182', '118206'),
(1290, '118207000', 'MONKAYO', '11', '1182', '118207'),
(1291, '118208000', 'MONTEVISTA', '11', '1182', '118208'),
(1292, '118209000', 'NABUNTURAN (Capital)', '11', '1182', '118209'),
(1293, '118210000', 'NEW BATAAN', '11', '1182', '118210'),
(1294, '118211000', 'PANTUKAN', '11', '1182', '118211'),
(1295, '118601000', 'DON MARCELINO', '11', '1186', '118601'),
(1296, '118602000', 'JOSE ABAD SANTOS (TRINIDAD)', '11', '1186', '118602'),
(1297, '118603000', 'MALITA', '11', '1186', '118603'),
(1298, '118604000', 'SANTA MARIA', '11', '1186', '118604'),
(1299, '118605000', 'SARANGANI', '11', '1186', '118605'),
(1300, '124701000', 'ALAMADA', '12', '1247', '124701'),
(1301, '124702000', 'CARMEN', '12', '1247', '124702'),
(1302, '124703000', 'KABACAN', '12', '1247', '124703'),
(1303, '124704000', 'CITY OF KIDAPAWAN (Capital)', '12', '1247', '124704'),
(1304, '124705000', 'LIBUNGAN', '12', '1247', '124705'),
(1305, '124706000', 'MAGPET', '12', '1247', '124706'),
(1306, '124707000', 'MAKILALA', '12', '1247', '124707'),
(1307, '124708000', 'MATALAM', '12', '1247', '124708'),
(1308, '124709000', 'MIDSAYAP', '12', '1247', '124709'),
(1309, '124710000', 'M\'LANG', '12', '1247', '124710'),
(1310, '124711000', 'PIGKAWAYAN', '12', '1247', '124711'),
(1311, '124712000', 'PIKIT', '12', '1247', '124712'),
(1312, '124713000', 'PRESIDENT ROXAS', '12', '1247', '124713'),
(1313, '124714000', 'TULUNAN', '12', '1247', '124714'),
(1314, '124715000', 'ANTIPAS', '12', '1247', '124715'),
(1315, '124716000', 'BANISILAN', '12', '1247', '124716'),
(1316, '124717000', 'ALEOSAN', '12', '1247', '124717'),
(1317, '124718000', 'ARAKAN', '12', '1247', '124718'),
(1318, '126302000', 'BANGA', '12', '1263', '126302'),
(1319, '126303000', 'GENERAL SANTOS CITY (DADIANGAS)', '12', '1263', '126303'),
(1320, '126306000', 'CITY OF KORONADAL (Capital)', '12', '1263', '126306'),
(1321, '126311000', 'NORALA', '12', '1263', '126311'),
(1322, '126312000', 'POLOMOLOK', '12', '1263', '126312'),
(1323, '126313000', 'SURALLAH', '12', '1263', '126313'),
(1324, '126314000', 'TAMPAKAN', '12', '1263', '126314'),
(1325, '126315000', 'TANTANGAN', '12', '1263', '126315'),
(1326, '126316000', 'T\'BOLI', '12', '1263', '126316'),
(1327, '126317000', 'TUPI', '12', '1263', '126317'),
(1328, '126318000', 'SANTO NIÑO', '12', '1263', '126318'),
(1329, '126319000', 'LAKE SEBU', '12', '1263', '126319'),
(1330, '126501000', 'BAGUMBAYAN', '12', '1265', '126501'),
(1331, '126502000', 'COLUMBIO', '12', '1265', '126502'),
(1332, '126503000', 'ESPERANZA', '12', '1265', '126503'),
(1333, '126504000', 'ISULAN (Capital)', '12', '1265', '126504'),
(1334, '126505000', 'KALAMANSIG', '12', '1265', '126505'),
(1335, '126506000', 'LEBAK', '12', '1265', '126506'),
(1336, '126507000', 'LUTAYAN', '12', '1265', '126507'),
(1337, '126508000', 'LAMBAYONG (MARIANO MARCOS)', '12', '1265', '126508'),
(1338, '126509000', 'PALIMBANG', '12', '1265', '126509'),
(1339, '126510000', 'PRESIDENT QUIRINO', '12', '1265', '126510'),
(1340, '126511000', 'CITY OF TACURONG', '12', '1265', '126511'),
(1341, '126512000', 'SEN. NINOY AQUINO', '12', '1265', '126512'),
(1342, '128001000', 'ALABEL (Capital)', '12', '1280', '128001'),
(1343, '128002000', 'GLAN', '12', '1280', '128002'),
(1344, '128003000', 'KIAMBA', '12', '1280', '128003'),
(1345, '128004000', 'MAASIM', '12', '1280', '128004'),
(1346, '128005000', 'MAITUM', '12', '1280', '128005'),
(1347, '128006000', 'MALAPATAN', '12', '1280', '128006'),
(1348, '128007000', 'MALUNGON', '12', '1280', '128007'),
(1349, '129804000', 'COTABATO CITY', '12', '1298', '129804'),
(1350, '133901000', 'TONDO I / II', '13', '1339', '133901'),
(1351, '133902000', 'BINONDO', '13', '1339', '133902'),
(1352, '133903000', 'QUIAPO', '13', '1339', '133903'),
(1353, '133904000', 'SAN NICOLAS', '13', '1339', '133904'),
(1354, '133905000', 'SANTA CRUZ', '13', '1339', '133905'),
(1355, '133906000', 'SAMPALOC', '13', '1339', '133906'),
(1356, '133907000', 'SAN MIGUEL', '13', '1339', '133907'),
(1357, '133908000', 'ERMITA', '13', '1339', '133908'),
(1358, '133909000', 'INTRAMUROS', '13', '1339', '133909'),
(1359, '133910000', 'MALATE', '13', '1339', '133910'),
(1360, '133911000', 'PACO', '13', '1339', '133911'),
(1361, '133912000', 'PANDACAN', '13', '1339', '133912'),
(1362, '133913000', 'PORT AREA', '13', '1339', '133913'),
(1363, '133914000', 'SANTA ANA', '13', '1339', '133914'),
(1364, '137401000', 'CITY OF MANDALUYONG', '13', '1374', '137401'),
(1365, '137402000', 'CITY OF MARIKINA', '13', '1374', '137402'),
(1366, '137403000', 'CITY OF PASIG', '13', '1374', '137403'),
(1367, '137404000', 'QUEZON CITY', '13', '1374', '137404'),
(1368, '137405000', 'CITY OF SAN JUAN', '13', '1374', '137405'),
(1369, '137501000', 'CALOOCAN CITY', '13', '1375', '137501'),
(1370, '137502000', 'CITY OF MALABON', '13', '1375', '137502'),
(1371, '137503000', 'CITY OF NAVOTAS', '13', '1375', '137503'),
(1372, '137504000', 'CITY OF VALENZUELA', '13', '1375', '137504'),
(1373, '137601000', 'CITY OF LAS PIÑAS', '13', '1376', '137601'),
(1374, '137602000', 'CITY OF MAKATI', '13', '1376', '137602'),
(1375, '137603000', 'CITY OF MUNTINLUPA', '13', '1376', '137603'),
(1376, '137604000', 'CITY OF PARAÑAQUE', '13', '1376', '137604'),
(1377, '137605000', 'PASAY CITY', '13', '1376', '137605'),
(1378, '137606000', 'PATEROS', '13', '1376', '137606'),
(1379, '137607000', 'TAGUIG CITY', '13', '1376', '137607'),
(1380, '140101000', 'BANGUED (Capital)', '14', '1401', '140101'),
(1381, '140102000', 'BOLINEY', '14', '1401', '140102'),
(1382, '140103000', 'BUCAY', '14', '1401', '140103'),
(1383, '140104000', 'BUCLOC', '14', '1401', '140104'),
(1384, '140105000', 'DAGUIOMAN', '14', '1401', '140105'),
(1385, '140106000', 'DANGLAS', '14', '1401', '140106'),
(1386, '140107000', 'DOLORES', '14', '1401', '140107'),
(1387, '140108000', 'LA PAZ', '14', '1401', '140108'),
(1388, '140109000', 'LACUB', '14', '1401', '140109'),
(1389, '140110000', 'LAGANGILANG', '14', '1401', '140110'),
(1390, '140111000', 'LAGAYAN', '14', '1401', '140111'),
(1391, '140112000', 'LANGIDEN', '14', '1401', '140112'),
(1392, '140113000', 'LICUAN-BAAY (LICUAN)', '14', '1401', '140113'),
(1393, '140114000', 'LUBA', '14', '1401', '140114'),
(1394, '140115000', 'MALIBCONG', '14', '1401', '140115'),
(1395, '140116000', 'MANABO', '14', '1401', '140116'),
(1396, '140117000', 'PEÑARRUBIA', '14', '1401', '140117'),
(1397, '140118000', 'PIDIGAN', '14', '1401', '140118'),
(1398, '140119000', 'PILAR', '14', '1401', '140119'),
(1399, '140120000', 'SALLAPADAN', '14', '1401', '140120'),
(1400, '140121000', 'SAN ISIDRO', '14', '1401', '140121'),
(1401, '140122000', 'SAN JUAN', '14', '1401', '140122'),
(1402, '140123000', 'SAN QUINTIN', '14', '1401', '140123'),
(1403, '140124000', 'TAYUM', '14', '1401', '140124'),
(1404, '140125000', 'TINEG', '14', '1401', '140125'),
(1405, '140126000', 'TUBO', '14', '1401', '140126'),
(1406, '140127000', 'VILLAVICIOSA', '14', '1401', '140127'),
(1407, '141101000', 'ATOK', '14', '1411', '141101'),
(1408, '141102000', 'BAGUIO CITY', '14', '1411', '141102'),
(1409, '141103000', 'BAKUN', '14', '1411', '141103'),
(1410, '141104000', 'BOKOD', '14', '1411', '141104'),
(1411, '141105000', 'BUGUIAS', '14', '1411', '141105'),
(1412, '141106000', 'ITOGON', '14', '1411', '141106'),
(1413, '141107000', 'KABAYAN', '14', '1411', '141107'),
(1414, '141108000', 'KAPANGAN', '14', '1411', '141108'),
(1415, '141109000', 'KIBUNGAN', '14', '1411', '141109'),
(1416, '141110000', 'LA TRINIDAD (Capital)', '14', '1411', '141110'),
(1417, '141111000', 'MANKAYAN', '14', '1411', '141111'),
(1418, '141112000', 'SABLAN', '14', '1411', '141112'),
(1419, '141113000', 'TUBA', '14', '1411', '141113'),
(1420, '141114000', 'TUBLAY', '14', '1411', '141114'),
(1421, '142701000', 'BANAUE', '14', '1427', '142701'),
(1422, '142702000', 'HUNGDUAN', '14', '1427', '142702'),
(1423, '142703000', 'KIANGAN', '14', '1427', '142703'),
(1424, '142704000', 'LAGAWE (Capital)', '14', '1427', '142704'),
(1425, '142705000', 'LAMUT', '14', '1427', '142705'),
(1426, '142706000', 'MAYOYAO', '14', '1427', '142706'),
(1427, '142707000', 'ALFONSO LISTA (POTIA)', '14', '1427', '142707'),
(1428, '142708000', 'AGUINALDO', '14', '1427', '142708'),
(1429, '142709000', 'HINGYON', '14', '1427', '142709'),
(1430, '142710000', 'TINOC', '14', '1427', '142710'),
(1431, '142711000', 'ASIPULO', '14', '1427', '142711'),
(1432, '143201000', 'BALBALAN', '14', '1432', '143201'),
(1433, '143206000', 'LUBUAGAN', '14', '1432', '143206'),
(1434, '143208000', 'PASIL', '14', '1432', '143208'),
(1435, '143209000', 'PINUKPUK', '14', '1432', '143209'),
(1436, '143211000', 'RIZAL (LIWAN)', '14', '1432', '143211'),
(1437, '143213000', 'CITY OF TABUK (Capital)', '14', '1432', '143213'),
(1438, '143214000', 'TANUDAN', '14', '1432', '143214'),
(1439, '143215000', 'TINGLAYAN', '14', '1432', '143215'),
(1440, '144401000', 'BARLIG', '14', '1444', '144401'),
(1441, '144402000', 'BAUKO', '14', '1444', '144402'),
(1442, '144403000', 'BESAO', '14', '1444', '144403'),
(1443, '144404000', 'BONTOC (Capital)', '14', '1444', '144404'),
(1444, '144405000', 'NATONIN', '14', '1444', '144405'),
(1445, '144406000', 'PARACELIS', '14', '1444', '144406'),
(1446, '144407000', 'SABANGAN', '14', '1444', '144407'),
(1447, '144408000', 'SADANGA', '14', '1444', '144408'),
(1448, '144409000', 'SAGADA', '14', '1444', '144409'),
(1449, '144410000', 'TADIAN', '14', '1444', '144410'),
(1450, '148101000', 'CALANASAN (BAYAG)', '14', '1481', '148101'),
(1451, '148102000', 'CONNER', '14', '1481', '148102'),
(1452, '148103000', 'FLORA', '14', '1481', '148103'),
(1453, '148104000', 'KABUGAO (Capital)', '14', '1481', '148104'),
(1454, '148105000', 'LUNA', '14', '1481', '148105'),
(1455, '148106000', 'PUDTOL', '14', '1481', '148106'),
(1456, '148107000', 'SANTA MARCELA', '14', '1481', '148107'),
(1457, '150702000', 'CITY OF LAMITAN', '15', '1507', '150702'),
(1458, '150703000', 'LANTAWAN', '15', '1507', '150703'),
(1459, '150704000', 'MALUSO', '15', '1507', '150704'),
(1460, '150705000', 'SUMISIP', '15', '1507', '150705'),
(1461, '150706000', 'TIPO-TIPO', '15', '1507', '150706'),
(1462, '150707000', 'TUBURAN', '15', '1507', '150707'),
(1463, '150708000', 'AKBAR', '15', '1507', '150708'),
(1464, '150709000', 'AL-BARKA', '15', '1507', '150709'),
(1465, '150710000', 'HADJI MOHAMMAD AJUL', '15', '1507', '150710'),
(1466, '150711000', 'UNGKAYA PUKAN', '15', '1507', '150711'),
(1467, '150712000', 'HADJI MUHTAMAD', '15', '1507', '150712'),
(1468, '150713000', 'TABUAN-LASA', '15', '1507', '150713'),
(1469, '153601000', 'BACOLOD-KALAWI (BACOLOD GRANDE)', '15', '1536', '153601'),
(1470, '153602000', 'BALABAGAN', '15', '1536', '153602'),
(1471, '153603000', 'BALINDONG (WATU)', '15', '1536', '153603'),
(1472, '153604000', 'BAYANG', '15', '1536', '153604'),
(1473, '153605000', 'BINIDAYAN', '15', '1536', '153605'),
(1474, '153606000', 'BUBONG', '15', '1536', '153606'),
(1475, '153607000', 'BUTIG', '15', '1536', '153607'),
(1476, '153609000', 'GANASSI', '15', '1536', '153609'),
(1477, '153610000', 'KAPAI', '15', '1536', '153610'),
(1478, '153611000', 'LUMBA-BAYABAO (MAGUING)', '15', '1536', '153611'),
(1479, '153612000', 'LUMBATAN', '15', '1536', '153612'),
(1480, '153613000', 'MADALUM', '15', '1536', '153613'),
(1481, '153614000', 'MADAMBA', '15', '1536', '153614'),
(1482, '153615000', 'MALABANG', '15', '1536', '153615'),
(1483, '153616000', 'MARANTAO', '15', '1536', '153616'),
(1484, '153617000', 'MARAWI CITY (Capital)', '15', '1536', '153617'),
(1485, '153618000', 'MASIU', '15', '1536', '153618'),
(1486, '153619000', 'MULONDO', '15', '1536', '153619'),
(1487, '153620000', 'PAGAYAWAN (TATARIKAN)', '15', '1536', '153620'),
(1488, '153621000', 'PIAGAPO', '15', '1536', '153621'),
(1489, '153622000', 'POONA BAYABAO (GATA)', '15', '1536', '153622'),
(1490, '153623000', 'PUALAS', '15', '1536', '153623'),
(1491, '153624000', 'DITSAAN-RAMAIN', '15', '1536', '153624'),
(1492, '153625000', 'SAGUIARAN', '15', '1536', '153625'),
(1493, '153626000', 'TAMPARAN', '15', '1536', '153626'),
(1494, '153627000', 'TARAKA', '15', '1536', '153627'),
(1495, '153628000', 'TUBARAN', '15', '1536', '153628'),
(1496, '153629000', 'TUGAYA', '15', '1536', '153629'),
(1497, '153630000', 'WAO', '15', '1536', '153630'),
(1498, '153631000', 'MAROGONG', '15', '1536', '153631'),
(1499, '153632000', 'CALANOGAS', '15', '1536', '153632'),
(1500, '153633000', 'BUADIPOSO-BUNTONG', '15', '1536', '153633'),
(1501, '153634000', 'MAGUING', '15', '1536', '153634'),
(1502, '153635000', 'PICONG (SULTAN GUMANDER)', '15', '1536', '153635'),
(1503, '153636000', 'LUMBAYANAGUE', '15', '1536', '153636'),
(1504, '153637000', 'BUMBARAN', '15', '1536', '153637'),
(1505, '153638000', 'TAGOLOAN II', '15', '1536', '153638'),
(1506, '153639000', 'KAPATAGAN', '15', '1536', '153639'),
(1507, '153640000', 'SULTAN DUMALONDONG', '15', '1536', '153640'),
(1508, '153641000', 'LUMBACA-UNAYAN', '15', '1536', '153641'),
(1509, '153801000', 'AMPATUAN', '15', '1538', '153801'),
(1510, '153802000', 'BULDON', '15', '1538', '153802'),
(1511, '153803000', 'BULUAN', '15', '1538', '153803'),
(1512, '153805000', 'DATU PAGLAS', '15', '1538', '153805'),
(1513, '153806000', 'DATU PIANG', '15', '1538', '153806'),
(1514, '153807000', 'DATU ODIN SINSUAT (DINAIG)', '15', '1538', '153807'),
(1515, '153808000', 'SHARIFF AGUAK (MAGANOY) (Capital)', '15', '1538', '153808'),
(1516, '153809000', 'MATANOG', '15', '1538', '153809'),
(1517, '153810000', 'PAGALUNGAN', '15', '1538', '153810'),
(1518, '153811000', 'PARANG', '15', '1538', '153811'),
(1519, '153812000', 'SULTAN KUDARAT (NULING)', '15', '1538', '153812'),
(1520, '153813000', 'SULTAN SA BARONGIS (LAMBAYONG)', '15', '1538', '153813'),
(1521, '153814000', 'KABUNTALAN (TUMBAO)', '15', '1538', '153814'),
(1522, '153815000', 'UPI', '15', '1538', '153815'),
(1523, '153816000', 'TALAYAN', '15', '1538', '153816'),
(1524, '153817000', 'SOUTH UPI', '15', '1538', '153817'),
(1525, '153818000', 'BARIRA', '15', '1538', '153818'),
(1526, '153819000', 'GEN. S. K. PENDATUN', '15', '1538', '153819'),
(1527, '153820000', 'MAMASAPANO', '15', '1538', '153820'),
(1528, '153821000', 'TALITAY', '15', '1538', '153821'),
(1529, '153822000', 'PAGAGAWAN', '15', '1538', '153822'),
(1530, '153823000', 'PAGLAT', '15', '1538', '153823'),
(1531, '153824000', 'SULTAN MASTURA', '15', '1538', '153824'),
(1532, '153825000', 'GUINDULUNGAN', '15', '1538', '153825'),
(1533, '153826000', 'DATU SAUDI-AMPATUAN', '15', '1538', '153826'),
(1534, '153827000', 'DATU UNSAY', '15', '1538', '153827'),
(1535, '153828000', 'DATU ABDULLAH SANGKI', '15', '1538', '153828'),
(1536, '153829000', 'RAJAH BUAYAN', '15', '1538', '153829'),
(1537, '153830000', 'DATU BLAH T. SINSUAT', '15', '1538', '153830'),
(1538, '153831000', 'DATU ANGGAL MIDTIMBANG', '15', '1538', '153831'),
(1539, '153832000', 'MANGUDADATU', '15', '1538', '153832'),
(1540, '153833000', 'PANDAG', '15', '1538', '153833'),
(1541, '153834000', 'NORTHERN KABUNTALAN', '15', '1538', '153834'),
(1542, '153835000', 'DATU HOFFER AMPATUAN', '15', '1538', '153835'),
(1543, '153836000', 'DATU SALIBO', '15', '1538', '153836'),
(1544, '153837000', 'SHARIFF SAYDONA MUSTAPHA', '15', '1538', '153837'),
(1545, '156601000', 'INDANAN', '15', '1566', '156601'),
(1546, '156602000', 'JOLO (Capital)', '15', '1566', '156602'),
(1547, '156603000', 'KALINGALAN CALUANG', '15', '1566', '156603'),
(1548, '156604000', 'LUUK', '15', '1566', '156604'),
(1549, '156605000', 'MAIMBUNG', '15', '1566', '156605'),
(1550, '156606000', 'HADJI PANGLIMA TAHIL (MARUNGGAS)', '15', '1566', '156606'),
(1551, '156607000', 'OLD PANAMAO', '15', '1566', '156607'),
(1552, '156608000', 'PANGUTARAN', '15', '1566', '156608'),
(1553, '156609000', 'PARANG', '15', '1566', '156609'),
(1554, '156610000', 'PATA', '15', '1566', '156610'),
(1555, '156611000', 'PATIKUL', '15', '1566', '156611'),
(1556, '156612000', 'SIASI', '15', '1566', '156612'),
(1557, '156613000', 'TALIPAO', '15', '1566', '156613'),
(1558, '156614000', 'TAPUL', '15', '1566', '156614'),
(1559, '156615000', 'TONGKIL', '15', '1566', '156615'),
(1560, '156616000', 'PANGLIMA ESTINO (NEW PANAMAO)', '15', '1566', '156616'),
(1561, '156617000', 'LUGUS', '15', '1566', '156617'),
(1562, '156618000', 'PANDAMI', '15', '1566', '156618'),
(1563, '156619000', 'OMAR', '15', '1566', '156619'),
(1564, '157001000', 'PANGLIMA SUGALA (BALIMBING)', '15', '1570', '157001'),
(1565, '157002000', 'BONGAO (Capital)', '15', '1570', '157002'),
(1566, '157003000', 'MAPUN (CAGAYAN DE TAWI-TAWI)', '15', '1570', '157003'),
(1567, '157004000', 'SIMUNUL', '15', '1570', '157004'),
(1568, '157005000', 'SITANGKAI', '15', '1570', '157005'),
(1569, '157006000', 'SOUTH UBIAN', '15', '1570', '157006'),
(1570, '157007000', 'TANDUBAS', '15', '1570', '157007'),
(1571, '157008000', 'TURTLE ISLANDS', '15', '1570', '157008'),
(1572, '157009000', 'LANGUYAN', '15', '1570', '157009'),
(1573, '157010000', 'SAPA-SAPA', '15', '1570', '157010'),
(1574, '157011000', 'SIBUTU', '15', '1570', '157011'),
(1575, '160201000', 'BUENAVISTA', '16', '1602', '160201'),
(1576, '160202000', 'BUTUAN CITY (Capital)', '16', '1602', '160202'),
(1577, '160203000', 'CITY OF CABADBARAN', '16', '1602', '160203'),
(1578, '160204000', 'CARMEN', '16', '1602', '160204'),
(1579, '160205000', 'JABONGA', '16', '1602', '160205'),
(1580, '160206000', 'KITCHARAO', '16', '1602', '160206'),
(1581, '160207000', 'LAS NIEVES', '16', '1602', '160207'),
(1582, '160208000', 'MAGALLANES', '16', '1602', '160208'),
(1583, '160209000', 'NASIPIT', '16', '1602', '160209'),
(1584, '160210000', 'SANTIAGO', '16', '1602', '160210'),
(1585, '160211000', 'TUBAY', '16', '1602', '160211'),
(1586, '160212000', 'REMEDIOS T. ROMUALDEZ', '16', '1602', '160212'),
(1587, '160301000', 'CITY OF BAYUGAN', '16', '1603', '160301'),
(1588, '160302000', 'BUNAWAN', '16', '1603', '160302'),
(1589, '160303000', 'ESPERANZA', '16', '1603', '160303'),
(1590, '160304000', 'LA PAZ', '16', '1603', '160304'),
(1591, '160305000', 'LORETO', '16', '1603', '160305'),
(1592, '160306000', 'PROSPERIDAD (Capital)', '16', '1603', '160306'),
(1593, '160307000', 'ROSARIO', '16', '1603', '160307'),
(1594, '160308000', 'SAN FRANCISCO', '16', '1603', '160308'),
(1595, '160309000', 'SAN LUIS', '16', '1603', '160309'),
(1596, '160310000', 'SANTA JOSEFA', '16', '1603', '160310'),
(1597, '160311000', 'TALACOGON', '16', '1603', '160311'),
(1598, '160312000', 'TRENTO', '16', '1603', '160312'),
(1599, '160313000', 'VERUELA', '16', '1603', '160313'),
(1600, '160314000', 'SIBAGAT', '16', '1603', '160314'),
(1601, '166701000', 'ALEGRIA', '16', '1667', '166701'),
(1602, '166702000', 'BACUAG', '16', '1667', '166702'),
(1603, '166704000', 'BURGOS', '16', '1667', '166704'),
(1604, '166706000', 'CLAVER', '16', '1667', '166706'),
(1605, '166707000', 'DAPA', '16', '1667', '166707'),
(1606, '166708000', 'DEL CARMEN', '16', '1667', '166708'),
(1607, '166710000', 'GENERAL LUNA', '16', '1667', '166710'),
(1608, '166711000', 'GIGAQUIT', '16', '1667', '166711'),
(1609, '166714000', 'MAINIT', '16', '1667', '166714'),
(1610, '166715000', 'MALIMONO', '16', '1667', '166715'),
(1611, '166716000', 'PILAR', '16', '1667', '166716'),
(1612, '166717000', 'PLACER', '16', '1667', '166717'),
(1613, '166718000', 'SAN BENITO', '16', '1667', '166718'),
(1614, '166719000', 'SAN FRANCISCO (ANAO-AON)', '16', '1667', '166719'),
(1615, '166720000', 'SAN ISIDRO', '16', '1667', '166720'),
(1616, '166721000', 'SANTA MONICA (SAPAO)', '16', '1667', '166721'),
(1617, '166722000', 'SISON', '16', '1667', '166722'),
(1618, '166723000', 'SOCORRO', '16', '1667', '166723'),
(1619, '166724000', 'SURIGAO CITY (Capital)', '16', '1667', '166724'),
(1620, '166725000', 'TAGANA-AN', '16', '1667', '166725'),
(1621, '166727000', 'TUBOD', '16', '1667', '166727'),
(1622, '166801000', 'BAROBO', '16', '1668', '166801'),
(1623, '166802000', 'BAYABAS', '16', '1668', '166802'),
(1624, '166803000', 'CITY OF BISLIG', '16', '1668', '166803'),
(1625, '166804000', 'CAGWAIT', '16', '1668', '166804'),
(1626, '166805000', 'CANTILAN', '16', '1668', '166805'),
(1627, '166806000', 'CARMEN', '16', '1668', '166806'),
(1628, '166807000', 'CARRASCAL', '16', '1668', '166807'),
(1629, '166808000', 'CORTES', '16', '1668', '166808'),
(1630, '166809000', 'HINATUAN', '16', '1668', '166809'),
(1631, '166810000', 'LANUZA', '16', '1668', '166810'),
(1632, '166811000', 'LIANGA', '16', '1668', '166811'),
(1633, '166812000', 'LINGIG', '16', '1668', '166812'),
(1634, '166813000', 'MADRID', '16', '1668', '166813'),
(1635, '166814000', 'MARIHATAG', '16', '1668', '166814'),
(1636, '166815000', 'SAN AGUSTIN', '16', '1668', '166815'),
(1637, '166816000', 'SAN MIGUEL', '16', '1668', '166816'),
(1638, '166817000', 'TAGBINA', '16', '1668', '166817'),
(1639, '166818000', 'TAGO', '16', '1668', '166818'),
(1640, '166819000', 'CITY OF TANDAG (Capital)', '16', '1668', '166819'),
(1641, '168501000', 'BASILISA (RIZAL)', '16', '1685', '168501'),
(1642, '168502000', 'CAGDIANAO', '16', '1685', '168502'),
(1643, '168503000', 'DINAGAT', '16', '1685', '168503'),
(1644, '168504000', 'LIBJO (ALBOR)', '16', '1685', '168504'),
(1645, '168505000', 'LORETO', '16', '1685', '168505'),
(1646, '168506000', 'SAN JOSE (Capital)', '16', '1685', '168506'),
(1647, '168507000', 'TUBAJON', '16', '1685', '168507');

-- --------------------------------------------------------

--
-- Table structure for table `ref_complainant`
--

CREATE TABLE `ref_complainant` (
  `complainantType_ID` int(11) UNSIGNED NOT NULL,
  `complainantType_Name` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_complainant`
--

INSERT INTO `ref_complainant` (`complainantType_ID`, `complainantType_Name`) VALUES
(1, 'Resident'),
(2, 'Outsider');

-- --------------------------------------------------------

--
-- Table structure for table `ref_contact`
--

CREATE TABLE `ref_contact` (
  `contactType_ID` int(10) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `contactType_Name` varchar(6) DEFAULT NULL COMMENT 'Contact Type Name'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_contact`
--

INSERT INTO `ref_contact` (`contactType_ID`, `contactType_Name`) VALUES
(1, 'Home'),
(2, 'Work'),
(3, 'Mobile'),
(4, 'Fax'),
(5, 'Etc');

-- --------------------------------------------------------

--
-- Table structure for table `ref_country`
--

CREATE TABLE `ref_country` (
  `country_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `country_iso` char(2) NOT NULL,
  `country_name` varchar(80) NOT NULL,
  `country_iso3` char(3) DEFAULT NULL,
  `country_numcode` smallint(6) DEFAULT NULL,
  `country_phonecode` int(5) DEFAULT NULL,
  `country_nationality` varchar(80) DEFAULT NULL,
  `country_citizenship` varchar(80) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_country`
--

INSERT INTO `ref_country` (`country_ID`, `country_iso`, `country_name`, `country_iso3`, `country_numcode`, `country_phonecode`, `country_nationality`, `country_citizenship`) VALUES
(1, 'AF', 'Afghanistan', 'AFG', 4, 93, NULL, NULL),
(2, 'AL', 'Albania', 'ALB', 8, 355, NULL, NULL),
(3, 'DZ', 'Algeria', 'DZA', 12, 213, NULL, NULL),
(4, 'AS', 'American Samoa', 'ASM', 16, 1684, NULL, NULL),
(5, 'AD', 'Andorra', 'AND', 20, 376, NULL, NULL),
(6, 'AO', 'Angola', 'AGO', 24, 244, NULL, NULL),
(7, 'AI', 'Anguilla', 'AIA', 660, 1264, NULL, NULL),
(8, 'AQ', 'Antarctica', NULL, NULL, 0, NULL, NULL),
(9, 'AG', 'Antigua and Barbuda', 'ATG', 28, 1268, NULL, NULL),
(10, 'AR', 'Argentina', 'ARG', 32, 54, NULL, NULL),
(11, 'AM', 'Armenia', 'ARM', 51, 374, NULL, NULL),
(12, 'AW', 'Aruba', 'ABW', 533, 297, NULL, NULL),
(13, 'AU', 'Australia', 'AUS', 36, 61, NULL, NULL),
(14, 'AT', 'Austria', 'AUT', 40, 43, NULL, NULL),
(15, 'AZ', 'Azerbaijan', 'AZE', 31, 994, NULL, NULL),
(16, 'BS', 'Bahamas', 'BHS', 44, 1242, NULL, NULL),
(17, 'BH', 'Bahrain', 'BHR', 48, 973, NULL, NULL),
(18, 'BD', 'Bangladesh', 'BGD', 50, 880, NULL, NULL),
(19, 'BB', 'Barbados', 'BRB', 52, 1246, NULL, NULL),
(20, 'BY', 'Belarus', 'BLR', 112, 375, NULL, NULL),
(21, 'BE', 'Belgium', 'BEL', 56, 32, NULL, NULL),
(22, 'BZ', 'Belize', 'BLZ', 84, 501, NULL, NULL),
(23, 'BJ', 'Benin', 'BEN', 204, 229, NULL, NULL),
(24, 'BM', 'Bermuda', 'BMU', 60, 1441, NULL, NULL),
(25, 'BT', 'Bhutan', 'BTN', 64, 975, NULL, NULL),
(26, 'BO', 'Bolivia', 'BOL', 68, 591, NULL, NULL),
(27, 'BA', 'Bosnia and Herzegovina', 'BIH', 70, 387, NULL, NULL),
(28, 'BW', 'Botswana', 'BWA', 72, 267, NULL, NULL),
(29, 'BV', 'Bouvet Island', NULL, NULL, 0, NULL, NULL),
(30, 'BR', 'Brazil', 'BRA', 76, 55, NULL, NULL),
(31, 'IO', 'British Indian Ocean Territory', NULL, NULL, 246, NULL, NULL),
(32, 'BN', 'Brunei Darussalam', 'BRN', 96, 673, NULL, NULL),
(33, 'BG', 'Bulgaria', 'BGR', 100, 359, NULL, NULL),
(34, 'BF', 'Burkina Faso', 'BFA', 854, 226, NULL, NULL),
(35, 'BI', 'Burundi', 'BDI', 108, 257, NULL, NULL),
(36, 'KH', 'Cambodia', 'KHM', 116, 855, NULL, NULL),
(37, 'CM', 'Cameroon', 'CMR', 120, 237, NULL, NULL),
(38, 'CA', 'Canada', 'CAN', 124, 1, NULL, NULL),
(39, 'CV', 'Cape Verde', 'CPV', 132, 238, NULL, NULL),
(40, 'KY', 'Cayman Islands', 'CYM', 136, 1345, NULL, NULL),
(41, 'CF', 'Central African Republic', 'CAF', 140, 236, NULL, NULL),
(42, 'TD', 'Chad', 'TCD', 148, 235, NULL, NULL),
(43, 'CL', 'Chile', 'CHL', 152, 56, NULL, NULL),
(44, 'CN', 'China', 'CHN', 156, 86, NULL, NULL),
(45, 'CX', 'Christmas Island', NULL, NULL, 61, NULL, NULL),
(46, 'CC', 'Cocos (Keeling) Islands', NULL, NULL, 672, NULL, NULL),
(47, 'CO', 'Colombia', 'COL', 170, 57, NULL, NULL),
(48, 'KM', 'Comoros', 'COM', 174, 269, NULL, NULL),
(49, 'CG', 'Congo', 'COG', 178, 242, NULL, NULL),
(50, 'CD', 'Congo, the Democratic Republic of the', 'COD', 180, 242, NULL, NULL),
(51, 'CK', 'Cook Islands', 'COK', 184, 682, NULL, NULL),
(52, 'CR', 'Costa Rica', 'CRI', 188, 506, NULL, NULL),
(53, 'CI', 'Cote D\'Ivoire', 'CIV', 384, 225, NULL, NULL),
(54, 'HR', 'Croatia', 'HRV', 191, 385, NULL, NULL),
(55, 'CU', 'Cuba', 'CUB', 192, 53, NULL, NULL),
(56, 'CY', 'Cyprus', 'CYP', 196, 357, NULL, NULL),
(57, 'CZ', 'Czech Republic', 'CZE', 203, 420, NULL, NULL),
(58, 'DK', 'Denmark', 'DNK', 208, 45, NULL, NULL),
(59, 'DJ', 'Djibouti', 'DJI', 262, 253, NULL, NULL),
(60, 'DM', 'Dominica', 'DMA', 212, 1767, NULL, NULL),
(61, 'DO', 'Dominican Republic', 'DOM', 214, 1809, NULL, NULL),
(62, 'EC', 'Ecuador', 'ECU', 218, 593, NULL, NULL),
(63, 'EG', 'Egypt', 'EGY', 818, 20, NULL, NULL),
(64, 'SV', 'El Salvador', 'SLV', 222, 503, NULL, NULL),
(65, 'GQ', 'Equatorial Guinea', 'GNQ', 226, 240, NULL, NULL),
(66, 'ER', 'Eritrea', 'ERI', 232, 291, NULL, NULL),
(67, 'EE', 'Estonia', 'EST', 233, 372, NULL, NULL),
(68, 'ET', 'Ethiopia', 'ETH', 231, 251, NULL, NULL),
(69, 'FK', 'Falkland Islands (Malvinas)', 'FLK', 238, 500, NULL, NULL),
(70, 'FO', 'Faroe Islands', 'FRO', 234, 298, NULL, NULL),
(71, 'FJ', 'Fiji', 'FJI', 242, 679, NULL, NULL),
(72, 'FI', 'Finland', 'FIN', 246, 358, NULL, NULL),
(73, 'FR', 'France', 'FRA', 250, 33, NULL, NULL),
(74, 'GF', 'French Guiana', 'GUF', 254, 594, NULL, NULL),
(75, 'PF', 'French Polynesia', 'PYF', 258, 689, NULL, NULL),
(76, 'TF', 'French Southern Territories', NULL, NULL, 0, NULL, NULL),
(77, 'GA', 'Gabon', 'GAB', 266, 241, NULL, NULL),
(78, 'GM', 'Gambia', 'GMB', 270, 220, NULL, NULL),
(79, 'GE', 'Georgia', 'GEO', 268, 995, NULL, NULL),
(80, 'DE', 'Germany', 'DEU', 276, 49, NULL, NULL),
(81, 'GH', 'Ghana', 'GHA', 288, 233, NULL, NULL),
(82, 'GI', 'Gibraltar', 'GIB', 292, 350, NULL, NULL),
(83, 'GR', 'Greece', 'GRC', 300, 30, NULL, NULL),
(84, 'GL', 'Greenland', 'GRL', 304, 299, NULL, NULL),
(85, 'GD', 'Grenada', 'GRD', 308, 1473, NULL, NULL),
(86, 'GP', 'Guadeloupe', 'GLP', 312, 590, NULL, NULL),
(87, 'GU', 'Guam', 'GUM', 316, 1671, NULL, NULL),
(88, 'GT', 'Guatemala', 'GTM', 320, 502, NULL, NULL),
(89, 'GN', 'Guinea', 'GIN', 324, 224, NULL, NULL),
(90, 'GW', 'Guinea-Bissau', 'GNB', 624, 245, NULL, NULL),
(91, 'GY', 'Guyana', 'GUY', 328, 592, NULL, NULL),
(92, 'HT', 'Haiti', 'HTI', 332, 509, NULL, NULL),
(93, 'HM', 'Heard Island and Mcdonald Islands', NULL, NULL, 0, NULL, NULL),
(94, 'VA', 'Holy See (Vatican City State)', 'VAT', 336, 39, NULL, NULL),
(95, 'HN', 'Honduras', 'HND', 340, 504, NULL, NULL),
(96, 'HK', 'Hong Kong', 'HKG', 344, 852, NULL, NULL),
(97, 'HU', 'Hungary', 'HUN', 348, 36, NULL, NULL),
(98, 'IS', 'Iceland', 'ISL', 352, 354, NULL, NULL),
(99, 'IN', 'India', 'IND', 356, 91, NULL, NULL),
(100, 'ID', 'Indonesia', 'IDN', 360, 62, NULL, NULL),
(101, 'IR', 'Iran, Islamic Republic of', 'IRN', 364, 98, NULL, NULL),
(102, 'IQ', 'Iraq', 'IRQ', 368, 964, NULL, NULL),
(103, 'IE', 'Ireland', 'IRL', 372, 353, NULL, NULL),
(104, 'IL', 'Israel', 'ISR', 376, 972, NULL, NULL),
(105, 'IT', 'Italy', 'ITA', 380, 39, NULL, NULL),
(106, 'JM', 'Jamaica', 'JAM', 388, 1876, NULL, NULL),
(107, 'JP', 'Japan', 'JPN', 392, 81, NULL, NULL),
(108, 'JO', 'Jordan', 'JOR', 400, 962, NULL, NULL),
(109, 'KZ', 'Kazakhstan', 'KAZ', 398, 7, NULL, NULL),
(110, 'KE', 'Kenya', 'KEN', 404, 254, NULL, NULL),
(111, 'KI', 'Kiribati', 'KIR', 296, 686, NULL, NULL),
(112, 'KP', 'Korea, Democratic People\'s Republic of', 'PRK', 408, 850, NULL, NULL),
(113, 'KR', 'Korea, Republic of', 'KOR', 410, 82, NULL, NULL),
(114, 'KW', 'Kuwait', 'KWT', 414, 965, NULL, NULL),
(115, 'KG', 'Kyrgyzstan', 'KGZ', 417, 996, NULL, NULL),
(116, 'LA', 'Lao People\'s Democratic Republic', 'LAO', 418, 856, NULL, NULL),
(117, 'LV', 'Latvia', 'LVA', 428, 371, NULL, NULL),
(118, 'LB', 'Lebanon', 'LBN', 422, 961, NULL, NULL),
(119, 'LS', 'Lesotho', 'LSO', 426, 266, NULL, NULL),
(120, 'LR', 'Liberia', 'LBR', 430, 231, NULL, NULL),
(121, 'LY', 'Libyan Arab Jamahiriya', 'LBY', 434, 218, NULL, NULL),
(122, 'LI', 'Liechtenstein', 'LIE', 438, 423, NULL, NULL),
(123, 'LT', 'Lithuania', 'LTU', 440, 370, NULL, NULL),
(124, 'LU', 'Luxembourg', 'LUX', 442, 352, NULL, NULL),
(125, 'MO', 'Macao', 'MAC', 446, 853, NULL, NULL),
(126, 'MK', 'Macedonia, the Former Yugoslav Republic of', 'MKD', 807, 389, NULL, NULL),
(127, 'MG', 'Madagascar', 'MDG', 450, 261, NULL, NULL),
(128, 'MW', 'Malawi', 'MWI', 454, 265, NULL, NULL),
(129, 'MY', 'Malaysia', 'MYS', 458, 60, NULL, NULL),
(130, 'MV', 'Maldives', 'MDV', 462, 960, NULL, NULL),
(131, 'ML', 'Mali', 'MLI', 466, 223, NULL, NULL),
(132, 'MT', 'Malta', 'MLT', 470, 356, NULL, NULL),
(133, 'MH', 'Marshall Islands', 'MHL', 584, 692, NULL, NULL),
(134, 'MQ', 'Martinique', 'MTQ', 474, 596, NULL, NULL),
(135, 'MR', 'Mauritania', 'MRT', 478, 222, NULL, NULL),
(136, 'MU', 'Mauritius', 'MUS', 480, 230, NULL, NULL),
(137, 'YT', 'Mayotte', NULL, NULL, 269, NULL, NULL),
(138, 'MX', 'Mexico', 'MEX', 484, 52, NULL, NULL),
(139, 'FM', 'Micronesia, Federated States of', 'FSM', 583, 691, NULL, NULL),
(140, 'MD', 'Moldova, Republic of', 'MDA', 498, 373, NULL, NULL),
(141, 'MC', 'Monaco', 'MCO', 492, 377, NULL, NULL),
(142, 'MN', 'Mongolia', 'MNG', 496, 976, NULL, NULL),
(143, 'MS', 'Montserrat', 'MSR', 500, 1664, NULL, NULL),
(144, 'MA', 'Morocco', 'MAR', 504, 212, NULL, NULL),
(145, 'MZ', 'Mozambique', 'MOZ', 508, 258, NULL, NULL),
(146, 'MM', 'Myanmar', 'MMR', 104, 95, NULL, NULL),
(147, 'NA', 'Namibia', 'NAM', 516, 264, NULL, NULL),
(148, 'NR', 'Nauru', 'NRU', 520, 674, NULL, NULL),
(149, 'NP', 'Nepal', 'NPL', 524, 977, NULL, NULL),
(150, 'NL', 'Netherlands', 'NLD', 528, 31, NULL, NULL),
(151, 'AN', 'Netherlands Antilles', 'ANT', 530, 599, NULL, NULL),
(152, 'NC', 'New Caledonia', 'NCL', 540, 687, NULL, NULL),
(153, 'NZ', 'New Zealand', 'NZL', 554, 64, NULL, NULL),
(154, 'NI', 'Nicaragua', 'NIC', 558, 505, NULL, NULL),
(155, 'NE', 'Niger', 'NER', 562, 227, NULL, NULL),
(156, 'NG', 'Nigeria', 'NGA', 566, 234, NULL, NULL),
(157, 'NU', 'Niue', 'NIU', 570, 683, NULL, NULL),
(158, 'NF', 'Norfolk Island', 'NFK', 574, 672, NULL, NULL),
(159, 'MP', 'Northern Mariana Islands', 'MNP', 580, 1670, NULL, NULL),
(160, 'NO', 'Norway', 'NOR', 578, 47, NULL, NULL),
(161, 'OM', 'Oman', 'OMN', 512, 968, NULL, NULL),
(162, 'PK', 'Pakistan', 'PAK', 586, 92, NULL, NULL),
(163, 'PW', 'Palau', 'PLW', 585, 680, NULL, NULL),
(164, 'PS', 'Palestinian Territory, Occupied', NULL, NULL, 970, NULL, NULL),
(165, 'PA', 'Panama', 'PAN', 591, 507, NULL, NULL),
(166, 'PG', 'Papua New Guinea', 'PNG', 598, 675, NULL, NULL),
(167, 'PY', 'Paraguay', 'PRY', 600, 595, NULL, NULL),
(168, 'PE', 'Peru', 'PER', 604, 51, NULL, NULL),
(169, 'PH', 'Philippines', 'PHL', 608, 63, 'Filipino', 'Filipino'),
(170, 'PN', 'Pitcairn', 'PCN', 612, 0, NULL, NULL),
(171, 'PL', 'Poland', 'POL', 616, 48, NULL, NULL),
(172, 'PT', 'Portugal', 'PRT', 620, 351, NULL, NULL),
(173, 'PR', 'Puerto Rico', 'PRI', 630, 1787, NULL, NULL),
(174, 'QA', 'Qatar', 'QAT', 634, 974, NULL, NULL),
(175, 'RE', 'Reunion', 'REU', 638, 262, NULL, NULL),
(176, 'RO', 'Romania', 'ROM', 642, 40, NULL, NULL),
(177, 'RU', 'Russian Federation', 'RUS', 643, 70, NULL, NULL),
(178, 'RW', 'Rwanda', 'RWA', 646, 250, NULL, NULL),
(179, 'SH', 'Saint Helena', 'SHN', 654, 290, NULL, NULL),
(180, 'KN', 'Saint Kitts and Nevis', 'KNA', 659, 1869, NULL, NULL),
(181, 'LC', 'Saint Lucia', 'LCA', 662, 1758, NULL, NULL),
(182, 'PM', 'Saint Pierre and Miquelon', 'SPM', 666, 508, NULL, NULL),
(183, 'VC', 'Saint Vincent and the Grenadines', 'VCT', 670, 1784, NULL, NULL),
(184, 'WS', 'Samoa', 'WSM', 882, 684, NULL, NULL),
(185, 'SM', 'San Marino', 'SMR', 674, 378, NULL, NULL),
(186, 'ST', 'Sao Tome and Principe', 'STP', 678, 239, NULL, NULL),
(187, 'SA', 'Saudi Arabia', 'SAU', 682, 966, NULL, NULL),
(188, 'SN', 'Senegal', 'SEN', 686, 221, NULL, NULL),
(189, 'CS', 'Serbia and Montenegro', NULL, NULL, 381, NULL, NULL),
(190, 'SC', 'Seychelles', 'SYC', 690, 248, NULL, NULL),
(191, 'SL', 'Sierra Leone', 'SLE', 694, 232, NULL, NULL),
(192, 'SG', 'Singapore', 'SGP', 702, 65, NULL, NULL),
(193, 'SK', 'Slovakia', 'SVK', 703, 421, NULL, NULL),
(194, 'SI', 'Slovenia', 'SVN', 705, 386, NULL, NULL),
(195, 'SB', 'Solomon Islands', 'SLB', 90, 677, NULL, NULL),
(196, 'SO', 'Somalia', 'SOM', 706, 252, NULL, NULL),
(197, 'ZA', 'South Africa', 'ZAF', 710, 27, NULL, NULL),
(198, 'GS', 'South Georgia and the South Sandwich Islands', NULL, NULL, 0, NULL, NULL),
(199, 'ES', 'Spain', 'ESP', 724, 34, NULL, NULL),
(200, 'LK', 'Sri Lanka', 'LKA', 144, 94, NULL, NULL),
(201, 'SD', 'Sudan', 'SDN', 736, 249, NULL, NULL),
(202, 'SR', 'Suriname', 'SUR', 740, 597, NULL, NULL),
(203, 'SJ', 'Svalbard and Jan Mayen', 'SJM', 744, 47, NULL, NULL),
(204, 'SZ', 'Swaziland', 'SWZ', 748, 268, NULL, NULL),
(205, 'SE', 'Sweden', 'SWE', 752, 46, NULL, NULL),
(206, 'CH', 'Switzerland', 'CHE', 756, 41, NULL, NULL),
(207, 'SY', 'Syrian Arab Republic', 'SYR', 760, 963, NULL, NULL),
(208, 'TW', 'Taiwan, Province of China', 'TWN', 158, 886, NULL, NULL),
(209, 'TJ', 'Tajikistan', 'TJK', 762, 992, NULL, NULL),
(210, 'TZ', 'Tanzania, United Republic of', 'TZA', 834, 255, NULL, NULL),
(211, 'TH', 'Thailand', 'THA', 764, 66, NULL, NULL),
(212, 'TL', 'Timor-Leste', NULL, NULL, 670, NULL, NULL),
(213, 'TG', 'Togo', 'TGO', 768, 228, NULL, NULL),
(214, 'TK', 'Tokelau', 'TKL', 772, 690, NULL, NULL),
(215, 'TO', 'Tonga', 'TON', 776, 676, NULL, NULL),
(216, 'TT', 'Trinidad and Tobago', 'TTO', 780, 1868, NULL, NULL),
(217, 'TN', 'Tunisia', 'TUN', 788, 216, NULL, NULL),
(218, 'TR', 'Turkey', 'TUR', 792, 90, NULL, NULL),
(219, 'TM', 'Turkmenistan', 'TKM', 795, 7370, NULL, NULL),
(220, 'TC', 'Turks and Caicos Islands', 'TCA', 796, 1649, NULL, NULL),
(221, 'TV', 'Tuvalu', 'TUV', 798, 688, NULL, NULL),
(222, 'UG', 'Uganda', 'UGA', 800, 256, NULL, NULL),
(223, 'UA', 'Ukraine', 'UKR', 804, 380, NULL, NULL),
(224, 'AE', 'United Arab Emirates', 'ARE', 784, 971, NULL, NULL),
(225, 'GB', 'United Kingdom', 'GBR', 826, 44, NULL, NULL),
(226, 'US', 'United States', 'USA', 840, 1, NULL, NULL),
(227, 'UM', 'United States Minor Outlying Islands', NULL, NULL, 1, NULL, NULL),
(228, 'UY', 'Uruguay', 'URY', 858, 598, NULL, NULL),
(229, 'UZ', 'Uzbekistan', 'UZB', 860, 998, NULL, NULL),
(230, 'VU', 'Vanuatu', 'VUT', 548, 678, NULL, NULL),
(231, 'VE', 'Venezuela', 'VEN', 862, 58, NULL, NULL),
(232, 'VN', 'Viet Nam', 'VNM', 704, 84, NULL, NULL),
(233, 'VG', 'Virgin Islands, British', 'VGB', 92, 1284, NULL, NULL),
(234, 'VI', 'Virgin Islands, U.s.', 'VIR', 850, 1340, NULL, NULL),
(235, 'WF', 'Wallis and Futuna', 'WLF', 876, 681, NULL, NULL),
(236, 'EH', 'Western Sahara', 'ESH', 732, 212, NULL, NULL),
(237, 'YE', 'Yemen', 'YEM', 887, 967, NULL, NULL),
(238, 'ZM', 'Zambia', 'ZMB', 894, 260, NULL, NULL),
(239, 'ZW', 'Zimbabwe', 'ZWE', 716, 263, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ref_discount`
--

CREATE TABLE `ref_discount` (
  `discount_ID` int(11) UNSIGNED NOT NULL,
  `discount_Name` varchar(50) DEFAULT NULL,
  `discount_Percent` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_discount`
--

INSERT INTO `ref_discount` (`discount_ID`, `discount_Name`, `discount_Percent`) VALUES
(1, 'Student', 20),
(2, 'Senior', NULL),
(3, 'Disabled', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ref_dispute`
--

CREATE TABLE `ref_dispute` (
  `desputeType_ID` int(11) NOT NULL COMMENT 'Primary Key',
  `desputeType_Name` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_dispute`
--

INSERT INTO `ref_dispute` (`desputeType_ID`, `desputeType_Name`) VALUES
(1, 'Civil'),
(5, 'Conciliated'),
(2, 'Criminal'),
(3, 'Filed'),
(7, 'Other'),
(6, 'Referred'),
(4, 'Settled');

-- --------------------------------------------------------

--
-- Table structure for table `ref_forms`
--

CREATE TABLE `ref_forms` (
  `form_ID` int(11) UNSIGNED NOT NULL,
  `form_Name` varchar(50) DEFAULT NULL,
  `form_price` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_forms`
--

INSERT INTO `ref_forms` (`form_ID`, `form_Name`, `form_price`) VALUES
(1, 'Barangay Clearance', 30),
(2, 'Barangay Business Permit', 30),
(3, 'Barangay Permit for Cutting Trees', 30),
(4, 'Barangay Certificate of Indigency', 30),
(5, 'Barangay Cedula', 30),
(6, 'Financial Assistance', 30),
(7, 'Barangay Electrical Permit', 30),
(8, 'Fencing Permit', 30),
(9, 'Film Making Permit', 30),
(10, 'Transient Information', 30),
(11, 'Working Permit', 30),
(12, 'Electrical Permit', 30),
(13, 'Building Permit', 30);

-- --------------------------------------------------------

--
-- Table structure for table `ref_gender`
--

CREATE TABLE `ref_gender` (
  `gender_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `gender_Name` varchar(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_gender`
--

INSERT INTO `ref_gender` (`gender_ID`, `gender_Name`) VALUES
(1, 'Male'),
(2, 'Female');

-- --------------------------------------------------------

--
-- Table structure for table `ref_logo`
--

CREATE TABLE `ref_logo` (
  `logo_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `logo_img` longblob,
  `logo_Name` varchar(50) DEFAULT NULL,
  `brgyInfo_ID` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_logo`
--

-- City of Vigan seal in both places; upload the barangay's own seal in Clearance & Forms > Logos.
INSERT INTO `ref_logo` (`logo_ID`, `logo_img`, `logo_Name`, `brgyInfo_ID`) VALUES
(1, 0x89504E470D0A1A0A0000000D49484452000000F2000000EE0806000000037C5A4400001000494441547801ECFD05A01C55DAB60B5FA5EDDB3D3BEE09F11092E0EEEE6E21103440824342707777771F186470F7E01024EEB2B5BDABEABFAB99F9FEF79CEF9CF3CDEB33EF4CA5D7AEEAEAAA556B3DEBB9EFC77AEF98FC73FBA704FE2981BF7B09FC13C87FF74BF8CF09FC5302F04F20FF530BFE2981FF0112F82790FF072CE23FA7F04F09FC4F06F23F57F79F12F88791C03F81FC0FB3D4FF9CE8FF6409FC13C87FDFAB6B0C187042A45FBFA995835AA6D68DEC7142ABF64386344F1937B8E5C80D87B44C3D63BD5ED3AE1FD272D4F5839BA75C33A4E5C8E387351D357C70E394BE039A0EAFEF573DB57252EBC9B1714C75F8E7F6772D817F02F9EF63F98C61FD0EEE35BCF7A1C78DE87DF8D3237B4F796D4C9F296BC7F43BD2AFB1F3B91E55D1F641831B57AF37BED7E2CDB718FDC3F63B6FF4D91E7B6DFDDEDEFB6D73C99EFB6C7DC23EFB6F17B6E97BECBDCD0D3BECBED9B75B6C3BE1B7091B0C5B357A5C6B7BB4CACFC4063A85F5FB1C158CED794430AED7D44563FA4C7D6454CF29770FEF71C4E67F1FE2F9E728CD7F8AE06F4702C35B8FAC19D063FF49835BF7B962A3D1477CBCDBD6D3971D77F8C5C1C567DFE5CF3C65EF85575F35EDC6471E9DB3FBF37FB862AB575EBBB1E6FD4FEEE4832F6EE3F5F7AFE39997E770FF1333B8E9EE695C79D3A15C78D5BECCBE6C4F665DBA3BE75DB207E75FBEA7DEEFC3E5371CA06B8EE2DE4767F0E8F3E7F2C617D7F2F69737F2E6A7B7F1F27B37F2D4AB97F7BCE791F3F6BBF4DAE30E9F79EE816FCC39F3C1E0A4A937057B6C776E3071E4316B86F539F8F5C13D0FBC7560AF23FAB5B6EE1DFBDB91DE3FF648FE09E4FFC6F51FD0B06FFF71838E3C7FE3D127FCB2CBA667051B6F3C6AEDE9A71CFDC1D34FDE3BE34FAFDD35E19967AE69BEE1FA3339F39C2338ECD09DD97AEB0D18BE5E2B2D2D55D8AE45676781254BB22C5C98E1979F3BF9EEDB557CF1F962DE7FEF67DE7CF31BFEF4A7B9FCE10F1FF3F2CB9FF2A7D7BEE19DB7BFE3AD377FE0A30FE7F3DD77AB58B0A09D5F7E5BC592956BE8CEA7B1A236D50D950C19D1836D761ACDA1876FC1B9B30FE4CAAB8EE589A7E6F0CEBBB7D43EF3ECFD5B9C7EFA71476FB5F9985F37183634B3E5B853820903A72D5CAFF58899437A1C32683366DBFC73FB2F9780F95FFEC47FD0078671ECC01E078C5E7FD0A1A76E3FE9E86F4F9D724570F125537EB9F39EB3CE7BF299CBFB3FF5FC45DC78EB091C317553868D8A61090E6BD7C0575FE679EDA565DC7EEBC79C7BCE131C35F5660E3CF8120E38E83CF6DFFB0CF6DDE5740ED8E5B4723B78F7B3397CEF739976F0459C74C4559C3AF53ACE3AE1564E9B7623D3A75CC92953AFE6A423AFE2A8FD2FE0B03DCF65F7ED66B0D72EE7B15BB99DCD9EBB9FC341FBCEE2E829D770D6E90F72C565CFF3FC73DFF1E5DCB5AC5A055E000307C3E1532771F32DC7F3F0E3E7F3D0139770F783E7F59A75E16197EFB6C7063FC5366B2B0EEBB3DFB77D9AF69935A0D7613BF7EC7944CB3FE892FF974EFB9F40FECF13B7316CC071C3D71B30E5A02D27CFF87EA3B1FDDA0E3B74C72F2FBFEA9C2B9F7CFAD6E157DE3083DD77DF8AD163FA61BB0EF37E5EC17BEFFFC4138F7FC49CF31FE5A0032F60FB1D8EE6A083A771C2496773ED75B7F3CCF3AFF2CE3B9FF2C5DC1FF8F5D7A52C59BE967477866CA640315FA454F4C00F97D4C4326C0CC3C2084C2CCBC1361D0CC3C2D335C54249D719F8BE413E075D1D25D6ACCAB27C593B3FFFB4940FDEFB92679E7C897BEE7E94D366CCE2E0038E64A71D0FE080FD6670F6E9B771F7ADAFF1C6EB3F31EFA73524532E038734B1DB1E1B73F1A5C7F2D493D772DFBDD70F3FE9C443676FB3D5FACFF76FA9583462E0E1DFF5EF75F0653D1B0FD875D0A0A975FF7922FFC7ED395CF57FDCD9FF07CFBC6FF371BD470E3875AFFE4D875F367AD0118B37DDA4FFB7575E7BDC03F73E74CED07B1F3EDD38FDBC03D874EB01C4ABE0D79FE1B9177EE198A9B771E0BEE7B1DFDE6731EDE84B9833FB0E1EB8EF8F7CFEF9AF74759528C90C96FC221E594A74E0196D98D14E6A1A03FA0C8A337C5C2DE3366C66F36D87B0DB7E133878CA161C79EC0E1C7DE28E1C337D67A69FBE17C79DBA1BC79CB40B471DBF13D34EDA8D23F4F9EEBA76FB5D46B1C9E603183DBA89D6569778348B61766318792CD3C0365C1CB312D3AB22BDCEE5A7AFDB79E1C92FB8FAE2A738F9981B39EC800BD86AF31338E1D89B79E4E1CF9937CFC3B161FC847A8ED533AEBBF6585E78E11AEBC61B660CDB77EF89A7F5EC613C5BEC5AF2EBE05E7BBF31B075DFCB06F63C6013D8DBE2FFBAFDF3DDBF4102FF04F2BF4168FFF296918D07277AD7EFBBFDA0A6836E1AD4B7EECB9DB69DF4C4F5D79C7FDA9F5EBDABC7CD379FCCB6DB8C564C5BC9CF3F2EE5B1475FE69C73EE60C71D4F63A79D0EE19CB32F53DCFAA5ACEB4AB2D9806229A050CA1389426BEF5AD61BD987ED769CCC01076ECFF1271DC2AC59A772DD0D9772F75D3771C75D3773EB6D3772D1A5B3983DE774669C7902C71C7B28071CB2277BEEBD033BECBA25DBEFB8199B6F33992DB79ECCF63B6FC14EBB6CC9AE7B6DC73EFBEDCCBE07EDC649271FC18C994772D91533B8EF812B79FAD9DB79F4F19BB8F1A60B38F3EC63397ADAC1ECBEE736ECB4DBD66C306934B57515F884A452C2A3402693A17D5D9ED75FFF88F3CEBB4CAEF921ECBEDBA99C79FAAD3CF7F4BB7C3D772171A5C336D97818175D782C2FBFF42077DF796DC57EFB6CBFF9A0FE0DA7B976F18DA13DA3BFF5ADDFEFCE41BD0EDD72F0E02352FF52B6FF3CFEEB25F04F20FFF5B2FA5F57860AD7BBEE90CD47F49B72A355E32DD878F3812F5D78E5F1C73EF3E2ECEA0B2EDD938D37EF4975352CF90DEEB9F93DF6D97916BB6D3B834BCF7B9C171EFF98DF7E5A8DE1DB148B6982204DA52CF4A0217502DE18669EB91F37DD3E839BEE98CE45971FCE31276CCD51D3B6D367E31830B0919ACA24313B899775E95E1790E936E9EA0CE8E828D2D6F67B6B6F2FD0D9E197CFB7B79558BB26CFCA955D7CF5D5CFBCFAEA7B3CF7DC6BBCF7EE5CD272C9DD680927D689E1AC037B8DBC856EFA0C8E3279F3FE6CB7DB7A1C7ECC56B2E05B72E6850772DF93B379F0D9399C71E15E6CBA630FFA0CB348551749C41DE2D118BE67F1CB4FAB78EEA90FB860D69D1C76E0396CBFD5A9DC7CDD1BFCFC03B2F23079F240665F74384F3E7F3D375C7781B5E5A40D7A35C5AB8EB4D2DE9F82B6E282012D87BE3AB0DF913BF2CFED5F2501F35F75F53FF8C57D5B0F9930B8F781F7FBDDE9AF870D6E7AFDD8630E3CEEC69BAFA8BBE3CE0BD86DF70D64ADE0BB1FD772F7DD4F72C41173D8659703B9E6AA3BF8F1BB257253ABA5E80EA55289AAEA381B6D3A8A134F3E843917CDE0CA6BCEE38AABCF64FA8C83D97AFB31F4E99F225959C08D6548A47C72D9B5BCFFEEDB5C76D1151C7DE48902C8348E38F858A61C7A3CC71E753AC71F7B16271F3F9B1927CF61C649E773E271E7316DEAE91C75E4294C3BFA340E39F0788E3CEC644E9F7111D75C7917B7DCF810D75F733F77DEFEA8C8A448C9CBE0071902238369E771A345C5ED590CAB0BCF5C47349557CBE20BE889AA3C1B6E3698934F3B98EB6E3A8FABAE3F97F32F3C99638E3B80CDB7DC80FAE60A308A14354F4FF1FAF2E56DDC74D37DECB3D7E14C9D7209575CF904AFBFF61BB61CEACDD4CFF5371CC7FD0FDCC265979FC3FAE307D404A5B55B3BE4FED0AFD7818B5B5B0FB9B4F7D0A9CDFC73FB3F4AE09F40FE3F88A84F9FC3AAFAB51C7CC6E09EFB7F5F5FC5FBA346B51C7CC1C5D3FA3CF6FC65C651276EC6D8B12DAC5A895CC91F38FEE81B38709FD3B9E9FA17F8ECD3C57475990288811BB768ED9B62EB1DC773F69CA9DC78C7D99C7EDE41ECBCE7FA4C98DC97DEFD524452DDE0B4C93266E4B6E6297A4A4819369EE7829114393CCDB7DF2EC72F5453C826B58FD2BECE63C5A20C9D6B5C7EFB711D8B7FCBB0E8E7ACCE95685F6DA8F9AC5B59C2A6162F5745295B49211DC328D590EB4EF1C6AB5FF3C30F4BF0FD48B979BE8D69B8140B81E26403D334B10C934063F14B4574A41858E7CCDFADABED16E9D937C6C8F5EBD9718FD1CC38671F6EBC7326175E35955DF75D9F01C32B4954199A4F916C0E3EF9641EF7DDF512A79C701987EC7F2577DDFD29BF2C87D611B0C33E83B9E3C1F3B8EEE6D39934B117CDD56E6B3C084EB73BAC1F7B379D787763E3310DFCFD6FFF6933D092FCA7F5FD77DDF1B061C72607341F7E72DCE7EBB85DBA64D71D371B7AEB2DD7D8F7DC7539FBECB329A90AF8F8A3859C72CAB5ECBDD714669D7721EFBFFF11B96CA10C023F283272D4104E3CF528AEBD6136975F7706538FDB854DB71E46630F0BDF5A8BE974CB8A7710985D18566801A5ED4609CBB2B04C47E03229140A98325F071D7410B535F5E4F31EA611C12B09744114DB4A91E92CCAB5AD26EEA664F52D8292A17B7D303C1CF18065FB94BC1CF17814CFF388C75202AB29B73CE0AD37DFD3333CB9F8E0D8110C1C6CDBD67B8362B1A83EC27EFE45D388F95FAD44408EC0E8D499701E6D54D6048C9BD88FA9C7EFCD95D79DCB8597CC64E619D3D864B309186689643246A198E3E38F3FE6BA1BAEE7F029C7280177097F7CED73342C76DC65236EBEF1626EBDF11A0E3B684F926EA9A232EE1F9E72BC79CD4D07DED2ABD711FDF8E7F6BF49C0FCDFCEFC839FE839E084FE7D5BA7CD8C9AF6873BEDB2F1D5B32F38BEE7BD0F5EC925574CA55FFF1A5E7EE55B4E3AFE5E0EDBEF4E8E3CE412FEF4F2A764D3392CBBC4D8F5FB31EDC43D38E7FCC3B85196E5D22B8E679BED86D3DCC39765EAA2B236472958296BDB26D01852E80CB613E85E0FDB36310C0BAF6496C1689A2E8661943F8B8A4D36DA7464D985DD63AF6D88C60C722A3745634942AB595282CC936B9CCEAE21122F72D8917B70C6394771FAD94770CAE9FB73EA19FB31E38C03D948AE6C634B8C8EAEE5249276B9EFF9F37F259148E8F92178031145BE4C0286A1678B50F87FDD4C7D62EA5A59672B82EB46B14C478451205F48E3F9190C2BADD2541D9B6D359C99671EC45DF7CF61DA493B3165DAF66CB5FD7A446279962E59C507EFFC282B7D253B6E7516A71E77074F3CFA111515959C79EEAE3CF9CCF55C78D191ECB7FFE4CAFE7D2A8F31C87DD9ABD751D757F69A56AD01FCF3F5670984ABF1E7C37FEC5D7DEB61039B9B0FBCD5CAAD796FABAD465D7EE7ED57AC77E59587B3F7DEE31830A0853BEF7885ADB63E9059B32EE34FAFBDCB471F7F59065A2A1567A79DB7E5DEFB6E97C2CD62EBAD3767FD09E3709C089F7F3697B7DFFA50FB6F98F7E342D56AD3147396ACB641A9E0904AD4135A48CF2BCA02061858A0BAAFEF6BA7F8927053BC592876108D97586F542FB6DA6612E9EC3AA2D1A86AC85942202764E54CCBC7300BC4123EBBECBE119B6D3952C01DC296DBACCF469B8C668BAD2770CACCA3D48E2051E1C9DD6D275F6C17E0F2CA3E7797C7113ECED410C23E7DBF541E5378EEFFD47C0D386CE1758EE3108944705C03CBF6F0824EEC48062BD2A510A292CDB618CFFE07EECA8CD38EE3AE7B6E66EAD147D0D2D844349264FEFCE5BCF2EAFB5C7DF51DECB9D7A15C76E1E3343646D971A7D19C7DF6613CF6C84DECB9CB1615112B7F429D697DD7DA3CF5923E7D8E6DE29F1BFFF040EED77AFC88DECD873CDC5A657EB4DF9E938EBEE38E339BAEBEFA68468F7559BCD0E3BAAB5E65BF3DCFE6FA6B9F26CD8685E40000100049444154DB95249B2961BB79C64EACE5D8E9DB71FBBDB338E4D09D658D3C3EFEE0731E7DE025CE3CF95AA61D7911575EFC34575EF40CE79FF528A71D7F07D38EB8960BCE79984FDE594EBEAB92EE7693C0770902035FA5277C03CB72B02C4B96CED7798F68CCC5F3731856866C7E0D95D536D535710CD3C3755D59D02CA1FB1DF856D975AE6F8C5155EBE3992B04FE82801EF0F9E773F9F18779EAAFC498F1FD39E1E4FD319D0E5D67B2D9E61B02221103FCA0547E761004656087E3D087BFBF02A94AD8CA2AA3E3F21E81D6D133A0542A94C7512C78F8BEAF6705EAD52B8F334CA645A226D95C27966DD0DEDE816355E03A31F6DA773BAEB9E11CA69DB03713371C463215A3A33D4BE73A9B679FFA94EDB69CCE25739EE1971FBB686981CB2F3992471FBA9C03F7DDA0B9BE327F462C9FF962449F69A70F1BB6B7FBFB40FF317F862BF2DF3CF3FF9EC7F76D3EB5F7A0A613EE71FCEE37470CE9B9FF85E79D5A73E1ACE3D86AB3118A31E1CEDB9E63DF7D0FE0B65BEF61FEC26598864D34EA3079C331E54CF3B9E71FCB0E3B4DA2B222C6A2454BB8EACA1B9933FB1A29DF1BFCF4BDDCE75C9CCE36C874D944AC46F2E924EB96C3979F2EE1BCB36EE0B4532EE39B2F1753CC4770ED4A1C3B8EEF4BF90329BF1110C6B78661C85A66300C4320C9E148554DCB239EB0E9EA6E2F0325168B9541532A7AA4D3791450922F74ABAF82C018F0E5E73F71E94537A9B67B8192653FE89E1C9B6C3E9A9B6EBB80F32F98C90E3B6E2D373BA6BE2DDD534270D67D9EF694DDEDF2C1FFC78F5C2E831F14CAD7962DB13C11530933021B047CD3B4CBE32B16F34422313EFAF073669F7B05D34F388F87EF7F962FE5B5A07CC236DB6ECAACF36772DEEC53D96EA7CDA9A94FD1D6B98EB56B3A79EA899738E2D06339FFECBB58BB3A60F89046669D7D1077DC7A09438737374723A54B4BEDF1EF06F59A7208204AE21F6E33FFD1663CA4C799B5AD7547DF6E19ED737BF4B20EBBF0A2A36AEFBD7B0E3BEC3C8C7C06EEB9ED3DF6D8793AD75DF9381D1D2645BF48B22A60B36D8770DE454770FA398731724C2B559551328A8DEFB9F329CE10283FFBE0372246BDFA70A549AEAC9429C059E556F2D384AEAAEF1918A52809B781DF7E5AC345B36EE2A5E73F62D17C815296194C01AD841FE4F1FDD09A42105ADA5825C96415D96C114764E21B9EAC724AD71405BA9248204244892EDB8A118B54839FD0BE512412E10FCF7E2A73D9A84C7705AFBEFC3E21F093298BD65E150C1BD12A0007EA374B5189ADD0A50E5DE3305E0F6495434B1F82B1DCFE5F14C5B4C0304085718DC5533F1E4A70E37B260691F2F81D3B816546E9EA2870EF5D4F08BCF3F95959F6C71F7E9359675DC31933E6A8A67C33CB972D2ACBF6A419FB70E58DA7B0CFC19B2A3118574CDF4E366DF0C423AF73F0BE2770DB8D4FB34E801E37A999479EBB98E34FDB935EBD6B069432C5FB86B69CFCDD80A6E99BF10FB699FF48F3EDDB78DC149F8E2FEBAAADA376DD6D93AA1B6FB9983DF79E4C4585C99F5EFC91638F399FABAFBC9DE54B3BF16451E28A3DB7DB6913665F7812A79C76302304E054A5856106AC5CD6C69DB73EC6D38FBE8197AF94154F90CF423C9EC0300C4A5E81DFAD9527F737B44611812821D014A5E4168E5CCBEECE801BAFBB9F0FDEFD96F0D824562600F005688F104C11372EC228D2DD952711AF20AC4387EE7647C75A81D090A52E68098DF2F91040BFCC5BC6179FFEC6DC4F97F2E5274BF9FCE3F9527A5FCFAB62E9E2357476A6C9E6D244623EA69D25B4F09188A33E7C11832F20E6CBCF0D416D1886CEFF7FBFFE725D38D6F04A4B6141D84CD3523F94FBD44FED4B8472ABACACC6B6A394942330494129C6F2451DBCFAE207CC3C7516F7DFF758D90B69684A71E431FB70D11533D9E7A01D14D73B446251162D59C9CD37DFCF21071DCF538FBC2FCFC45368B32D0F3C743553A6EE4F326E0C0D4AD9D787F43CFEB9FE2D87F70CC7F48FD0FE2180DCBBE59831435A8F995B11CBDDD1D2839E77DD3B878B2E3F84018363CA9AC251532EE1F4D32EE3BBEF16E21B0ED952B712456354D39CCD7127EFCBC8F1CD3A2FAB19965A6455BBD605DC7CCD63BCFAFC5714333598410D816AB0F184AC74B60D3FC89248C408C2D8D7B3082D65A9E4972D96E35865A017F22559D224AE51CD5DB73EC11F9E7B8B42DEA29447D75B84C9AC3011E6FB26862C9B2DAB562C816585A0035BE02BFA5EF9BA62B1806507BACE64D5F21C575C723FE79C7E0B975C702FDD9D90885511A89F35AB7F8F4D2D53634384A27106E1BE9CD8F2B02CE37FE9BC61FCFF8F7F3F696A1736EDFEC52B047010FCFF4FFCFE3E3C1160982207B9DD61D20B334B2C6E72EC714752539B94FB9F4192C0B5E2908F534C57D2BE22C6630F7CA07AFC057CF4D1B722D3023DFB2739E4A82DB9F1EEB3D969AF49981130EC4AE6FFE62994798403F73E934F3E5843753D9C72E6B6DCF3C8856CB8E900D32F75EEA2477F35B065CA4CFE01B6FF7D65FE074DBA4F9FC3A2BD9BA6DE6095726FA612A551071FBA030F3E783DC3D6AB553C09B7DEF22C7BEC79389F7EF23D1DE92C25ADFCF0517DB9E092D338EDEC2369EEE91289A7297A6DB290391C65648B799377DFF89C0FDFFD1ED3AF2499A8A5ABAB4B96AD280FB44304309CED779E407DB345A222289F0FDD6A4B002C160281D5C7B65C49D9209F2BC958C5B0CD4A65645F62C1AFABE5225790EE2E90CDE465B95C81D3D2B5BF37C33031A4FEA6A9BD8E912B9ECDE670DD08F97C9E708B4412AC5ED92957D4D4A77142D086D7E555AECA66F3EA3FA673B62CB8C68B17DEF2EF6B818926FEFFD2874F24A2677979915B5EC02ED0D85CCDD06103E4B9B81A4349B9038507058BFAAA5E643A2D4A99046D6B0CAEB8F4169E7DFA15729A574CA5B27885CF6147EDC945579CC5A65B6C4024E91212DBC2F96B39EAC853B9E28A4758BABC40BF4131AEB87A0633661E468F16B7DAF4BA2F1FD272D487837A9EB4FEFFCB20FF479CD62AFC8F98C7FF3689A1434F5CCFCAF35D32963BBEB125A8BCE5EED94C3B790F9A7B59FCF0FD2AB6DBE2306EBDFE49BABB90059682B55473CE9CE95C7CE5294CDEA23F46740DBEBD06C3CA0AC4456C2B42774751CAE671D71D8FCA7246085DD9B0769BAAF2A8AC2B70FE45C730EBD22338F1F4DDB8FE8E199C31EB502AEA3434274F6058EA2B8A632705469788123F966509AC110A39839CC671D9853790EE32281522545536C8CDF57473F8F2F5236C60180686C06CE04060117113B2F4018984DC54103872C493163E690AA54E014161829FD7E731847F32D96E01A040484A8661E88EBFF6153E3F6C7FB9FE2FC7A10AA985802E7FA4F3865AF9188DCD2324B230EE36CC401E84435D5D0DE1B1611844227102DDBB7AF56A2A52550A3B4CCDDF917C93DC75FB33BCFCE227A4D336B144A5A65B60F4843E9C74DADE5C7CF551F4E86760987932DD018FDEF7367BEC781CCF3DF5193592F941476CC6B32F5FC3E8F55B755F7A623E9BFDA077CBF42B5A5B4F8EF13F7033FF07CE89BECDC71C955DDDFE7A22E2F7DB73F72D78F8D1DB1937A107DDE94019D33B38FC901349B77B52204B0A9FE5C8A3F7E1D2ABCE668B6DC65232DAC915D6603939012687271038962DE50A709D38F7DEFD08F2640598404A18232CAB14BD765A7BD632625C3F7C43D6DB5A4D654D89B1137A73CEACE3E9DBBF9162292D51FB526A5F7BC80A509665AA9F9200694B81232C5BD2A1F8F6271AEB7BB16AD56A81DC264C22A1E4962E226CBF03C0D2B13E531CEF7901816F90EECE51766B8D0CEB4F1CC4CEBB6DC8C021F5A42A1D4AB288618BC55DDC885C5EF5E7799EE6E7F0EFDFFEAC422178C34638BFB0853D87F3F344201AABFC83F04C5149B54C264341A185695A8431BFABBA732C96A0A8CC7BA070C4F0033C95B302AFC4A2458B88D80E5EA148A190D3F96E62150161BE62CEC5D339E6F8834855444032F08B3673CEBB4C1581AB58BB661DC9AA1857DF7429A79E7E8C3CA4845DF2BA6744ECD2A77DFB1EBD493896FF49EDCFABF03F634A03069C10E95577E40371C7BFA57FDF9A86ABAE3E87F32F3E94961E2EEFBEBD98FDF63E89C71E7E977C264EA8C82347F7E3C1C7AE608F7D37D04243577A298E5DC00DF5CE83A89390ED73F18B161137CECA956BF8ECB3CFA45005A22AFB144A59C2D24B51816DDF01B2E2BADAB66D0C2B90ABBE1C279667E8C816E65C3C835EFDEA2906694CD7A7E087F7E508C8631881002B40F9114C23C1D75FFD44674756E75C01C0074ABAC603A384B4155F77854D6FCA2F473177369B55C2AE0AC7B5E9D5B786B3CF3B86134ED94B21C209D43746B11D4FE3CC114F587841376E34005973023D57D6B0DCD15FFD231CD35FDABFBC497D86AEBA48028DB2FC89FAB61503DB568C5CD683C0C5C0A5BBABA063874019F9C030C8978A60DA65B926921102B39BEA3A1831BA915D779F84EDA4711D43EB1117AF4558B7AA83EECE2EEAEA536CB7E364EEBAEF72860EAFC12FB5E12863FFD2B39F71E09E67F1E13B8B48283979C0E11B73ED6DE74936298AB9F470AFDB7B6968EBB4D3CB63FC1FF2C3FC1F320FFAF69DD298748357A3F1EC412346F7B4AEBFF112B6D86A20EB56C345B3EF66E6F439CCFF650521E35756C5A5E84772C6D95365390362C922353521700A58A62F4019B2C01EB94C4920B6A5440932E9129DED39BA65F9C0C60F7539083F8BEBF3A44A276BF14A069E2C432E5750B92841E8DE7A410715D5306BCE4902554CD6BE9D1094959595FFCB02599623057728167C3EF9F88BF218C3EF450702312130C2A6DE428BEBEBC1FE9F9353E85C516452599528C7E961961CA388256F02AB934445911D77DE94C0E8C6760B6C3069A49E9D2797EB269C43B1A01D66F8E3DFD0C25B422184FBB0E9F82F16B9BC0FCF199A4B8090A9BD8165DA98A6A9CC793BB608083916BEE660DA862C73012762D2D5BD8644D2E49A6BE670E9A567D1B7772D81D745A0C45E575B974A502F30FBAC2B38F5C4395C76C18D7C33F727E2D108975F7101A79F7122D5F59522E3983C9A1CC74C3D9359E7DEACF9C2E89155DC75D795ECB4C3864AFEF909C32F5C3ABCCFD14FD70F3B36C9FF80EDDFB38A7F33D31FD078C244339F79275F5AB9C9BE876CCEF5779EC3C09151BEF921C369336EE60959E1749B4F653CC9461B0EE6922B4F608B1D0651DDEC1389FAE4B269BA3ADBC5E89ED45ADAE559D86694B89BC29535C9741649442A58B3B28D5CDE90A2D549E14AD84E25B99C2BC5F459B674ADC0AEFB8D08A96415250F4A52BE44852D57B040555D89030ED98A482CA7FB0256AFED2616A92B03B8B3BD0BDB76709C88FACB6118814A44DD22853C81B2CA48D9C1240472E849842DF404308B84E5A342314D2C6E633B26B63C02D775CB59E14814860CEF41249EA55264326EFD21382EEAC7C090654C266A40FDEA875EE6FFADE9EDFFD32B04E95FDAFFF6B90F65CF41E00DAFD1E8C3B17A7E9148C4C6304B924B9674A64DD7E5F4E822861388AE8A6015C8173BCBDE426BAF7A1A1AAB05E082C8318F6B5BA2CE80C69A4695D47EE4B71F3B58F063890FDF58C64567DDC999A75EC1975F7CABF8792457DE349BF537192A9947451C715E7BFE0B76DE7C1A5F7FBC92BE3D4CAEBEE6088E3D610FA21505916AE7EEF174E6FDFF097F572C5C3DFE9EB7013D8EDD2BE6161FAF489983CE9F7D1A279F32858A0A78EBED051C73CC74DE7AEB3D29AF8D657EA3AF75000010004944415417D977FF6D9879C651727393A4AA4D01AD0B3F2812967A1C3B22658B518E390383D07284F15B089E3031149EEFEACC96AD66777786EAEA5AC5B9524601A1B2B29695CBDB79E7AD4FC9676D118341A072942D507576AD054340AA31D878B3510C1CDC837CA193542A49182F0AB33A4EC90328EAD91E61FC8869E1683C1896A020E01980A93E0D1DCBE2CB28AB7F118E5CD740D786630BB3D6863A0BF761163D954A292ECFE979CDDC76E765DC70CB058C1E3B4809B0BC5C6C3DAFE80B5059F5AF67182289B0EF32F87C3D2C6CDAFD8B973E467E2D7A041AC59FF73A2C938CAE2FDF1BBEFF8B4AFD7ECE756D7C0D389467180387C7E15541E06BFE591CCD2BF410424047930E8659D07A41C43515CFDB84F7852DFCEAE7DA351DECB0ED6E9255043F9FC0F4AA2964A37CFFF5422EBDE86695A3AE08BBE69499C773C249876358394AC53C5D6D194E3EE10CEEBBEB153D0F8E9CB223F73F741BF54D31F5D13DD2324BEF0C1870F4A4F2CD7FA73FFE22F5BFCBE10FEB31ED4CDB68BF67BDB1CD3DEF79E07A76DF753C6D2BE192D9CF307DDA45B4ADCE134BF98C185FC7EC2B8EE4A0A95B12ABCC6308D4A1424A970882005F4D39235940037D48081A5F76229095309C12E8FA6290A7E01588BA6E39F952907BEA460C4CAB24852C12FE11BB07EE7B861FBE5D2A65A995C58B11280634AD40D77884D628917439F3EC53E4625748FD4522CA2C9B3AF294C8092DA565FB98A65DBECF37626024C87BDAE9435F40311D5B96BAC86AD583218AA1CF7D3F8AA54C784900B79C086D1D1D84F5655FB5195B618213CDD2A3779C9A4693C0EA928BED90CE8B344C70A2AE6669945BD87FD802337CA04FB899F27D0D9145D84C09CB909C4CC5C186C6ACDE08F784163874FD751D0A3582B2EDB4C2DBCBCDD37DA665512A05A0983CEE56B27CC96A793AF2404C47E702A29A9F1126B80A79027920C9948B617922DA126E3422C2C96B8E11013CA1F97B0486AD79581A4589B07FDBAEA07D8DCD8F5FADE5F863CEE28B4F3E67CBAD4772D36DA72BBC1A4C185674B495B84EB5FF534FB99FDF7E29326040ACFC2592EDB6194DD2C9F6378BFEF32D8D87EF5A1EF4DFE10FF3EF70CCE5210F6B9A32DB32BACFD872AB31C97B1E388FC183ABF9F6EB2C07EF7F22CF3CF10A99EE349640B8EFFE3B70CEF927A9BE3B8AF6EE2552E62C329472871543C692528A727704DAC910F37B0B15D9D7B12FAB9B16D04B849624954A505262A6542A60185263EDF3427048061137A918BAC86D373F4CBAD3A49877087F2531168BD39DEEA0B36B0DB6DCC8BAFA0A36DC687D020A388E81E71589441C72F98C923D391A1AEA74CEC31430420B167E532C97CB137EE531ADFAF2A2F9CBF14B269669CAFAE7749D455EC08CB831ED3D3A14C7BFFDE61764BB1D224E8DC68D5A01AF94A1A4ECB5A6896BD9186649EF33EA2720FC1E888541D88C5010A07710CE8B7013898827C2233CC3D4D84DED8DF2BE7CB2FC235425B5308986F6E5739261E095FB31D43B027A51B574DFD3BDE1573835C77CCE93EB1CD33506A167117E85B4AAAA8AEEEE6EC2E3AECE1CF158ADE696E0ABAF1672FD0D77611A2E8119500CB4964AE465B26D1822204B13E96C6BE7F9679F82204DAF5E159C79CED1CCBE603A894A17DB7678F9A5B754779ECEBC9F3A696DA9E4BAEBCF66CFBD77C02157571571EEEED970C8B1C0DFDDF61789FFDD0CBC4F9FC3A2FD7B1C72AB53B1F6B42927EE5471D9D5335045833F3CF70B271E773E4B16AFA650EC66C0900AE65C7C1C071CB42B5A3F3A3BD3A492B5E579FA4189783C2EE52896DF97FD4429AB565F87815A783A148D29654A10488B43F7BBB6B656EF2304A16512902CD3211E8911B12214F23E5EC9E6D79F9773F185D792EB366569AA40F17642A5956432218B12E0382663C78E22F03CC2F8D1D6FB6229A73E7D8D2FCE9041FD88C8AD34E562BA52CEBCDCF8845341A62DE00F4FBDC10D57DD866B4450F6954AC5DF9ECA5AB188A5FE8A58CA0A27DD161EBAFB656EB8FA295E7BE95B8C42152615D85612CB70741CC2D5C3220B7E178E9F512B60693C96DC12CBB7B07C13E184DFAD6D8940B2910828991625C3A2603A6A2E051142200B4C08DE3F3723D06D6AFC790BF0085BF836945B369B13B140E8AD84E187652530CD3861E22DE2C645C01EA611A5AAAA96F06BA9211975B7BBDC7AC3739C76F235187E25A5A2A135CECA73CA10386D0C1A51CD8E7B8EA1477F9BAA0693C99BAC4F39132E60178D3646ACDFC455D79F424D8347E8F5B4ADCDB3FF5EA770E76DEF91F7E1CC598795C19E8C7B3575B1AAEB06361E770E7F679BF9F734DE01034EA84892B8BFA1367AE8A9674C8D1D7FF23E144AF0D493EF71FACCF394B0CA96933E03073773DEF927967F7FD78DFA14A5259E5C3BDB8A48818C328042A5F2640D094D7059085A51439D850D1D873649162490524B63A47C3E55D51502A3552686A2D823EC236C1DA13BABF7213938569477DFF98CE79E799DCE36936CDA013F26A07BE5F8D70F0AAA7B2688B8510CC39255F1A44C399C2864729D0C1F3508C3CAE9FA4E2CCB1319B86455AE79E0DE2778E0CE27E9585720DB51A4229ED27C3B89466C4C5D5792B50DC722078195AB32BC29AB7CD5D5B7D1A17B43CB8E6112689EA56280A7F8183FC0D2EA07CA11E07B207222442B3AA9563ED4F5A178C2FBC2F7BFEFC37E4C5D6A96FBD325FFB757787F78EACF7B595DD4C2B91A1A43262320FFF971E839811E10FE324898780B4B548108A1AEB6995C064AF9284B167473EE59D7F0CA4B1FEB6A253F244BCBB2B4CE26613560FC0603B8EEA6594C3B714FAEBDF11CEEB9FF5A59D89D94F788E0FBBEA655224C68D63638DC7CDBC56CBCE9183C3F473EE773DB2DF773F9E58FD1DE06DBED30962BAE9C4555D2B1ED52F1DC412D275DB9D9667F3FFF6BC69FA5CDDFFCD6B7EF498D763A78226A17F6BEF8E233A3FBEDBF1DEDED70F105B7CB02DE801B3129786BD87ABB719C37E7787AF4AA249E34C8E63AA8AA4ECA92C6085D504356C9903D0ACB366EC4A2BC4999C0D761492DDC6B17BEA454D94C514A1127FC32425D5D357D07F4C2373C648C9079C0B21C92C924551551259732228D3C3137C5C3F7BDC88D573F4AB63D25C3568763A68847135846A032D8CF65252BFA01BE6560275C7CB988A9FA2863260CC237BB30AC0C86DC5F5FCA68FA0EAB1677621613D87E2571B7162F1F2119AD249DED1619E4B0221AB75BC254DC1E4B4429E163BA862AD5190A4616DF288069A84F17D38A63D9092C2BA6673978968567AA857BC3C4530B64697F6FFCAFCD407D063E965A18335B41F851090CEFCF4D63D03520B5127811111A8603F214344BED6DC2AF9EFEE573C33070B56E9E08352B8047DC84ACADCF6FBF2E66F9D2349F7F329FB3CEBC866FBF59463E87C82F4158DACBE5D3242A7CA61CBD17B32F3A19279EC18EE635DF2C9184666E76E31B798DC910E02B955C0CA8A84AE9F302279D7228474EDD55F717C9E53B79EAB13F72F6193720D13069839EDC7AFB05F4E8299FA8D475EAA2EF575CC7DFC966FE3D8CB377EF839AE95EF7687D9DB9CD8D37CE5109A90F6B57C2ECB3AFE3B9A7DF1440AA31AC3C7BEFB739A79C7628F54D11422B955559C98D58747777D29DEED4547D2CB98566E8165BA6D85A0AA8B3E5970046B9E99C21850C1511B30CE252D1C3D2F51555D132DB97FC2E2CBB846906A4CBFD52B6B6D9EE2CAE1BC734E2727593BCFDC657DC78DDA37CF8EE3C329D713AD65A7CFAD18FBCFCC737C986DF7B566C6C989E14AD1BA478871EBE0F0D8D95985689F0CB1D218803DF92B58E70C45187326CF42052750E9EDB45D15A43DE58851BEB2EB75832AB7D460496A277FF5A36D96C1C272B7B5B5D1B271A3308935881E255537337B064954B1472458DD5C1904C7480610480AFF697972991D86AA6C04BB9D902B1AD4B1C4FE7B437CA72327443D8B4C3D48FF083DF5BD867A004963A01793B612EC0D0730CC90ED14D26D385EDF8C4131111619E78AC924F3FFE96A38E38958BE6DCC4D2C51D1044701C87EECC5AEC488EADB6599F0B2E9A29D29E4826BF4AE3CF11261E0D119F1BD1D34ADD8AFFB39223A4BB4B9AAB8B65C6145E68EF14D87DAF2D9972CC1E84563AABD0E5DDD73FE68843CE63D94A8F81C3635C71CD990C1BDE40CCCD1FDBDA70F86DE3C6FDEDFFB7B3A1D4F9ABB6FFA68BFAB71CDB3352329FEE3730BED9038F5FCA7AE39B58DB06D3A75DCA3B2FFF86E95597ADDB59E71ECB41876F0BD63A30BBE53E178946E3845F9248A622C41302805F28CFC230A4C88A0943573454C4DF1B185252CA8A1CA04ECACD9295CA1772520A297EB18BF1EB0F2F7FB1A264A4A59EDD24928E94A680A9B82E1EADA6903635A6B8F6EAC14BF0CE6B5F71D5C50F32E5C0F339F2C0595C76D1FDFC3A6F75796C5E314350CC12770C36DC60243B6EB319785902C50B61FC58C81904B28CA66BD07B482D675F7634D73D702AB73F753A773C7F16D73F7022F73C7C0EB72A3B7BFF431772DF831771D955D3B9F2DAD3CB499E891307E33A9AB332EEE1B37CB994A8997AEF88ACA2AE8B5F32D40202BF04410943B33204304B38B41456D89E232FC0C6F6D474CEF5206C9112382547B1750C43F3C48F812CAF662DB9852F5D20720ACB4981A179922124AB7CA15BC05327A64F482E6E44FD443C3ABB974AC6458A0553C9428BA2BC8F921753E8502192EC16D9B5D3D0ECB2F31E6339F1D4BD1830B841FDE4485544306D837685371806E97497FAF104EC407A512216ADD0BAA658B2B09BF675455DEB809D63C7DD37E0B4338EA05AEB173323B2FEBF32E5A899FCB2B88BD11B3573C39DE792A8ECA42AE24DED5C6ADCCEDFF866FE2D8F6F68EFE9CD4ED0FD68FFBEB5132FBCF4146A9A23AC6EEB62E68CF3F8FECBDFA4F3010D8DD5CC38FD18266D3812C314E06C294349D94CDBFC7D216311D2990EB17D9A68D4C697B286492647250FB034FD5004613374FCBFBF32990CC964B4AC1C9E1243A1521E75F40144624529455EFD169046128944451EE0D811B987084071F023DA57B26E7581B63501F974427133D86625BE2C5A8087E3141939B20F871DB137E1DFD0725D8B2008B0CC2811B7429F4795A8EBC616D843CB5A5B179782D984BF17DDAF7F0F6AEB2AE9D1DC2CAB1328A6F459BD720DF37EFC998F3EF8942F3EFF9EF7DEFC9A0FDFFE89CF3E5CC0DC4F96F0DD974B99F7DD6A96CECFB276B9943D5B8997D378F22911480C4A5101D305594143E3270467796F63AA365E96902C2B61338BE5B7FFD71FBEDEAA892820DC97341F4F84A4A679954A02B8AE085FE13C3D114820F2B01D4B3834243B9F9492927EC911394A96A5126E34A0DFC03A0E397C07A61EBB07A96A4F221760559528A87250F28A22D498D63FD03A0592158A83F38463CCE5B2AC5AB586638F3985A38E3C99AB2EBF8D1FBE5B803A60DC98E15C74C199F4EED520393B2C5CB49C934E3E9BAFBE5E49B23ACED3CF3EC0E0410DD4248CC3FA551D7527EC6DF137BA997FA3E36278EBC9354129FD484B8FC4E43089B1C14683E8CE153865FA657CFCD17C1C01B55EB5D139174D5169698016B12470D862DF38A135F30558CBF6B5A039C2BD69063A2E48A1F2529840D7186A5A17C57184AD2C887F290E5F677C6C01AB50CAEBDE1C8EE2D010C8ADBDAAB8EC8A73147F81218B8994BEF4679D0E9359A6E50BD41E8114D75392CD12E3078AC34B25AF7CBD8180E247B12D97DE1F636AF6000010004944415483EA38E9CCC368EC9920AA983E1F5A64D322CC8287D7E533812C7615D98E808E9579167EBF8EEF3F5CC29F9EFA82DBAE788AB3A6DFC4C17B9FC3C17B9D2D8B3F87538FBD92734FBD910BCFBD8BF3CFBC874BCE7B8A0BCF7A860BCE08DBD39C7DF203CC987607D30EBB8123F6BD8CFD773F8719C75DCF75973EC3938F7CC4076FCFE7E71FDA443C1E5D6994FDB5413175B660C895B7299826394364E966F09C6E892E2DB8760119C93F836507650FC5F77D2CCB21972D89CC925AAF3845F51126DB02850B81ACBDEF497AB64DA0F7882C4C2386CC3F0511268ABB0D35F123A1BCA7CFD89F3DF7DB44BE4207B6D6012BA7E76431351EC776F1BCBC483A8FE59822D712252D88A5F5B7E49164B21D64D205325D36AFFFF13B2E9E752F4F3CF43659794F2347F6E3F433A7D0BB5FA5EEB5F8F9E74EF6DDFF747EFDAD93FA9618B7DE71298D2D26B6913F72786BFF6BF91BDDCCBFC57135361E9CF0E9BABBA13EB6E995D7CEA6DF901ABEFC7C21474F9949F8BF36840AD0AB5F3DE7CC39969E2AEC1B76278E6BC872569695C25055D054F62297EF86B265E05F6C01BF9F0BA71E3683F2568EF5C2A3F05CB80F9B8F2F8BE1852EB9FA0915C371437017193CAC07E1DF6BAE6DB0A458190C4BCD2C50924285A4117E6532A040784FA198261235314C5F445290E5ED209E842DB6DD4089B9197219ABF4795464E190CF4531A9A5ABDDE6B53F7ECEDDB73CCD1517DDC619D32F61FA31E773CAB1739873F675DC75D3E33CFFD4BB7CF3F55256ADF595F0AA917DAFA6E025C89522640A16B94254EFABF4BC6A1D872D45AE5841A69424AB7DD8BABA23FCF0FD6AFEF8D2E7DC73D71F9975DE4D1C3BED3CA64E3D83D3665EC4AC73AFE18ACBEFE483F7E6B17C495E71630F79E092B397C42BC94A9B9604151089B8580A4372B91C9595954454D7CEAAD4944A5509CC45595A48242AE8ECC8502CFA384E4CA416CED71769057A1FD5DA19EAC3A4AB7B8DE413500ADAD952F1F00D375FC8D0F57A29CFB19ACAAA386192CA76201275D4874DF84DBB30860EFF2E58489EB1588C8818A010FE8695615391AAD4751A9F91D4D853AC5B65F0D07DAF72E1F937D2D19E5602B307E7CE9ACED061FD44468E4A7B31669C7C313F7CDB455DB3C565D7CC61D4D8FE1A77FBB4DE0D275FC9DFE066FEAD8D699C120BD5B6756745B5B7EB39738E63D898067EF92DA3D8F25E7EFDBE93CE75DD8C58AF3FA79E7938FD8757114B16C1CC96E3A84C3AA7E918D86279CFCFE3BAB2263A23B3A19F969AA116BE02FDF8DDE22268A177083E284B8D96BCDC04DC10F04EB9A60B5E50A2E41709E44EE64B5D9876960993FB71F98DC7B2C166F514AD65E06488C62C813943A1D4015617A5A08D784AF719DD74A59711AB2C32627C33071DB51927CDD897DAFA38F9ACC7BAD5253EFD60112F3DF73DA79F723B07EF771E575DF624CF3CF529AFBF3AAFAC54EB563A143215047283ED2049249AA2E044294423C8B8D02112C9B945FC946650096655809F504B06780901261E908B17D44A64E21EB98847296282EBE2C995C7AE00AB46A06A60ED5A8F9F7F5CCDA71FFDC6076FFDC225E7DECBD1075DCCD1075CCC93F77CCAC7AF2CA3D85647AE2B045394F0CB2AA61121E226CAE0289504563B261017300C8B82128625D5A94BAA63590271B1E063E999D1683D6EA49A8CBCADC0F2644DB3242B2CAAEB7D25EBF6E3E8E376A7AED12594BDADFB4AA5122158432B9E93DC02DF2111AFA6A0BC82653938B688A0B35DE4E0934CD492CF80638858EC14AE9DC008A2F8A51841AE9A2F3E592C577A360B162DA3B56F1DB3CE3F91B12AFF45B059F8731B871F3A93CFBE5CCE9051B59C7BC9745AFBC52DC7CA9ED2AFE5A4F3F81BDBCCBFB1F1D0B1A474793412EC79FD8D17B1F9D68358AA38EE94E9B399FBF90272699FB1630772D6B9C7C915EA41C1F3E94EA729168BC4625129B6453AD3A929F9442211426522749B438096F7B63E33D4F40A812AA790F25EEF432087ED7F59E6F05C50B6C8E1916DEBDE3F7FE6BA36252F8B6165696E8D73EAE98771FD4DE7B3EB9E1B93A8C813586D4413390CBB03CBD578AC4EDC584E899A2DB9E2AAF3396FD64C76DB7D5B59966EDE7FF323CE3AF5024E3E6136975D7C07375CFB20EFBFFF1385628A74DE212717BC2805F4DC244581246745C83B11482588D45551D7AF99DE52BE511B8F65C3ED3729B7919347D24F2E63FF517D19BDF17A8CDA6404A3371DC9884D87B3DEC6BFB7E11B0D63B0DA90C9C318B6F118066C309CEA01AD949231D2CA40754B99F37614222916AD58876F45359F043FFFBC9CFBEF7D96CB2EBD8763A69CCB69A75CC61F9EFD506B1327F0529260858012C1202A8E94CC7426127104569BB084572CE524D3828EF3026DA1BC766175C1760291634132CD307C64CFF2EF716FBBE3FA84B5E2B6F6654422367E5012404BC46349426B1F716378D281B0596684881B259FCF0BC055B84E82B6B505CCA0867BEF7E9AAECE82BC8174B8948449D06CC6C7322A58B13CCDA93367B3764DA7EE379939F32806281E8F6ACCE19F3E9E3963365FCE5D4DFF21155C73E36C6AEB4C2362E54E1FDAF39869E5CEFE467EFC4D017968EFA9E7565670DCD9E71CE70C1DDECCEA5570CE19D7B2E0A72EBC8245DF5E8D9C78CADEA4AA0A3CF7DCEB9C7FDE2D3C70EF8B5AB07C599CA10B1B4FD858365AB40C8E1D973259FA2C9CE69F5B0868A9993E00C3D351A9DC286F7FB926DC974F4851BCB205B04345366CF2395D6F1852BA00C3F2CBF63C12B7E933B086438FDA9E1BEF3A936B6E399599671DC0B413F662C6194770CDF5E771F703D772F28CA3686CAAE4CBAFBEE6D65B1EE198C3CFE2BA4BEE67DEDC15AC5E9021DB6E1075AB450215740752F298412E5E229F2A51AAB749289EEE2F508EDD7563466CBF21FD371CC1D8ADC73368FDBEB40E6D2CB75EC37AD163704F5A06F4A075700F9A754FAFA1F5F41C5E4BCF6175F418564FF3F07A7A8CA8A769543D83B61A4EC3A4565A37EECBF83D27B3D5113BB2C97EDB3274CB890C9C3C8EAA41228AB1BD715A02D2CE4A8A896E0A91223939F2ABD696F8E9FB2CD75FF62C274DBB8A5967DECE8BCF7E4A7787ADF81342F99BA64946B56EDBF131ED22C552378191255165134900569ACA6A1727A27916D7880C2773C63947D27F502D9819DA3A57124D98E57B2D4B7D3A51C258DBD45AE8022CC3C493ABEEDA1172AAF987C46DE8B342D6A62AD193D75FF94AED4BA256B5C28298C0EA635B594CB380EFFBE4157E747746A467578B885C5A7AD89C75F6810C1D5EADCF33AC5C96E7D4532E66D1920C43D64B31FBC213A8A90BE241B178D1809EC76FAB19FC4DBCCCBF8951681043FB1F7D48B1B4EE94D3CF39DED9739FF5310D38FBF40BF9E2A3AFB14D8B96C60AAEBDFE62FAF6EBCD634F3CCB2DB73CC057CA5C3FFEE88B8A13E71132B42B17B128EBECFB01B168125F9961F87F9862F02FCFF9FC6E95B527DCC2CFC2161E5376D30325AA8A72050D1C2DAE4968E97D2981AFF83908021CC7C48D96087FFFB7BEC9A6EF806A369485DC7B9FDDD872CB2D193060B02C90CF6DB7DEC921871ECD25175DCF8B2FBCCBF29539DAD21666AC9EBC15216D18AC29A4E934F2E40562A3268E559FA276600BBD46F7A74520ADE8554545AF5A7A8D1CC8984DC6336A83610C1EDE9BE6BE1554D41A44156A54569B8ABBA3D4355A3A97A6A2214D55439ECAFA12C95A8B54ADA373116A1A63F8914E223579AA7BF8442ADB89547551DFD365D8C8BE8C9D349C6D76DC80DDF6DD90D3CFDB979BEE9EC15E078CC7B796C8D55D27506608BF3516712B58BC700D5F7CF62337DDF000C71C751657CA62CFFFA503AF90C20C2A29E42C8A85809ADA2A62718B8EAE1572A7570BA0693ABA17128967E5691DA3ACF45ED4D49B64F3EB70DC808ACA18D95C37E94C1BB60381ACB2E779D8B62B99160448AD8AE45F28E608B7682441BACBC3523C3CEFC725E56F6F8525AD204CA869DD33996EC29650DD3AFC73BFBEB2E3C57C84F06F7FCD3AEF4202E5351A9AA3E5DF1F6F684AE21561E5924EA61E75A2C21FD876FB2172C14FC53073D54131775D6BBFA30786CFFDEF6EE67FF700C2E70F683A621F8B8EAB0F3C6CA7AABDF61F437B17CC3AE3013E7DF7171C3F4775658ED3CE3C887885C15B6FCCE389473EA39073C9658BD4D735D0BB577F2C33865712CB3B55E04705B6B0E7707ABE0EC256D23E6CDAA1F381837C60BD09D43C0CED0C2DF45F9A4E965FBE6E3545240501D93422C463292272712D99075BEE76D1CF510AB2F86A6179CA0F724422110C2BCEF2E559DE5792E8F24B1FE08C53AFE5B9A73EA2ABCD2511ED4136E328031BC7ABA8629532BD5D952E76AF6A227D6B490E68A66A602F92BD5A18307E1C35BD7A63554404B208D5CD5554D625B1A4BCD95C9AB6D5CBA1D84EC2CD118F76529DCA31B07F9C51C32B18D037A06F9F2CFDD4FAF4F5E8D9C31421C6D46AE8D9DC4CBFD60686F44832B41906356569A95CC9B09E453618966282ACF6B09E71C60CAE60C2C818E3469668AC9BC71EBBB75099F885FE3D7D9A450CADAD26BEB99A68A228B075934F1B74AE3579F78D5F38FDE49BB878F6C38AFD97D3B62A9C773383068C60C8904144A2BE720725DD9767C2A4019C7FF1316CBCC590F27BCC2C55D5718AC50261F22CFCEA6B321923FCE588F0CB38D1B8964EE41A89C40854BA2A14BB096BD4A98A187965C9237605DF7DBD908B2EBC5A402CE297F25A9F927442CF73532462152AE9754A5E316CC3C109A25A8F12BFFEB298EF7F982F727149561A5C72E9190C965763F8CA612CCD32F3A40B58B716266D3488B32E984E75A333D82E951EEFD76F6A25FFCD9BF9DFFC7C06B54CDD286A79176FBDCDC4DA73CF3B94F64E38F3CC9BF8D3AB1F61FA0EAD3D6BB9EEBA39AC37B23F3FFE388FABAFBA837C26826BA564A91DB6DB7E5BFA0FE88D6D45087C5B0B52248C9962D184F6C5FFDBF4FEE574C3E3B019BA266CE1B10EFFF212A8C190329508FBB24C47FD79656508E3B090CD317C5CD7C43002824057FB31E47BD2B6D2E3E947FFC4C1FB1E47F8EDA43FBDF6293FCF5F45490A5692C558532C51AC4850D1BF17A97E3DE821EBDA7FC248AAC2BAB0E2D48641AD54F5AAA7A6673DD1EA08D1CA8894DEC1B48A8AF5564B99966A5C5D5409DC3D5547EFDD5CCDB07E4D6C3072009B4F1ECA48B9F94B7EFD9C9BAE3D9F21FDEA18D2BF9A217DE30CE81565404B15039BAA18D29262786B84F55A8B8CE8D1CDA4E11E5B8E8BB1D5844A268F48B1F1E816B69E3C90ED3719C6D8F56AA8AF5EA7D8731989F872CD773993371CCAF4930E63CB2D47515DE771ED8D6772E8941DA8ACB7B013929BE4B77A6D8E37DFFA9A8B2EB89D03F63D9EEBAEBE0FD7A9E482D91771E51517B0FFFEDB2BEC38970B2E3B591E404FAC488EA2970133209DEEC6B22CCC50B6F27CF2B98CD6C1950C7C813B8BE35884B1B5617AB2DCBAC584F0EBB4A582CB92855D9C75C6A52C5ED04E316F1215E04D7D6E5A60E8209BCF1189B97A564E44902374EF2331AFFCCDB1652B962AB1E9E389A07BF6AEE18A2BCEA357CF7A2C6CE67EF10307ED7F2CD92CECBDEF78F6D96F7B5C333FBA942FDDC17FF3A6E9FDF78D60488FE306057EE1D6711B0CEF3FEBFC93CA71D5D5173FC3076FFF40AE50225A6173CA99C750599760C5F26EE6CCBE8A52C12374BB73D9BC40643374781F2CB7443E74AD0C87484474AD29E5E5A25AB274104ED186F0ADD3E82700001000494441548B0DE5F8387CAF0BC297DE07B85A4C3543970898C19F5BF83152C6881BD3C2E5B1749BAD1F9ED8DD52192922373E74AB0BF2BD3C25D38252051DAB6C1EBFF77DCE9F7917775CF307CC429D2C429482FA2944D4635D84C6F103E92DE5EFB9D518DC610D34ACD742AAB512431639D6504DA44EC74997EA966A9AFBD4D0BB6F2D8D4D317AB6D43072585F36183B9431C3FB3158E77B35C4E8AFEB46F46E65CC80FE8CE8D34ABF8628D591225FBEF716C5759D7CF8CA47F4AC6AA2310183C27E9216E3FBD4335AAEF4A8D62EFA57FD46DFAA9F69B0BF22E97D4265F00D35F67C5AE21DD447F344837554458BE2ACD5024F9A5822E0A8E30EE7FD8FDFE38147EFE1D9E71F66E49826FA0D353878DA242EBCFE288E99B93BFD556D08921E45C3C027414621C4EBAF7CC259332E5642EF36CDA79E7D0584D67E3122C99C1CDA0C9E611258512C79339812B8D622625B94043C4B75670B073C5B1FE99C2A08965CEF824A7B8E6BC93BF3B08C0A81B89B0B67DF8259AA21C8A7742E45A968A94F8B20286258057CB3282FCAC789C31E076EC679974CE5F853F6E1F8930F64FC8461446336E177074C2720AAFCC4E9E74CA341045854D8B668C11AF57F035E098E99BA33071EB823AE91D97B70CFFFDEDF9832F96FDA86D51F9BB4FCD28DFD07360EBFF8F299445C78EAF1B778E90FAF92CB64894B094E51A2A8556501DFF478E4B167E9EA08F03D07C78E924854D2DDADC5F78A8A95728A996CC298552B2D8B01862949E3E920DCCB3FE62FDBBF3836FE721CEEC3EBFED2C2F7BF5F1FBA76B66DE20505914B17D535298A5A45AF14502AD872CB2AC877BABCF5DA5C8E39FA1CEEB8F36959DF35E28D0AB28649CE4640ADA6CFC87E340F6926D118235AE752DBB38ABE435B69EC5941B35A4BCF1A7AF5AE67409F16860FEAC5E8C1BD182FE0F66BAA6054FF46D61FD69B713A3FA26F0B23FA3533A8B59A9E22B8EAB82917D127E922852A92E9584DD7EA95AC59BA0E2BEFF2F2B32FE37567892AEE26BF92F5FA57521B5F4BCAFD85F4BA77B04ABF524AFF86EDAF22E174E01716D2DD36578AFA1D4E741181BF884CF772B5A21246F5AC5D1BF0C0FDCFB1A962FF85CB16E2266DD6752C03B38364459621C32AD97CEBC19C35EB7001633FC66D38122F0289BA7ADA3305162C5EC3DB6F7FCEF4E9E7F0F8A32FD0B12E4F3E0BB695A018862F96AD045787ACAC8B6959B2BE05A20A65226E12AF606009CC8E1DD1FAFA046640241A2FDF1F756BF9F1FB255C7EC96DFCFCD3723ADB3CF599A254B4D5C053E92B5030D39D6B57BF79AAE4391C73FCFEF2227661D22643D97ABBF515FF6EA8185EF778592211DDE7A505F875F41D50CBF4538ED4DA2741E4FFDA2BEF71FDD54F129460DAB1FBB1C184A1F8D9EC99035B4EDE8AFFA6CDFC6F7A2E39BBF3CA544D61EBF32F3A9EBA460833D437DD702F9D5D6BB1A31D4C3D7E3B868FA9C655D9C61358DF7DE723022FAE85AC16D02DB9981992C90ADADBD23A6F68D13413812D10B71B561E8C82165B92368A3A0E5B417B35D907CA9BAF9F250CF218A1929B79089B32D908E00AC1085B2295A4E417350E538A53A4AD631DD1788C4231C00A2A58F85D8ED3A75DC55517DF477B878F178B914B1AAC8D7692ADF7A81D55479F89BD19BED11025A606316EDC40268D1CC44672A7375C6F0013554E9B3076001346F566FDE12DAC3FA89171BDEB18D95CC1B0DA0413E5D66D32B0171B0BC463E56E0F6FA964688F2A063755D15A17A7B9A582BAFA84C62E391819119ACB534FBC449F96514C397C0645D55A9F79FA09508DB932E5631A0B15CB4A96E6C7607DAFD97712495591CE39E4946328496E457B39EB8AEF317FF95374F9DFB3AA6389C0D49F375F5BC3D9331E55D2A79257FFF41E39297CCE2FB070F9727EFB6D9148C12012748B28320C1960B2C5167D38FAC43D38EFD2990C99381C2F19A1144FD0E545F9757E8EC71EFA8899D36EE6CD177E96E86B4414D5940A45E94325D962B708B3200235B104F292AC6A46252353245E149176673B715D5704A37530AA59B934C3B557DCC5B285ED827A9254B28640F18EE338026504D3763164DD9329878A6A38F7FCA96CB3E32811464606618DC0ED93D0F872F96E72B96E9C888761E5B4D7186863F8A81E9C78F261D8B2D2BEE794BF50F2F107ABA84EC14D379D47636B45DCB44BD7D4D49C50C17FC366FE373C931ECD079FDCD25271E81153F661D4985656AF2E72C461D315FBA5254C9BED779AC496DB8CA3B6DED122062C58F81B25B9B48851B3D934B168421639416815172E582E0B2D450EC1271007524D233C0EFC3F4F2DDCABFD19A0BF9FD4FB10D0BAEEF7F7FA29F75748D5C15F5EA1684C2DB214AAE8E91951226E52E390F27499B4AD33B8FACAFB38F1987359BE5826C58893F7D46F34A0DF7A3D38F0983D9876FAA1EC72C0E66CB3D34436DA743D369C3894C9A307B2FED05E8CEC51CBA0FA2463FBF660BC401A827AF3B183D94AF5DCAD270C67CB7143D874745F06F7686080E2E01E5511AA220129A744CAF549450D923153249615D164298A6C428F64D5EA653CF3EC532C5CB0980FDEFD801E4DCD7C3BF773C9AA934C7A21ED5D5F280CF99ED5AB7EC0B66D7E99D7CECD37BCA632DEA7DC73D77B7CFF7D07EDDD064203D14ACA80729C04538E385709A42E7AB54E62FFFD8E65EB6DB6A1B6A99AC99B6FCE3EFB1FC21BAF7DC29C732E5638E109CC5D38ACA4B62E8B9BE8C2AE28B0E761BB32FD7CC5C292815919A1E446280671962DC971C7CD4F11FE26DBCF3FACA0244249779670F54C4C97782245A7E2E540963A5525A07BC82BB3A94AD6232C13779BCB7F8CEFCC9957F1CB4F6B44040E608B6833787E967CA18B80A212659D94BC1C6ED463CA31FB31724C2FB0DA05F0ACC2051DDA255D9B16A035FEA889E715CACD973B1EF663CA388C16E9EEB1D7F668281A83C905B32EE5BB6F96515905E7CD9989E5E4D713B0AFD200FECB5FE67FF5139B1B0EDE3665DB73C68E1D143D62CA765A15B8F8821B59F0DB6A5C27266BE771E4D4BDE45A5B74747488552D5A5B5BD962EBF589263354D75972983BC9E5BBB438DDFC3C6F81AC4C4442F7B4083E08B08619C8CD3640F69BC0D63E9CA6012158098F75EACF200EA4724110D167FFB2B932CA76B9C5A229E2B12A3AA45CF97C0CDB6AE1C3F71731F5C88B78EDE56FA52209D6A63B51784EA3B2CEB32F3C99F32F3A811D761CC7B65B0F63B7ED27B0ED6623D86283FE6C36A6379387F5645CDF7AC6F4AE6562DF2686D75530BCB682A13511FA55DAF448800EE50A6B2E2290EA5484A86B611A250CB308A6A7C197D47C79129AA714CD3002915B05061AB759A0A2D6E69C592772DA19C73172D410FAF46ED1B8BBC05A21607E45602C231169A2D8D58F734F7F9147EE5FC683F72CA6909EC40FDF54F2FCD30B59B9BC12C3E8A7A45325D19894DEA8E3C5973EE0C30FBF64E9B2657245B7A0DFC0DE0C1EB61EDF7DBF889F7F5C4B3193E0D3773F27C8E571CD0C097953F58AD9935506F11A68E89B60DBFD36E6909376A3CFE806DABD3578B6413663F0C17BDF72D2B1B379F3956F300B3502A98DE1B9BFC7AA2E1A773739E5416C2B463E6DE2E52AB0BC4696FEE671CECC1B58BD0452911E029821D9947022450C2B8B2BF2332D4F608B6B1E01A7CC9CC636DB4F96B5D79AD945F5DF414046B49E15F8BB40DE99E31A18806DBA782513CB8C615A06B6EB71C861BBB3D32E1BEB38CFBAB65522AF4B59BB1CB6D8AA85438FDC59E141DB94FEBD8E3B51B7FF97BECCFFCAA7F569DAAF4F632A717B535D2279EAC927A210885B6F7A8557FEF80115A96AFAF5EFCD2DB75E2BAB1C2D33AB6BD7801F2799A8E2D8E30FE391C76FE1A24B4F9710B312BE143655C5E285ABE868CFE1FB3E86145A374008589597022902DA13583A6703FF72BA81DE87CDD75EE743C0975B78ADDE8740570B3C08BF15640735AC5EEA71E9F9B771C9F9B7906E17887C13CBF51831B63F975F378B871EBE8E4D371949EFD60443FA56D3B336425DCCA3CACC93F04BC4A52E29B344A5ED53EDAA893B2A34930A8D20A6F1872DAA07468C02AE55C296027AB2B4A55201CF2B629A26AE63696F8BE00C9D0B702C13BFE491575E214CC654542455DE19C0FDF7DFCB35D75CC37D773FCCC40D3606C921DD95D193346EB986AB974739E9B81BC97635B0EFBE3338EDB4EB58B5D2E1F9E7BE52AC99E782390F72FB6DAF30FFD71C871D7EAAE2F7416CBCC9866CB7E316A42A1DADC31CBEFA6A2EF37FFB999E3D7BB2DBAE7B3376CC646EB8FE66962C5DA4B5C8E2D879EA6B62F4E955A7B1A6711350DF43EFD76BE0C8530FE140C5A8D522B4A2C0E6C45398468AAB2FBB83B3675EC96F3FADD5BCE27822D968427BC9CD13992D98BF88DB6E7A8039675DCF65B36E5789EB42D6ACCC28DC82CE8E3CD148A59EEDD0D59596C7610A9C594A469A4C6E2553A6EDCBA65B8C95C43302704ED705C4152685BA1371632464FD7D5F3E5D3E8F2A4ED229D45F85D6214256A9EA785CC00EBAD967FF1D68688E83C2B685BFADE5969B1E9261812953776287ED36C4CF779C3172C0F4B1FC176EE67FE1B390B01E8AB8995E575F358BA606838FDE6BE70995694AF96859E0FBEEB70B8994A34509F85035E4E38FBE84DB6F7E92EEAE3C31294134919515A8A1A92589657B643219325D2516FDB6025B355E2330095BE01998824DE0BB20452008F7B68EFFDCF4290215528C40202B370302433F10B875DE30B218E4D5C0F0A27CFDD9728E397CB632EA3F119422C4E4DAA62A0A6CBBCB18EE7F7C0E1337EC4D55A547A3B8A726EAD318810A01B016A85497B17C112B9BC3F14A384640E01708EBC0863226869F27F07352F66E3C3F8D1F84C454C217B83DCF530F6018A1CB68EA3A0B7C0BBF68C82AF94AEA74A39B48245DE20907D78D72C0FE87F3D5D7BFB0666D91AAAA9EBCF5FAD7C49DBE34D48C53C2A8B7DA409E7DF2377EFDD9D6B8B762EBEDB76055DB127E5D348F54450D6FBF35979FBEEBE28567BEE2D4E957F1A35CDEE7FFF0349F7FF586C28745EC7FD0B65C77ED651C71F8A1FCF4C3A77C3DF73D59EB6799F7CB4FD8C928BF2E594077B69D4CF73A1CCDB3A9224573A5282BDB45226553D918C769B0E83DB62787CF3C884DF7D818B3C2A44B592FD3ACE0DB2F1673D139B7F0DEEBDF6B7EBEC29BA23C1E8340EBF2F9E75FF2E273AFF3F5874BF8E4AD79AC5DB14E4033E535B9B8B67427EB4B079244EC7A1CAB023B624A773C76DE7D32BBEFBD09E15F91F1CD0C914804D390DEE50D72692829314849E014F99B4154F2B6B1CC08E9EE02A1FE58A64B98F87444C0A1FE5D7CD969B4283CCAE51C9E78FC4DEEBDFB65C4A11C7DF49ED4D7FACD998EB61BE1DFF16B8FFCEB36F35F77F9BFFDEA7E7D8E3E5C1666F2AEBB6FC1987175AC59A184C35917B27AC55A2A2A938420DE78D3F5310D57C99A57147FDCC26FF33A78FDD5CF59B32A2B97C52F2BB66519343535118FC70904DC40605DBE6C9D841ED5E0CCDFCF05861642C752789DD4CB50FB7F7AF960A89541AD0513C32265217C5FB6E231655503EEBFE319CE3BFD32B9723181A724D2283074481337DF3A878B2F3D1ED3CA904AF924E33EA55C87BCDF9CAEF5F044349ECA648E922E51DBC296B4C3048C068BA918D1B40D3C3DD3D733C32CBB61FAFA2840465760F7B1D1B169E9BDABF30E5EC9901C02C57A019EFA2C09E4A95402470998747A35AB562FE6D75FE773FD75B7624AF12CD3E8D2C76A0000100049444154A1AABA9137DEF898A79FFC5804D9032B18C6F3CFFEC0134F7E4843C320AA6A9B59DBBE9626C5E2538E9EC25E7BEFC794292712F8555A9B12997484D02B8A46A34C3BEE304E38F9601A9BA3D8964F637D155B6F3189934E9CC239E7CEC4899B02631723C70DC7743C5CD7C3A1805DC832B0B99ED6FA3A8AB26C5D5D9DD8099BEADEF5A47A56B1C9AE9B71F4CCA984DF110F1C83826F28E909975C702BB75CF788BC065BFD24E5757832002DA4E255E444E09600671A116CDB9621C8107E8F3BAA2C76204FC9341CBABBD320A21E2D8F69EA71FB53F4D68155901E9588441DC9B28065D8C463D51841428076B1A82FB76C7784B0B9561DF9AC4398688DB81584C49ACB77D2A292E1D6DB6FA27574C88B0C1E7DF845162F08586F783DE79E773CD5296752DFBACAE9FC176D52ADFFFC27D5B61ED343EB737EFF01AD528443B55070ED35F713FEEF0CB69B67F4E89EECB1C756E4A5F8AFBFFC214F3CF41A85EEB8C050A90583471F7896B99F2CE087AF96F1E5273F2B43D92EC020458FE23A2959849FC9E77C224A46852E91699A3A6FE3957294BCBC62234B9028E207054AA55279E13D95232CDBD5E21A988EAD31A571DC12C552469F473596182B16785C75D143BCF8CC471473010479EA1B4D8E3C6A471E7AF422468D6AC2F0BA8928AE72832241B1403296D4732D72E2053B92C28AC4C98B5832025DC134F15C291026791F3C01CDB73CC2DFA80AC11C041ED2180C4DC216506DDF97F7E661FA0186FAB02CCDC930E82AE408BF8B6DC97BF164C933993552FCA5AC5AB54065BA4769EFE864C79DB7239A7070633683868CE5E187DE63F6798F71DFBD5F72DF031F52D7DA976D77DF9E1EAD3D6581DFA7B333A3F558C11773BFC5B022B232CF3079D2E66CB3C52E5424EAA84CD5D0D2DC2480E7F13C59D68441BA6B0D862C6E32612B7791A0A1B5469586C1246BA23831CDAF24C07A1DD8DA5B0273ADBC8516114B2A5A49484ADDF93C69D323AECCFB800DFA71C8F4FDD8EE80ADA895BBDD9D2F8151CD7B6FFCC8A9C75EC6D71F2D2269373071EC868C1B3386505E425CB91F039B409E8DED7894BC8CEE2B8A204BE5314C9CBC1E679D7B3CD1B88765FB2059DA923B92B161E89C65A90F08FF6ACBA71F2EE0EE5B5FE1C88367B3CF6EA7B2C7CEC771F07E33B8E3966779E5C54F98F7C3724A450747930B4963D7DDB761CB1D2612AEE19AE51EE79D790D6BD775B3AD92B59B6D3356AE3A27F4E933BD0FFF059BF95FF00CAA4CEBDCBABA64CF4B2E9B8DE5C2CFBFACE6A5975F23045C4595C9B4E30F225511E3B34FBFE2DAABEE21271057A61A25605782B379FFDDAF997DCEF5CC3CF9326EBCFE1E7EFB75A9CE1B18B8B2D65D7C35F7470A398BB01465DB517DE693979B168D595A3C8F9C4A0A81D252B64C6234E612B22ABA5B9826164DEAF312A1C509BF431D924177A7CFBC6FD631FDF88B98FBD9AFB24A45C26C67630F9B1B6F9DC589A7EC85697B186601DB0C704C4B8A14680C45F2398FF05B66AE005C1259847F96D594E5B523B6E62B3D52AC1C18818E4D3CD18BAF1608A0A61521144E802D5DB3280AC8AA706147A278864597FA5DD99166457B076BBA3B59956E6375E72A655ABB04A8369E7BEE198E3DF6587EF87E1EEB8D1C45538F3A528A4FB7DD7E2B4E993193BBEF7D9CE6A691DC7ACB33EABF8AAD76D8810F3EFD8031EB8F64ECB891B4B7AF618F3D77E3DC73CF65D75D77E7BCF366B3C71E7BD0A74F7F76D9792F11630C4364128D58C42206A1D76088784A02445456301A8F11CEAB478F660CC3209FCD600A280469E12D8B218214A7E0A89A10754C915351FD1554C2CAD1ED65599B5F8BD3E0B2F55E5BB0E794BD1834663859F55D2844E43E17B97CCEEDBCF2DC07924E82A953A73264BDDE22C3769CD0B22A2968484611B9CBC5624EF3CBE244728465A6A98A8B23318F6CAE5D4B5E2ACB3DD03CF2794FE38BD1BEB6C43D773EC3B9675DC545736EE1D1875E63E16F9DF8C524865FC9DAD5799E7CEC156EBFE571669C7C21975E78AB3E6FA39877F48C28874DD9977E831A313015767DC6138FFD01C78693674C0BC9A3B799CB5CC97FC166FE673FA3A1F6C8DDA29677C4EE729FFAF57758B9C2E7F0C34F96E52B114F9872D70E96FB1761DE4FBF11D6914BB914B65925507663599688D3022F4E219BA494AF906073588A6D4CB95486963515AFA47D4D17B3CEBE98F6D55218811B09D5B203B17316536E6BA018D491F218025DB1982797CB49F0969AAB044981982B57AD3B90F239E4D271DE7AED072E3AFF4EB9D516998C474D438CED7619C5EDF79FCBA01149023B435A8AEABA297C3B4ED6B3C87B264E34A558CEA5E8C9C516604DB9BC96E9833C0143A590B099B2EA96C663E9739B00DD40512140AEE4483123E4CD3839B58CE1D2A9112E91755DDAD5CD7259CC95DD393A8B258AA1A6440C7CC7179033AC5EB986D7FEF80ECDCD83193D7A32A9CA6ADABA56D1995951DE3FF9CC635C79CD55DC7DDFBDF4EAD79FF5274DA4B9672B679C7B3A8B96CEE381876EC57695C8BBF4229E7FE659C920C329A79EC8F2E54BF8E5979F993F7F3E9DED6981CFC6D7F37D316036D34DB8799E03565C23B571ED2855A95A5CFDF38B60687AA1A5C4CC0319A2D11211A7482A02312343C4C8121121AEEB584D46963D6F439759A05520DD62CFCD19B7E938751D95B7E093698F71D7CDCFF1D8C37F245955CD31330E61E0E846C278D793B7635949AD55802BC2746345E21569CE55ADB8A9674C4498261235310CCA49AB90BC83628479DFADE682736EE799473E62CD52E47069FD142747CCA4E619480ED93231A79235B4AFF3A48329E5751672E68C1B79EE89CFE8EE30154EF81C316D0FAA64902A2B2A04FA3798FBE55AEA9B50D875B6AA03F69E037A9C329DFFE4CDFCCFECBFB5F5C89AA6EAF8E57D5A6B9CE38EDB4992825B6F7E88AE2E0F04B481437B3269F20684EC78E9C5D7D1D5E1118FD552D0BA8716D2976B691A11023F8A4912CB882BAE2969410C4CD3D6F910E868718AAAE72D10113CC0B2C59D044A4E397642D73884F7FB9EA967080005AF7C6F22919052C545121073A304459378A4816226CECB7FF8945B6F7884D56BBA3105FE2AD5B2B7DC7E7DCEBBE8447AF4AB50DEA340C9F248AA60D8910FC8E4D4A7ED8048A7848025A230AC00DB3629950A58B2C6A1A2851965D3B4711CA73C064FAE6049402E5A8E80EB92365CB2964B46D7AC2B05FCB2662D73E7FFC2D2AE0EDA25908269613B2EF17892CA448C54D4900873AC58BE90E38E3B4EA5903C55152D1C70E0511C7CF0D1ECB3CFA1F4EB3B84CDB6D89C516347F2DCF3CF535D5BC381071EC4D8F113E5152DA0AAA69ABBEEBE9DFBEEBF93E38F3F56567816EFBDF721474D39465ECF0256AC58C1DCB973F9F4D38F4944638419F440808BCAB4BA96592644271AC1726C4AA1A57523E495D00B5D57DBD4BA950CC0C0303456D7C4710D7940163111504AB15652E70C25F72CB3A835CCB266ED5AD27E112369D332A48589DB4C60F39D3727529D24E3D974662D6EBBFB51AEB8FA3A7AF6EDC1A9671E4B4BCF2481D15DF6B2226E4271B18EE57D0D18D4CCD0F57A6ACC197E77B74B84249E524EA1BDAD9B552B322A7BDECCDCCF16CA40C471ED2AE9A7836546F11563FB7A5EC44DE1BA71BA956CADAE6A22ABB2573E13412905EEBBE7199E79EA6562B1184386F666F7BD36579CDEC9EA1559669D738DE6021B6ED49FC913D723EA14A6F76E9CD297FFC4CDFC4FEC9BA8699FEB3AB981B3669F4CC486F7DEFA4996E33DD25D25060C6E61FA69C7CA4531B9FB8EA759B2A85D0C1E279BC96B518A984AA6D821188A3EE1DF5B320C831014D1B8A53DE52D0488699A02A4595E88CF3EFE4575D1AB08B39EED6B0382520ABC4A1CAB5656BC02DB4A2173AA05F5486772848927CB0C40C995B52B8BDC75CBF35C73D9FDA4BB7D529536916437175D793CE75D7C1445AB9BB4401A3809D2B29E6D79B015271A2A4904AE2D8B5C241039198AC3FC2027E5C9A9DF00034BCF8D60D90929BBADACA9856739946365C7A64366ABC3B458E7C3C2CE80EF56A6F97EE55A96E5B26435FFF0D71A737844E43656A52A684826A98B38541B79125E17E9CED5E56F9BB9912445B9A177DCFE38975C7C3B471D791EBFFCD8C615975DCFC9279E424D550D071F78081515559A5F8EF017E90F3BF8280E39E8102A93D552B638D5A97A0E3E64AA5CC26AD6ADED1269A4CA60AE503232936DD79CD2A42A5C32D98EB2EC0CC320A2F588A56CC9D89722A73191DC3D30E5BE7A818D21F2F503073712275CAB44C4C5052AE48E57465DAA921631BB484209AB6424A571C474B345BCC6A5AE7F250327F663F26E1B53D1AF910E434469C7F854A1D4D9E75C8829C2BCF4EA996CB2D510525586409BC789C410FFB37AF55AC25F8EB02C4BA41DA52432F4943331F4ECB5ABBA38E7B42B59F26B1AD7ACC236A222804EDD5712D15A78A500D3881026522DCD211021A5BBB3C4A2099DB3D44C4A4578ECD1A7B9F9BABB484453F2D826D2DA37016684F9BFAEE5E5173F505F283E9F467DADDD1B2F98A347FFA7BDCCFFAC9E7BD41D35C8A270D0B6DB4C64FDF175AA0B7673F1F997D32905A9A9AEE4E8E30E27AA24C98B2FBDC3AB7FFC8882D2F806112C3B20226B93CBA7F1BC5279116C2DB22DA52E16B3140A19B2B9B4C00B112D5A2025779D48992D2356234B16649931FD52AEBCF46E25C53CB943093AD7992C5F9265C5B20E0CA991815D9E764CCA954F1BBAAE93D9675EC68B2FBC49B598375CB08183FBF1DA1BF73366C20844D04412D5E4450C5DB9185D85286D6958D58EDCBEB494D84041A014A140609628191EEB3A3BF86DF90ABEFA71018BD7E6E828B9B495222C4FFBCC5BDDC1673F2FE04F9F7DC6F37F7A9D079E7A8A3B1E7882479F7D818FBF98CBD2D5ABE9CA74A984D3AD7E0BD8EA4FA12049DB2029824B9905E2411711A383DE7DAAD864D30965F777D98AD58416B4A1A1897DF73990C18387128B59F2720CFAF7ED4BB5824653A0CA2B739CCBA639F9E49379F081C779EED99758BDAA9D6FBFFD81ABAEBA86430F3D94175F7A5E8A681213509B9A6BA96B12D8D5D72AF9A091A845E86164949C0C1422445D4BE3F4E8E86823998C5392552DF988C05C0CD3D1670EB6AD63C320E258D8A645DC899170E3D4575710317DAAE5655425640D7379F25A5F3B66E30BD34E53848A81B54CDE7D537A8CEC4F41CF0AC3902F3EFD45C9A5CB58B97225A7CE3C962953F7A1A6C9A2AAD6A0E8B59156F520B4C0A688BEB3B3537A9424956C60CDCA3C575D7E87F4214D3C5A2F3DD2D801D775888864C279F922F658B4429F4198D44A5658185686A2D7495C3A1B049EBCCAB4C82ACE2B7FF848E5B03788C60D2EBFE67C1A1A6BE9EACCAA1E7E139F7FB282D65E70FC0907D15015DDB35FCBB11BE951FF292FF33FA557756A9AD993468F1E5077FA19472032E4EEDB1F65D9022D74DC66C3C9A314A3D591C9E578F2F197148FC4A9506C15FE1179DBF1B0DD12965D22B46CA13BE7F979590399404320177893892A3DC116A84BFC85655D3B45DB5A1FC76826E6F4E1930F1672EA499772C6A9D770CA8997A85DC885E75FCF2F3F2FC6302C5C372A81172874C738FFAC9B98F7FD125983A84A34ED7A6E9E743ACD31D32EE6E4E99730ED982B987EE2CD9C3CF306A6CFB89629D3CEE3DC0BAFE39CF32E5296F37616FFF43D6E50C2D0387D65AF7DD360DE92E53CF3EA3BBCF0EEE7DCFBFC361D376800001000494441549B5CF3E04B5CF7E8CBDCFEE23B3CF5E1D7BCF7DB527E55DCE956261938405667E206AC3F662C3D1B9BA98E4469940B384809ABBEB515B45446A9891824CC82DCE94EBCC24AF2F9C522B40598EE5AC66F3880483C209A3099BCE968B6DB79129B6C3E9AA61E7176D87102575D3D8BD1234670DD55D7F3FCD3CFB04071EFA0FEAD982A0D1D35E5583EFBFC07A61C7502575E7D2D0981E9DDF7FEC4B63B6DC2B32F3EC4B80D8671E555171015884360343737E22B0915893A65D7DA952C957826F002508F86C8C637E45139603806863E0F9BA730C311A810F1461D17D37471EC28BEAC5F5D55A548294F9069A3B92A4665D426FCE5FFBCE1E355B8C47A57D1599165DC2E1BD06BC4403225938A487F96FDEC71D1AC5B59BE6C2D5B6E3F8ECBAF3D9EC38FDE9291E39BD86B9F6DA9A88C6388245C27AAF1C5C9744679FDA56FF8F9DB760A2AAB19BE832F50AA3420A2F16465B3789A4710E62CB2054C0B2C274745758971135B1939B611D3E9C4274B3C96C02B462976A578F8BE3FF2C30FBFE21B0576DD7D7312711FBF6873D5653729442BB0C30EE318D8A73196F08B47F29FB499FF19FDF66D3E7293DA2AF7803D76DB8A44023EFAF8479E7BEE35B15905B54D294E3CF5482AABA23CFDF4D3747476E3C6E2E4F25D38710193368AC65A4950EF13450CBB033799C389A6F1AD0EF2C5760ABEE21EB949966560DAA61623002951225E85AFE44BA96051CA3ACA76E6F8F6CBF92C5FD445FB9AA2147815F94CB86050CC19654B7CF66997B378FE3AB0E27A6E403AC89037732C58B9942FBFFF894FBF5EC0C75F2F65619BCFC27525B5345929615BBE806706F4EDDDA4FAB14121B70ADFEFC42BA595BCCAD3AF5F3FF6DE6F5FF6D8776F264C9EC4A0A14318346C7879DFD8A385AAC67A5A7BB5D2DCD0486D658A78142A23D05011A3A5AA82A6CA2475F138F58914D5221D19022256119B129001631DBEB986C06CC38D78A4339DC4A22E5B6C3E891E3DAAA8A98E48F681C8720D757571A61D7B18871F7110F37EFA8E0FDF7F9FF675ABF9E6EBB97C26AF20741B43AF27168BD0AF7F2F76DE653BBED667CD2D4DCC9E7D1E0D4DF5526A1F4760968A6A9E3E5959F58A648A2AB9ECA6C2076971F938932DE26B9496ED10C8BD967123DC3C854856086ACF246A47B03D0357C7618BEAFEC6CA0A2AD47F41D97843C9C1EAAA14F17894C032A869A9A275482B2461FC961B3062C309ACCEEB39D12A957B7CE6CCBE9A9F7EFA95A6E63AB6DD6922575D7736BB48F74CC92B97CBC8D2C6087FB3AAA3ADC01BAF7D8163D6128D26F1E44D58B657067BE84E8749CA442286152D61C5B24CD8680067CE3A9ABB1FBA8259171CC3C5579CC4838F5E2792D806C32A68AD8350EB685F57E4D9A75F21954AB1C1E4C10A1BEB300C831F7F98CF7BEF7EA467C1D9E74EA7B2D2DEBB7FC3E1934379FC4737F33FBAC3B03FC734A7D5D759557BEE3981CE4EB8FE86BBB02295E2318FDDF7DF06379511FB75F1E5E71F6388CE8B7E1766B49B9A469FF5C635B3FD2EE39972ECEE9C70EADE9C7AF6FE9C75FEC11C7BCA6EEC7FE896F4195823A008306637815304DB22E71509D44F408E6249E7951936025F423690B6CB5246300A31AA1275A4E2099D37E96E0FCA7F6676E1CFCBB5C8BACCB5E9B64A64E2793ADC0CED669668631DD1E67E584DBD596DBB44FAB53278B3098CDF66323BEDBD03FB1FB63B5B6C3F192B9A13A8D792CD2F95D2147064E91A640D6AE336F5C9124DA93C0DC93C7D6B6148739C113D5234C9EBE8917448190615118BBAA44175D2A73AE6531581DA689CFA78257112527A1733B414CA16A3D1FB78644B6B35B50E2CA7842F6F208C736BAB6A696EAAA3A95EF7C935B58C926AC3F305C494C28235025807BBEDBE23F7DE77371F7FF4091FA98D9F309633CF99C1A1871F4C4900FAF0937739E3AC998AA13B38E1B819B434F5D75A197475756159269E32F26618EAB851DADA3B49C693525A8B705CF95C81747709DBAE002381A7F8D2300C8C0041D5C2CF1B44FC0431FDAB4FA4684C26A9F45DEA747D4C52AB8CC7A9A88810717DFC4296AA58944AD7C62E7A542917D1BB6F0FA24D317A4EEACFE443B76175BC40C18C28C19961F6D9B7F3DBBC4E240C5CC9D6F7BB3135FFA81B239B2EE05A36EBD6AC913CD600B60C4286F0EBB5089045AF20A28A62985119893486BB8E934EDF85B32FDC978DB7EE8311594924D5811D5F47457DB7B2D43B71C041BB1089A19C474EDE227C3D777E393CA9698093CF3804C32EA21BB9FCB23BF8E9E70CC3D64FB1D56E1B271CD7398EFF84CDFC8FEEB34FCFE376ADAC8AEC7ADD759722D9F1F187F3F879DE4AD2851CFD06F566A32DD7A750EA542C1A67AFBD76A1B2C660F3AD4773DE05C771E7BD9773F50DE772E22987B0DBDE9BB3C5D663D97CDB914CDE64305BC9753AF0D01DB9FD9EAB9835E7247AF64F1098ED04526ADFA7BCB7EC8068C491C25958868F85516EAEEB689102860E1F426BEF3E2C59B28E0BCEBF99F90BBA291829BC68124FA0316B42E0B61091B5B414C707B28E35BD5BE8337C307DD71B44EFC1BDE933A099D163FA928875D1BBC52111CF4929DAA43406C9588A179E7E51D96F114AAE9B8888C5F63A68AEB119D6A79ABE0D717AC855EC914AD25756B74609ACEA5059A33181D9A5326293702D62B68523701A5260CB3705044333F109824013D5B161811910EE4A459F8E7502B461D3B3472B51CBC1360C7CB9B2A13B3B6CE800295A9A8A2A1B27E2D14BF3193A74300F3DF488E4BF17B7DF760B5B6DB91937DF741D8B17CF67E992050C1A3890C30E3B9C89EB6FA8E7BA02428940A63526CF89109C9A996D45314D07C78E118D24F8FEBB1F79FD4FEFF2EBCF4BE8EEF4C8A44BE5CFCA6316A0108D985A25CB3471357057A419313CEA5315544713C44D8B98651057263BE606986404E64E528E49DC0A7044201605C9DBA245B21CA8D2D3963B8FC3B73BA5071E5D1D0525F66EE1E79F96959F5D519914A967F1FCBC80ED52942CE7FFB688928AF345552F2CCBA214CA48A5AB302E8EC46384FA9A52D2ECC24B4E65DB1DC76BAAEB2806ED44120198794A5E5AB3E856EB64EFFDB6A5B947124B638D29D9D5D95EE2CDD73FC2711C5A7AD4B3E9969315A7A7E529C1A38FBD809691FD0EDC03271AECDFA769CA66FC076FE67F647F75838F48B991C2CC4D361B1B1B3CB886D5CBE0ECD3AF222B37B7B6AE8273669D44652A8661188431E8269B8CE78147AEE4B473F665838DFA90A828C82AB48B543398761EDBF5CAC2732381849725913228FA6B19BB412BD7DE3493BE0393EA3B4D6D55A316C82793CEE1CB5D33A528997C86C02A4A70369DE9D5D4B7C6997EDAB17476E7B9FBDE67F8E5D74EDA32513AEC18764B6F527D8652DD77242D4327D177D4647A8D5C8F1E43FAD032A05104D4A824C93C59558FFEB53655C11A260C8CD1105B2310CD2395708818B5DC7DEB1F9875D6555C70DEE5143269B9707A3E25E24E405D854355CCA22A12A72A5A498FDA661A2BAAA99155AA8AC7A98A555295A851AB262E60BBB623A0185A1E0158B32F0382F0BDA99FAE143D856554C87A5590D69CA2B2E043860C239148115512C9361D2CCB22743793718774D75A962F5F4C3C1E2590CBDBD4D4C29EBBEDCEDD77DECEF9B3CE66CDAA157CFBCD3734D4D6B1DBCEBBB0DDD6DB1178884404A9741E94244B442AC51F51AC20862DAB6A062E719157585578ECF1E708BF093678D0685EFCC39F686C68C553C6CBF3F25ACFBC209C03A3886116CA6B6B3905C256958A92883AC45D8764344265524D9E4CD42A40A91DCBCF90B20D2A1D973A37468F8A28437A24183B38CE3EBB8D64CAD15B942DA5E916F8E597455C73C503E4BA5274B617354F0150446FDB1ABE6F975DDD92BC9AF0CF34D9E5938EE4982011AFD2F5ABB123697927D318BBFE40F2854EC9D6110944C9747B92450CC7AA54470E5A1A5DDBC9C021B5E5B9A5D3592276254F3FFE1AC56C8A58A496BDF6DC91A6C6B8F431903C5E65FE6F457AF58A70CA8C6986BCF7C3F80FDECCFFC8FE8CCEE2E1B6DDBDE17EFBED2421C2134FBE22972CC0B6620C5BAF1735F5B6186A1D49CD24A645735C1FCBED228CF34A7E3B85524719B88191C5B43CB52291A84967D71A42B9A7D31DE57395D50EA92A8F0B2F99C1A69B8D269B598D2BB0B8115BCAEB2811E4515BDBA0FE3C8AAA7BDA5183030ED90D796FDC7DDF93BCFEC6D7ACEB088854D6E12B56EF316600C3361A45EF6103A86FE9419362D7916386B1E1C623597F7C3F860FAEE2B8C37660FDA1D5F4A929326978153D52EBB0BD5FA9A9CE623B69D55FDFE3F557DEA2477D0F3AD6AEE1BBAFDFD6E22FC736DAF10A2B09D42C6F2D51B2C4A4DC95B64BCA74493A11E23A0EAD70223C9642C7DD088E266C9A261802F29F9B8CA20061FF0E64238625B7DBF05CC2B83F2879545554620426A532803C01A94047DB1A0259323762502D2B9594558DBA1159D90CB14894DAEA1A76DB2504F45D9C72D2742A5355ECB3D7BED8A645F9F980572CE1DAB6646B631A6AFACCF324DB629192E6124F44D97BEFBD79E3CD77E8129986A5ADCE8E2CE138FCC0A324AB580A4A52FA82F4C2FB5FCDD03943C941C70C883A08C82E55F168B9558B7CAA74322A773F6178A4B4AF8D1469AE28D25291A336BA8E3E4D4576DC6504871DB53D99DC2AE272F3172EE85052F3168D392692A9210802E55F32E571B7859E8BE5106EA669EB3343604D10C6FBB5F5518E3966BFB29E86AE79788D573295FC0CD44F9500690BD4710139BCCF035968C3CA97E71471E3940A11D29D162F3CFBAEEE31E8D7BF077BEFBB8364EFCB1B08B8FA8AEB89C550E26B0CBDFBD51F3CA0E711DB84CFF88F6AE67F544703069C505195748FDF6987C98C18552F41C2C30F3E27858C525D93E4B023F7C0B03B1403B9E4E476E60B1D9A648E90A545B6C4132EA1B5701C0BDFF72814D3E596CD7592AA4888C903128904E116FE7101B4B89555C8CA1F2CD7BC3FA6D5A5671964B2391C27C1DAB5599D8B5194B2ECB6D7CE4CDE7432CFBDF847FEF8F267785E35B1542596E2D20D775B9F01939AA8E96BD2735082D1637B3369FC20C68EECC1B07E95F46FF4E85B9BA36F4D17136505D6EBE56166BEC72CCDC3643EEB3ABE96CD5DCEF73FBE2BC259CCFAEB8F10B80D56AFFE9242FE47F01729D3BC1CD35B8A595A82ED2FC1F1D710F74BD8398FA832A7AEBC08DB2F6207591C8DD7941B49490A53B2C2E9AA95D4FEF232A0ECDE8680B629150DB500CBD679B9B08661E02B136C04488172C4E52D148B5D7475AE2597EF24127509CB46C964527206CB7075BDC19851E339F9A4193CFEE81302771D88350295FF10D03C3F94A9A9EB8B92A9C621D9E74ADD721DDB74598ED5EB96B268C97C7AF7EEC511874FA13B532099ACC571130418BA0142408507E13E9047103624415F446005055CD35358E0AB9954B82EF5F12A5AABEAB48F511BF1A976BB69487631A0B1C4A0268F3ED5399AAA33320E3976DD6B43F63B68671177566B1BE15B2527AFBBE641CD191C3B2E39FC6E9D1DC7D1682C1C278A544CF3F115E7AF2591B265187C65FA4760BB79F551221AA924F0E2C4DC4AF24AE085A41666ED11A9965D7137268351C0B60C1CCB2D83D7B5EA79EC41E9D80B6F90CDB7B1F5B693E9D5DA40B150E29DB73FE1AD371713EAEC36DB4C36A38E3F8DFFC0CDFC8FEA2B9BCEEDDADC503D60EAD4833431B8E1861759BDA60BCFC8B1FD4E1BD2DC1AD3B4204100001000494441549712F994BC1C969E6A6A892302AD29C52BE47DBABB7252B09C840BAEEB12893812B8852D4B502A95048A920457D4E7BE3E8B685F92F29670E35D9C78F2C1386E404171784C6E59D1EBA6A22686611598A852D78107EDC3871F7DCEBD773F42316F97FB34AC2C1B6E3194FE832AE9D1C766407F97B123528C1C68D3AB364DBFDA22835B0346F53318D53FA021BA84E2BACF28747C45C45CAA52C642BC52A79E0B9E2CDE763B6E4143730D2131F5536967CCD87E74762FD4B8574919D252A0251AFF7764D29FEB5800B79712B5DA88185D38468608395CB1BC43112BF01126D5B1891122D20C04185F12437B7EDFCA9A18944FF88A935B7B34E1DA06BFCB4DB273253B136A45A28E64139157E295F2D4D5D5E89A18EDB24E8661697C45B9B6718DADA8FB23784AAA85892D43CF342DF4CC125DDD6D18EA3B5462DD82A7F18564DB290F2927C25DA0D8FA0F2F3EC78FF37EE0E65B6FE3F3CFE692CEFA1872C12D3382655998F22E0CC3D0D8CD723370D5B9858185A9395A80A964872D128BC8AB0833F50DC918437B3630AC4F1583E496B6D695A88C4A5EFE1A92761E57C4679939AA1B626CBAF9782AAA5C11868FAF30E08377BFE59927DFA4244B9954C88200585B57251D29E89A408DF2B8623187682C60CF7DB6A252CB6739053A3ADB487705984195EE8F639B290CC3C0F3F3DA0744A351DAD665E4D5F8E5796532DDC46395228E824AA0191E79E4313D274B2C61B2E34E5B89100A02B3C9A30F3D85A1791E71E44E2453D15D06F59ABA91DEFE87BCCCFF905ED449321A1C3D72783FA3A5A54AA58065DC75C723E5C9252B4B6CB5DD082C27AF05F3D19A6992251CB16399F0C57A8E55492C22057393A045084B05A552286C5313B709641D229118218B87CD9272C4A229BD0FB4686981B924F6DB8650C1B0BAB1DC0E0AFE52FA0EA8E0D8E30F618DB2950FDEF38C6A872E96E9D3D223C611476EC58EDB0E65D2E866C6F5AB60546B89F5FB1698D03FC7F83ECA3236A5E9115D4EDCFB0E3BFB3915F602598A2524DC1578F99518265AD07A4CB39155AB0392A97ADA95A2FFF6FB1FA8ACAC2CB7A8AC5F208B63985DB286F3C815E79229BEA7B1BD8B5F7C079F2FF1FD5FC05F2EA559874316C70CA4DA0626B6FAB6D087200B18A8F9A1F008F4BEA49FBF37C330E409B4D37F404F4C2B243A9D5770EB170BE5EBE28988C853FD46D075EBE4A9AC96EC6D62F2F30C436AA53E3D8DC4B64D4AA502B14494B800E4CAAD0DFF92A42F6259B97A398180603911ED2D8A02BBE598026BB7EE84CAEA2A7E9D3F9F61C386D1D8D4A2BEABF9FEDB051A4F059811DDE3601806FF6B33342FADB34144E71D90871108BCA607B667A82C058E48C795D5CFAC9B8797FE0DD75842D4D6D811A994322423493C95193BDBF3CCB9F0422EBAFC3C0E39724FD61BD99BB4EAD17E29C65DB73DCB5BAFCFC5325218A6CF8081A18C7C427D4212360C43630C4867D7B1C5561335AF0E3C791FBFFEB280638E9CC96E3B1EC1E30FBDC2BA5592A574D032034CC3C3B1A2147311E6FFAAB045E7DD888D85413C1225918C10895822788B70DDB6DE7643060DE9ADB1C7F8E4E36FF8EEBB55C2059C70C291A626B61BFF419BF91FD1CFD0D6A377B0294C3CFC90FDB10294BD7C4F138ED1DDDDCDF80D0651DBE0605916D94C49408E93706B940CB2B08C0ABD8FE1957477C19322F9E5E184D79A862B815B527413D37405FE822CB5493CEECA1D5A5DBE2E04AE2985F214AF7DF5D5573822F9A2B70E2BD24E5D135C74E9E924A5C8E79C359BB5CBB358BEA9FB3B39E9E41D98B4512503FA7533AC35CFF0C62EFA2497922A7D8DD3FD21D1D25CB59F28757C4331FD0D41E1178CE252B25D8BC11749A8E61D8FD6F0E9C7F395D438855CB6AEFCBF4674650296AD5CC735D7DFCE92A5DDE05561512337CE15903BB0EC762C77B500FD236B3B3E625DD747144ADF512CFDAC79AE107377617A594CB9D9A1C76286B394E2109A67D308DFA949110335012C10605D792FD96C86D69E8DE5F9FB728535480239FC96058EBC1E4B07E9749A542AC57AEBAD473AAD98D172F065014D53572B8F103EC3B403C939A7311535DE2296BC2179C1AC6D6BC717F06C37451024B44E2EA653A1849081577259B5B2836834C1FE071EC2A081C3A9A86CE0F8E3CE2A67908D32583576C32F8F29F8F3B83511082C01C740BC40E01B188621FA024B963628ADC5CB2D55C6BA03DB5F87E175622B59E65AA15EB864BA0D554356B1D71E876319718E38E250860C6FE5F4B38EA6FFC066DADA3A48C4EA78E8FE17685B5320ECB9FF80BEA42AE298CABF84732FC993093D90868606796926A12C43B7F9EEBBEF65E58A0E726987FBEF795EF1EDDD78C5889A8D2F15CD280FB06CD92AD6AC6EA3E415CAFDA533A18CB228EE529CDD5F7DD992894D245662E75DB7209B53A8982972E5E537C90B824D371B4F734BE54943EA8E1AC47FC066FE07F481E31A3B6EB1C5246BD4882AB924F0D0BDCF532A22CB57CF51471FA005CC4B49A3B24255B4AF35593C3FABEC5E35D9EE187E2922215B9826188658401C1FC651E1FD062EA6F1BBC25952B2922F61282116576C5BF4BA440E52022F22E1C5E8CA74E25B699C445685FC415C70E1742A95297EF0DEA7E85C1510E41C624E8993A66FC5F0111DC45373A94C7E4B95F731F1EEF770BB3F209AFB9848F15392D68F14BBBFC6B696128D88348CB5148ADD1AA32D17A9047E8C7C26C6BB6FFF4636DDCA4927DDC8F973EE9545DA84D16337E5A8A9A773C9C50FF1EE5BCBF9E34B3F71FA69D78BF51D3CCDA520D2291A9ABFB99CA2F9336DDD1FD39D994B2EF79B94798DE69B21FC2DA9A86BE85919FCA0A0798A04B3796C81561750F28B849B29A19594D80A419A2F74535D9320CC1F98968668F89289E425658DC52B35179775EB442496038141205187F79B8E876FE404A63CA63EFABD7F046669ACE9EA5287B572233BBB7CDADB61EE178B78EF9DEFE5713DC392C539EEBDFB191E7EF82591B6CFACF32E2E676813B11A5289469D7F8EF6B63421D17675B5E3F959A231035F7BF040E3B41CC94507A6ED50F28A18928DC13ABA3BE7619B2B35D63502502715F12ABC4242EB50CD92653E67CFBE5156F82E0E3EF85436DC70278177003D5A6BA86DB41831BA27B1380A17F284DFE13FE7ACCB95F42B505FD748557504C3CA69AE06FA81A9EC7B2E6350CCBBF89E4332966293C99B611B0E86E752CA2795B85CC6A30FBC5E5E73C7AA10E86D56AC5AAAF5F030CC92C698C58E648824B272F36DA69D7818BEE951D43AF9569ED1E387D2AB7733E15A855F50FAFCE3555457C2AE3B6D61DB7671FF702DFFBDCDFCF77630A0D751C30BB9F643F7DF7777421D79F8FE57A54C1621F0264E1A4368058A0593979E7B9FC30F3C952987CCE098A3CE64EFDD8E67E6C997F2D30F4B047A438B1D68110D4C9974D342020ACA0ACCFFDA3C1DA9196AA112941B04BE046EDA9C3A732AA3C6F654ACB3A58E8F67C8E0A1BCFDC647BCF8DC9BB8B2EE7E691D5B6E3994BDF71A4B53533B2DCD69523159C1FC4F04E979245843C2E892C2E49475FE89A8DB46CCED90D2ADA3AB6B2DB69D249668C10FAAB1DC6682A089793FA539E38CEB05B86A7AF65E8F68A29635ED5DF4E9378CE1C336E5D65B9F557B9ED5AB6CF2D95A4CA39706DCAA05AD135022F8864931E812E016EBBEEF297ABF49B996A8AD11F175E1CADDB50C1BE4763A7694C0B7F42C1FC789108D485331A5D8253ABBD3F4ECD58B54558AC6A67AC952E0F47D0A859262E41EAAB196742EA2E7EAFA924F341E2324CBA28EF3B922A64014682C995C5E2461CAD27AE4F21EF37E5EC0575FFFC0E75F7C43474791830E3C968B2FBE89FBEF7F9EFA867E6CBEF98E8C19BB1115C95A12228BB1E3D6A757AF3E72AD138C1D33919F7E9CCF82050B348E42590F1CC7D6719E30BE368D005F1E452697C510495B76893056CD97562B03BD9C8A1478C50C8EE5E2D815F22262A4BB133CF1C45B1C72D8A918D13A76DBF360860CDD80E6C6BE545757B378C96F9C7EE6097CFAD96BF4EC23A428EF80DCF61FBE5BC48B2FBC4D75551D63C6AE871774129057F3A47376593ECB9674EA811564BB6DB6DD66177916C320B0B40629DAD77A3CF5F8EBBCFBD6371472164565F1276F3406D3C9633BA1FCB2441339E94507538EDE4761968DADB59348B16C9F9ABA043BEEBC999E57C050DEE0A53FBC493C09BBEFB9039529F7CCE1AD47D6F0EFDCCC7FE7FD047EE751E3C70F4D8C1ED3C842E9E1FDF73D4326EDE1464B6CBBE36664BA03D592AFE1CE5B9F63CD32E86AB3E5A226C87455F0CB8F72738F3F97471F7E4E6C6811C84CE4F3590DC99320A0500C8F03BD2F8111361F089B766271B0B11C1B271A30727C0B57DF7806071EB2AB6294084B176579E09E97D549924CBA930D366AE0DC39FBCAE5FA419F67B0CC2E816B258E16A2ABAB43B410235F74C4DC4559F21ACC20A7E36572AB0B127623AED34BD70E24E7B72ACE6DE4E22B1EE1B7C559AEBFE101468F9EA88549C85D9F284FE0422DA8430F29F4E65BED48B2A28574A682375E0DFB1A457DD57644AD4902E2065AD441249383A4100E153559D6767FC28A356FE21BF3A52CB29ED204C3B7A53CBEC61BC7B1230422AE423EA028000601EA474AAE9025AB6CBD184071705600317095536893356C6BF388469BC8171C4C3B81693A22DA3C9EC468395122D10A32D940F71599FBC54F5A8B673965FAD91C78C0919C7FC1655C71E5F5545635B0CFBE87B2F73E87D2AFDF082A2A9A78EEB95794D4FA9AB973BFE68D37DE107823B4B5AF61D9B245FCFADB3C56AD5A2559AFC5712C4C0B01C6D21A1B048A816DDBC112EB1B4AD845A35A51BF934C7E19E9FC42E50F9651F0D6912EC833B15322A07AAD53A34821C75967DCC2D3CF7DC8A1479CC484899B8A308710D6AB13D14AAEBEF25AAEBEE64A4A5E8673679DCA438F5CCB8891CD58227EC37379F1F9F7F8ED97D5ECB9EFAE34F4A81061A5B11D83743A8D41941BAF7B98F6351128D5B26A7981258B57EA738D59A04DC52B087F1FF91165A4BB3A026C2B4AA54AA0871CB10B8DCD490A413B43463670C5F5674A0746E0051902B3882FAD7234FF4231CDB63B6D4CFFC1AD14F2F0DA2BEFF2E3F71DF4EE1D43C9B08862EF9DF8776EE6BFE7FE5EBD8EE8974C1887EDB5EF2E98EAE9CB2F7E94A2D9D22793711387D0B77F136BD764F8E5FB35A4DB0D626EBD562D8163559088D7502C39885A79EFDD4FE8EACCCA3223858889B93C2D48812028EAF3929A4F790BF410312C8AD7085C1063860AEC0779B17A07E9DC728D43E22BDADC74FD03AC5999238C879A7B3A1C356D2B62A935D45447F1F20609A75260884A1997F2FE474B79E8E14FF875BE23900FC12F556318BA261682A824E58BB36041866BAF7F8A42A9076FBFBF880F3F5B44DF7E13A4487DD467039B6DB689D87E842C552D93264DA2BEA951CA3689FDF63F90FAFABE7CF4D16256AD48F1CDD7198E3BEE3A22D62862D1D1E432CD44DD1E74663AB0226D9ADA52DA3ABFC38DE4348EBC646511C8127BA5809C00671806A14B1C02211A49B260E16A4CC9339335E44A1A58560C5F32CA952B019E122BCD14B27152F1563C2580E62F58C2FB1F7CC01FFEF8324F3FFD2CD75E771B975C742DD38E994EF8B7BEFEF4FABB0C1EB41EE3274C66E890F59830610225550DBEFCF22BDE519D38E226E8D777108D8D8DB2D69FB36CF942B2852E2592FAE0F979060DEECB9E7BEECA99A33B9200001000494441548107EDADB68F64D48AEB9A22A61281D62B048189A5B91525E302BE42A468B420D06404E6556A22B0888B2BF73C5F4AF1F5B7ABB9FEC6A7396DE61598762D5B6FBD2B258FF2F3C3717DFCF1C75C38E702128918FBEFB32FCF3DF3249B6C329179F33E63B73DB6A2AA2622327158B1BC8D8B2EBC52630834AEBD89270C791D6D5454C634B6A212572BD877AFA3544BBF98E927CCA65375F042BE285D2C123E27A5F1AC5D9DE58EDB1E161803BAD3EDEA7F6B6EBEED725E7FF339E65C34833EFDEA340F0F376AE8391EBE5FD29A64459626A94A934D379F201915C9E54ADC7ACBDDBA0676DD637BC4B997F0EFDC848C7F7B0FAEE16FB7DEC8FE953BEE3A9AA2847B9306B76AED6A5A5A6B997ECA54C2AFB4CD9FB70CCBAF22284AC18A5A42CB92A5CD90CE7710B2962D17241289128D24B0ED080A21090567183ED19803A125469B94535A0E8158B3DCF499CEA5124902256B4A7E1AC7054756E789C7FEC0BB6F7F41498988C05EC1B493B7A7D72068CFFC42225543656A10DDEDB5FCF10F8B38F3AC67B8E1966FB9E48A4F38E1A4C779E2998564322D144BB6162C2BCB1C11105C9E7AF20D9EFFC3A79C38FD4A1E7FEA23266DB827BDFA8C64FDF113D879A7EDE8D5B38586BA6AB990710DB6C4965B6DC2B0E1FD59B6EA37B98287B0E5D6BB2B86BC81934FB99861C3B6E0CBB9EDCA190C64EEE7050E3FF462D2DD26F9525E89B015589175140AABC4E86929599E48244208DE10288E1B60282E2B489B33DD1EDD9D3EB9B44375556F0123A57147D45C255760E99276162DECE2F5D7E632FDA4592C5EB486CB2EBB86175EFA23BFFCFC1B8B162FC332A384726D69EE2D223568A8EF81E3C498346112CD8DF552F0794A5A7DAFF61D6DEB56335FD6B6BA3AC18E3B6EA931E5292A09D5D9BD925F7EFD8E44D2E5A53F3EC7C2C5F3F8F6FB4FD8638F6D04305FCF28E15A2E5159585324EC9582F2DA984601D7CC50CAAD62E58A5FB1B4E66E244589242B579B5C2B001F32E51C162CCD3269D36D89A7AACAF2183678205F7DF12997CC3997A79F7C8863A61DCEECF3CE668FDD775608D0CD0F3F7CC7CBAF3C27EFA18173CF3D852048E32A1C09ADEC13E137D0264F2E7B8B1535962CFF2AB03D91645ECFAF60DE772BC97545F00B2E89785CB2F02896BAF5790143F998D75FFD982F3EFB894422217DF309011A989D321281D6AF4B3A5DA050CC692D0C2CC7C6762D59FFACC8AE9DED77DC8448D4C7756D19906F3567E8D33FC9D8B1435A06F73A702FFE1D9BF9EFB817A354D867ABAD37D54491555DC4C2454B495646E837B0898A2A014D0BF3FEBB1F8B751D928914A68AE7A19BE1C44B4453792CB78B9ABA28DB6EB71995551558962506D379D3291F178B4524993F37F517FCB9110EDB430310E8D265C1C4544E097C5331F752FE24611BB844E3363BEFB9219B6F3D9CCA5A87582C42BE58A023FC3BD85E2D2FBDF039FBEE7722175D7C07D50D23D978CB83B9EDAE9779FFD35F25F822A6EB1089D5B2AE2DE0CBAF17B3E75E47C959AAA6B97930F575AD0C193888ADB7D85056E021EEBFE77691C75BBCFDD69F54B37E9F37FFF4265555351C35E568E6FDF2335595754CDE700B7AF614A34851AFB9FA7EBA14F33DF7DCE752923ADE7A7301F8F55456D791CDAF13A0571189E6801C0625C9C3D37B309D0C996C1BA669138DD648B64956AFCEF1C1075FC9D2CE550DF3396EBAE91EAEBDE636AD8BCB3557DEC5577317307983EDD86CD31DA96FEC0186455A99EE458B16F1F32F3F95AD44737303A3C7AC87748F2FBFFC5CB1FF0C5E7AE905BEFEE67306CBCA36D45771D8E107690E1BC8D5EDE28D3FBD826995A86FA864D4E8E1846B178D4619BFFE58C5A81F3068502F426B58F23BF08334861188283C11B5872BF2B69DA2CE7511560172DD6BA8ABAA2624E95C36CAABAF7DC9D1C7CFE2A53F7DCA069B6C49ACBA4A7A9564F2C61314167470FFDD77F0D233CF71C2D1C7282B7D17E3C70D2591B04855C4347E9B746717A69E37EFE7EF6869ADE4800377D773B33802F31F5E784DD9EE859ACB7E8C19378858C2C030F392418170F3E4CD25647D1D3B4E2E5BA050C8928847A46311916611C7AA11317E84654628950AE40AED927327184592A9A8882627E275753EAFB581D09838F2486CB724B01BEC7BD0AE841858A5ACF8ABAFBE4FBC1A850AFB63DBFE4CFE1D9BF96FBDB77FE391EBD557D56CBCC5E61BCBDD84A79E7E4113F2B1A345D5E4362097EF9682AD66EEDCB9026796422EAB731D62558FDA0693BE03E31C36753B6EB8E55CF6DC676B4D7CAD269D25643AD78D4A2062C282AFE1D95A60F7F7868E750631396616CC8C8486049C46F296D54FF2F4E3EFB27841279648C372B3ECBEEF664494E5B6AC6A59FD46DDE3098C79B946451A1A5B38FC88BD48A4F2F4EC5DC599E79CC6B1279DCCFC65CB518F78D2EA7431CE7B1FCD63E5DA1C8F3EF5024DCDAD8C19358AB12306B3D5A6A3A9A9F6A9487A4C5A7F3CF5D535F4EFD32A17F42D5E7FE57D4AF9A808AC5AF1E661AC5AB3925E7D9A193068006BD7B59157226AB1E2B062D192A29DC28F5F1BE43A0790EFAE21E2A67E0F15F2BF61DA69BC40A3297609105D14BC557ADF4E20777BDE8F4B39EDF4395298382F3CF727B9985773DB2DF7F3CEBB9FCB959F4B9F3EC3A8ABEBCF2FBFAC1128DF960C234C9CB82143870E93A588B074C5325DFB9A32CD8F71F75D37F0ECF38F6A0DBAE9D7AF89E1C3FBB3D146E3696B5BC6E2853F515753492A11659FBDF6E0B869C7C8C21F8719F822C7287DFBF467B75DF7E180FD0FD5F91902F120860CED2BB2582DAFA25BE3EDD6788B1A674180CA0B3805AD62BB64B0824CE7522CAF443163D2B9C6E6969B9E63F6ECDBE5B1B9B4F6EB4F4BBF0676DB776B7A0FAE9527F108CF3EFD88E45CC923F7DCCFDEBBEE4E6D6D9CAA9A089EDF2DE075608AF4264E9CCC8E3BEC464B4B2BBD7BD53175DA3E84FF415E26D30D7E94871E7C52BAD8C579E79FA271F6D638D792AAB4CBE3CA17D2944A25355F633425738DAD2850EA6D45AA5E8931AF5C23EFEA2C88880C6249B39CB00CBFF595CD66B1C2726820D04653F8BAC796F5ED4AB78B082C6CC763EB6D2752A1F146DC0A1E7EF039DA3B60D2C6AD8C1E35627CEFFAFDC6E8A1FFA697F96FBA4B372592D6F6FD06349B8D4D51DA65E13EFDE40B52C938D54A028C9B30540901970FDEF99474BA88E3C4B05C87A43EDF71C7EDB8F7FEDB546BBD40C9936D24404B1668AD2619483001857C49C00F8564128FC7F5A4BFBC0C508C8596AA7C2674B905E840424BA93EEA7B36EFBCF579992D1312A21329CA8D3D84A1C39AB4C8692951B8D8714A5EE8BEB6337FF12222F198166625D555AEE2E09CC06F69C107F0DD4F2B309C3E74E49A58B136C1FD0FBD41FF81A3D96AAB6DA5B47DE8D7A73763460E96853431CD22F184CBF2A5CBF8E9A79FB9EEDA1BD87EDBED9421DF8A88E61D26A4F2F9AC08E350060F194438D66DB7DD96C99327CA13B840CF7458BA789DA8BB819BAF7F5220AED00C4BB475FC4257D74F7477FF846DAC242A4B6C06DD52B64E0C3BCB975F7DCDF4E967B27265176EA49AAE7449F726686A6A21154FD0A3B9857C2EA7F73D48C42B65BDE3BCF3FE7B5C71C5153CF8E0037CF8FE3BFCF0DD5734D455D3A76F2B2959B37E2221DFCBF0DBFC1F183F7604AD2D0DDC7FEF3DCA1F3CC83DF7DEC17EFBED43CF1EAD44E4EADBA64310187CFFFD4F7CF5D537BCF9CE3BDC7EDB9D9C75D6D952F4EF54D76ED05ACA5A958191C1D1F823F12C86B5965C7191C6BB40005A87E924E9CCD8BCFAEA671C39E5341E79F415FAF71BC398D11324C32D193664200F3E7007975F7601CD4D35DC76F3F55C71F9A5F4E8D1826106D21983424104A1524F382E5FCA11EADAE8F1E3587FE2581E7FF6614E99793C4347F441CB5106D74F3F2CE0B597DFC42F795C74C9395C78F14CC2DF792FFAABA9AA3728196D04A640A9302612B7C02A0AF86DE4FD4E120A1FD6AE5D4DB8A67A14994CBA4C668661688EA14C0219A162B9D9B62D1905D2FB24DD4AB88696B9BA36CA7A2307CADD86F02FBABCFBDE5792036CBEE96433EA5A9B867DFE5B9AF96FB969C0801322BED57EC259179EA04585B7942029E4F2F85E8E5D76DD02C7F670A8E0DDB7BEC236539A742000F91A7C20411AE4D3055CDB41E8C152E901813274530CC3C0B65DF523D95996183BABE195304CAF2C10BD4112C634EC72F33CF5EB4BC852585F89B3375F7B075F75D35019070FAE64A34DFACA155B8A21F7341149610536055F4A15F759BAF2572AAAE302B3AC663C4550045364908CD7D2B62E42C0862A670CE4E2CB5F65C2E47D69ACEF47DC8D327CE000DAD62C25D098AB6A6B30ACB8987F00CF3EF7075DBF8C3DF6DC974B2EBB9CF6CE7538514422792941173367CEA45FDF81ECB4E3CE02FC4F3435D7B0E9261B28F9F525CF3CF5040B172E64FF03F723FC5F2FBCA043326C27F017E195BE52E2E513EC601586DF066AEBDA96CA7DFD9C15AB8BB2483D6968EC25C51FC7B8F1A3686DAED34305C65FBFE18F2F3ECD430FDC892D45FCE1E72FD962CBC96CB2E9068C1C3E90DAAA049472EA0F46AD3796C9133726A2012743F2944C8F9D76347BEDB12763478F15315496D7CB57022394B961389A97415D6D13DB6FBF3BC3D71BC3F6DBEDC8A69B6E4A53630B3BEFBCB3E24D5F041221A2F58CCA95F6FCD5BAE737C591DFB0B6FD531DAFC27622FCB430C7C5D73EC3F957DE4B5149BBCDB7DA8EEDB6DB861DB7DD064F65B5DBAEB91EBF2BCF25E7CCE1A2F32E60E2840D88C45CB21ABB12E072D791ACE2B84E828C5C61C38CD0DED5C54BAF3DC7EE07EEC27B5FBE4D654B92732E39850D361A8D691BBAC7E0E17B5EA0634D1153B2D970F3E1DCF3D015EC73C8C6F41F1EA1A6254FA2A6403455A4A5573DE3260E678BEDC76145DB281ACBA9AC0B7022256CC720046B49846088547C996013577377B04C5FEB57C05789AF54F0A8ACA8160ED222E1221B6EB2BEC8AC0B4F1ECD1B6F7CA0EB60D2C471D2DDCEB3E0DFF6BF53986570FC2B7F44BBB393060FEDD5DAB34F4AD624E06E65F23C0DB6BEB69A6DB6DC5216C4E1FBEF7E63E1FC3598A62B8B61CB2244C96672BCF0FC2B9C3FFB725E78FA4FC2715C19E418469024E226A5B406E177AE632ACA07BE81E3D8184AEC848DB08C60F0E7CD443A25058DE2BA31914182E79F7997F7DFF9967834826FB473D0A15B50535FC2340B12AC2D81A26BA314725D84BF88D1B67695AC6302C33048252B88479238569458A44265A74031EBAFCC9EFD200DF5A3D57F032DCD7D35B7ADF876EE974A1A2D245595D2621410F2F86AEE37ECBDEF3E65CBF08132C2334E3D8D72294DD628A0A8E7A5E9D9B307EDEDEBA8AA4E317EC20896AF9C4FEFFE8D6CB9D5C6D436D42A96EB49BFFE43C4DC013E113D334A188396BCB59AE75ABABA7EC07157A98F1F4824F2EAAF569F832530AC5EBB4E099E1F78EBAD3729E4D37CF7ED97ECB0C3561C7DF4E102D91056AC5C424B8F3AED17316ECC483A3AD631A07F4FE2CA19DC71C7ED9C7AEA0CAEBEEA5A8E38E20856AD5EC150790EE97417A6694AE9A59041503EB62C03CBB2D0CFB2C5492B5CFAFA9B2F696A6AA0B5770F9A1467BFF8E2334A948D1071AF0325C2A28E45A6BB8BF6F69564726D84BF521A4BC6E8CEC21D773DC99463CEE4CD77BF62E8F0098C9DB0213BEDBA0B7E505276F856FEF8C20B9C71CA0C6EBEF64636DF783312AA9DE7F37972226E4BD2AC97FA00001000494441542E2C024F5CC9CEB56BDBF094404BA7B35C73CD755C75D555441311B6DB711BA61C75146ED4466AC2D1C71F42754D0C57C492CF9A3CFAD0B3C4623142B7DC76331C76D46E5C76CD4CAEBDF91CCEBFF844AEBCEE1C2EBDEA74665D7822279F7618975F7D06871DB91B732E3A9D48C4A124002369F097AD5C5531A513F69FCF6825E5BD84E4D7DDDD8D6118847A3C72D4507967FDF0BC229F7C3C572101F4E99764C8E09EF5031AE25BF26FD8F4D47FFD5D9EEF6F3C7AF44823EAC0B75F2D91850A0881D8DAA30F81EF52CCBBB232AF92EE2E94071B06F7D95C27114DCA08E2CCFDFC376EBAEE510E3BF04CFEF0F45CE67EBA826C5A930F1C2A42E6528DD4B29C32300AC50C86C08891275011BF58CAAACF00AF64C82AC7B4A8A608A39BA71EFB8C6462A0C0D5CD363B8C62D3ADFBD19D5B500667C4AA262899F8129C69045426E2B4AF6923292BEDFB8116C4C7711C8D1DF551218BDCCE638F3EA305D104B1317C938D37DE9454AA52AEE48F2C5CB048EC5A2CDF63D9505915A7BABA42CA9D6795EAA76FBDF51681943F2AC5F33C8F8F3FFE90F68EB55C79F5453CFBFC43BCF8C7C7983069309F7FF92E5DD976952076570CBE8EDBEF7C14BFD44C477B95809BE0E5573FA1BBDBA7A37BB5DCBD058AC5BEC37016014B942DEF4B6B8B2D922A3261837172F9224C9C349E4D36D990E6967A162CF84DF776B2CB2E3B3167CEF972591FE6BC59E7B2C71EBB9581D2DAB385FEFDFB522F12696AAA254CCA249349DADADA0863BD10C4E11C428BF3FBB1872F8BE3FB25AD4740A890D198646A6478F889BB39F490FD39E9C4A3151F3749295358ACD11AAD12292E2522301B41540A1B914C5B79FFC3559C32E30EEE7FF81DA26EB5886330A3478D64F8A041BCAAB2D8534F3CA9F87C236EBDF55611D20E6559C6E52984E3095B781C124A38CEB522B1F0BBF4CF3EFB2CF7DD779F2A0243385DDECFD69B6F499F963E54243537E55AB4BC0C1CD0C836DB4FA2A07C836DBBBCF7DE672C5B2AA2B423F8410ED3CEE3463D2AAA60F8A8267AF57768EAE9E1994B4854661834B4813DF6DA963E0A41226E8A4059ECD0E0846322043126949B767F7E158B056C11471018DABB9A0B34AA1AB0E1461324475FDE569E3FBEF419E247669C7682E4619FF4E75BFF55BBF0C9FFAA1B42B7DA728CE3C68F1D23C5858F3EFC520B66E2F939B976EB0908952C5AB0928F3FFC1AD7496AE01EB198233692A59122683A58469CD00AB7ADF4B8E1DA8738FFDC9B3876EA597CF6C93CBA3BB4D65E02FCA4AE4B118D54E27B21C86C59070BBF1423EA56CA42D8F8F2AD2CA382CF3E9EA79A71915C26A0B129C26E7B4CC437D6E288651DD7C7763CEC68B71670A5EEC928B19261C9FC85F4EED1AB6C896D27425B471781612A39542F651CA63941325EC9FAE32772D081879092D50E63E0552BD794C13C6FDE2F12BE66A345FAE5D71F79F5B597D96BEF3D38F9E49399ACF2C6D0A1C3592B4B6160F1D0430F11FE66966D5B024C9E544594175F7A966DB7DB9C75B28EAE5CC5BE030693C9DB5C76E9C3727BD767EE97ED3CFDC48778C53A4CAB9242A98BF6CE85845F3BC52FE1178A44EDA832C623D97DF75D1930B02F7B2911B5D3CE3BF0C4138F71C30DD771FEF9B3D8FF807D193D7A24555555E53508011B8DBA1A4F8195AB966B9FA3A35342075E7EF925FAF6ED4DE8E68749475FEB150226DC878414042198F56C3DDF94E6D4D456B2CF3EBBF0F8A3F7F1DA2B7F5082692BC68F1F40A9B40AC396E7935D2B19856B1602B84A80EEC5ECD9B773DE79B7B364A941EF9E63E9D76F109B6DB8213F7EFB0DD75D7B35AE69F0C07DF73075CA910A457A4AC78A847985D012178B45CDC128134DA95452C6FD37C5E46771C7ED773149B5FB134E38811DB6DF8E8A544A8621475545ADE4146088AC518DDB720A1C3DED00AAEAA378814F6868EEBEEB2172599FA4480C854B61EC6BD906F18483AE20A3D298E9744B373A31AC3489548013F1342F43BAADBE0D0B436BFC3B802514856FBF1F831E5C96AFEBBA8472449B659974A7DBD960D248E965403EE7F3E463CFA2D2B9887808159589AD7A554EABD6A5FFAA979EFCAFBA1EA7E06FD2BB6FCF86312A55580662B5F7287959B9B1261B6F160ECEE0934F3E978B17802CACA98B024ACA68E708249A90BDC2AF0E16C592857C806DA624EC180B7EEE540C7407E79F7D2BF7DEFE122B17FB9432D578D92ABC5C25DFCF5DC5ECB36E62E64997F0F1FBDFCBD2BA840AD6B1CE93127D88699A12563763C7F564E4E8567C8D29EA1A98D61ABA32DFAA7D4967F7F7D8764EC2CBC885EF60E47AC305D8A0EC72D7D5D5934EA729957CEA6A9B48256B38FCB0A9AC377CAC88282585F278FCB12738F2C829ECB6DB1EDC77EF032C90658EC8CB38FAE8A3B9F0C2398C1E3D5A2E6F4F264E9C28CB308C8A8A0AAEBBEE0636DB6C0BB6DB7647F513A7B9A99596969E2225F8F8D3CF9544EBC7B2D52B092C53C7A3A51C3DE5125FCBA30F7FC229D36F2197E94D6BD3243C2F46B16092EE30B1BD3ABEFB7C85E2E62AAAA5ACB5755520D9F6E9DB539E418A8ACAA4E6AD337251431939AE456767BBE66E9701BDF1C61B3377EE5C42CB76D2492770EFBD7773E9A517CB73F898F6F6765A5B5B310C0B434D58969CD5BD5EAE14D2949CC3EF7F7B02462A11A12A19A16753BD428F7A6A6B1238D12C8640BC72F502523555A42A7BE00775CAA22F52EC3C8DF9F38BF4EF3B91716337638BCDB66750DF013CFDF8632254971BAEBB868B2FBA809AAA2A0CA94F574737AEEDE0978AE8B1F2802C8DC2E419959E8E3EE6582EBBEC3291D73EF4EAD58BC6C646C9473AE6E50974BD633A0405685BDD492296945C735454986074B1DD0E9B96FB0B011C1A9CDF7E592E7D85C0B789452B155E55B17CD93A2C335A96996906584E492D278F6F356E2C4B677A299158C0EF9BAD9BC3168ECF523F26A19E87CD912B109267A04B4BD22D5BC41F50A0B557B54291709E9642B555320E8B8411183572A8EBA498F87BBF7FFD4FCDECAFBF38BCD22F15B6DC64D38986E4C68FDFAF65C9E2A5A42A128C1D3F5C03ABA6AB33CD07EF7F46E04B90724943C02277C3B1A39886CEC9C5300D17DB8A4B682909D4947B5CC22F26F10A957CF4FE4F7293DF62EA1167CB4ACFE24F2F7FC3734F7EC439675CCF179F2C64C1AFDDBCF0EC9BBA37494681565876F975DE222925B8B2BA279DB2AF1EB75A82CD805194E057E119AB080468EC7594BC2EC5ACDDB20E2621D3170A2501BB44971224A1A2DA962B30D4E0D8096EB9F92EAEB8E24A6EB8FE466EBEF95681A086F7DFFF90F7DFFB90D0AD9B35EB7C8E38E228EEBCE37E2E987309C71F375D49ADD3B9E8A24B39F3CCB3983DFB7C5EFEE36BAC5AD92657FD3965C84B3CF2D01F58BBAA486BF3307916F5528EA4E69252CCBC4644E2615AB572E377E3A779ED3CFAE89BDC72CB9352FE0E622A389AA68D65CA9AE63DC21A7083C8470CAEB8F02A162F5E28B07CC437DF7E252B90C7B62D7CA1D01291E6155756575713EEF3B922FBED7700E15CC3E4D4BEFBEEAB6B6D914B93BC913A962F5F2E4B7E01D1681C479E8A653984E0FDCB3E54CEB05FCF2B118B45890A68868EF3E98CC8294F63532D9EB4CA895729243059DB6673F2A99771C69957CBEAF5A2B971201B6FB40DA3478EE2E9A71EE78D575FE56859DF830FD89FC71E7E98679E7E0A4BF7C7A22E119164A95420B4C4E1FABCF7DE7B1C78E081CA112438E9A493A8A9A92322907667F2E5315654247174732E9B26E1C6B10C8B8A4405BEC29B358AFD2FBD748E72193BF3D6DB7F944E1430647933AAAA7CF8FE97BAC6A5547008BF6033E394D94C3D72063F7DBF12BF94C42BC604F4809280188FC7448A1D92994120AB1E5A7144A2183E10E89C57DEEB875E01A1750F2B31A15E19589A4BE8A146B01D8FC91BAE8F69D8780AFBDE78FD6D14EEB3D9169370CDD22EFC2B3789ECAFBFA3B5F5C89A64A53175B3AD26117E0DFA81FB1EC7B2224A9FE719357614997C8E5FE72FE3D7DF56E0051AA02CB21B4D8111D37B976C0EFCF2B98432D80E9D02A22976C22B50956C94F58D11B71BA09022D3E6B2E4D73CD75FFE04B75DF73C85AE1496574FBE2B82E9A5E85C97C63223BCF7D6C778C512F9EC0AF6DE7BB23C839C84D426250BC470DDE4F26D2A6FAC664DFB72A249476ECD3A96AF582425B5B430056C374251AE97E3D8E54588C59D7206389148C98A6ECFE89163183D6A148306F497D569942BD84F35D6E18C18399C0D264C62AB2D7654AC3A8009EB6F4A8F967E4A8EF5A4AB534012512D5CB05C49A5A1FC326FA9405B47B63B424DC5407EF9A18B8EB57116FF26254DC758B6A44D167C64D915AF913750D7D0CA09D34F66830D3766F2C65BF1D1275F91157843ABBDAE7D0D9184CFA65B0E9725FF9E77DEFD132D2D4DE40B3929788C6FBEF906C33008B730BEB52C8B709FC964CACAEEC8421886C19CF32F64F8B011E5EF49BFFDF6DBBCFDF6BB6CB0C106B2CEF793EECE4A767EB9E5F2453C11B2E7A335934C055A43E6D197D26A31B1753EA67588D9A1FBE8B0724D9A423141C16BE2F93F7EC701879DC357DFAFA157BF914A688D65C47AA378E78D5779E6B13B987AD81EDC7FCFADCA506FAB757C8B51C38795AD73BAAB4324DD49219761C58A158496378C974340DF74F3CDECB0E38EB2AE55747575631AAEE66B9589B55321821F1489475C79326922A6CDB34F3CC52722DFDD77D955C4F8307DFAF4525DF97062499948235FBEFFB53FBECFDA1579129146562E4DF3EB8F6B58B7C2E6EC1937F1CDA7ED18851E180A715CA35E15179B44B496CA54ADC69846E65FA2CE69AFA61C8E29F7DC343CF51BB6404410EE0D6CC9C850F93450381888600D19998D375E9F40614A4925D7F90B56808F42A54104A40FE9D3E7B0A83AFEAB5FFF2A20278D607C5D5DAC6AF0D00ABA3AE18F7F784D6C1250535323A5188541846BAEBA55CC6609288E14C7D7A266D532D84AD5476226A8EE9A2F6404A292183A295DF0F49945775746F7C40864B13D0F813464D424A57C14CBA8C424A96799C46429EAEB1B71ED4A3E7CE74B96281E8F470C2A2BD36CBE453F7C7F89C6212BCC5AB15F078169F0D9E7DFF2D4D36FB26E9D81E5D4AAF328D50D3558BA2F0802656F935896A57B3D9530F2343434C8ABF890575E798D4F3FFD94E79F7F8EC79F78940F3E785F8AFF27957E3EE6FDF7DF2FEFD7AE5B43560AB772E57201AA81D6D626060CEC556E1B6F3C894D37DB842DB6D88CD0EDDE51A5A76DB7D991C9933663EB2D776283099B3074D07A2AFF8CA6B1B691C6C666060E1CC8CF3FFFCC8FF37EE5A75FE6F3CBAF4BF9E5B73592570D048D985603ED9D01A9CA46FAF4EBAF7A6C77B99C954824F8EEBBEFE44D5497E7925366D7300C59E1A2E461112677C2ECA9EB4A9EA6433A9D2504755883FDE69BEF082D5EAF5E7D78F5953F696E1FF0F4D3CFF0C5175FB2764D3B994C96F05E5FEB629A36615FA5A2A73E32E47301A6D6DD301C962A71D4DD652AF636B8FEC6E7B8F4B24764955D6AEBFB32497983F017FE5F78EE69FAF66CE0866B2E66B79DB6A4BEBA0257EEE6D42947C82B2BB1D9C61B29595A28270DEFBFFF7E7907E72B07B03BBDE43E6FB2C926925123797918E1D85DE942B748A790F7E5414431028FB5AAF1BEFFDEDBF28EA631F5E8A37852F982A54B97E26ADE35350D2C58B898F7DE7F97BEAA1854D54525D7129D1D7925675F230CD32C338E6D25F00A09191404E3F50000100049444154AB0ACE9C79AD7238B7F2EE9BDF33F7F3852CFA2D4BFB6A8755CB7C6CA34E638E13786A7E14FC985A42E348969B49AAFCDEB1AA64682C1193836325C9E73C8DC7A667AF66E9496F42DDFBFCD31F09B7BEFD630C1BDE1A378BD686E1FBBFB609597FEDA568E0C6B85E7D6A0DE57DF8F69B65025812E180A6A62692895A7EFE69396B57E72927A764694B413B6E344F759D4560742031138967297AED386E20E5F008BD9370227E9097921608E3EDB0B6E7F91902956E02015B6824D0857E90C58D1518396A08F9ACCBEBAF7C869F33895A1EA3C6A41834045DB758FD2FA7505A22824B2BF1B6966BAE7882954B6AC874F6D3988708D016B58AEB72C54EDC684400D67D728D3CBFA83140EF3E3DE923C5B9FC924B559A39590A79217575D56542EAE85C27855DCC026585C3B1EEBADB36EC77C08E6CB1F578266D349CF5270E66D3CDC7D1A367251F7FF61AAFBDFE24B16491EECC32B5152C5CF2AD00FA19758D11060E6862C9A2DF5823ABF3BEDCC6716346D357CFDE70C34965F0855FE34304168BF4E1920B9F22664FE0FEBBE7F2C1BBEBE4868D64CD1A930DD6DF84430E394C99DF611C75D4D1E57AAE2F0F23168B13BA748E1D210C1F7CD5DC0D412E9BCDC9CAADE28F7F7C45B232CAF73CF0C0036CBBEDF6E5A4D13DF7DCCB534F3DC373CFBE2037F7394E3FFD4C4E3C613A5F7FF59DE464E04412228F3C9EAC0B4684B8D67DD9CA76ADADA3FE623CF4E0ABCA2D9CAB3CC60A9AEBC73266E446B4F66CE299E71E62EEDCB7B8ECD273B878CE79BCF2E20B9C76CAC9CA309FC609C71DCFE5975E267D282A59369E2BAFBC92871E7A88CD37DFBC7C3C76EC58AAAA6A085DDB905022919848BA485EDE4232512542C9F1EDB7DF72C8A107B0FFBE7B73FA193335E71C89448C307F3070E0406EBBF56E32DD1EA9649D88EA7DE62FFE8ECDB71C5F5E6FE425BE27A3D0DDE59509A1A4183B95AA96553728E52AF8ECA3855C7AE1DD9C35F33A4E3FF9464E9A768DF63731FDD8AB551EBB9907EF7E8BC5BF7A643A52E4BA2B65B5AB28666A28A4AB29642A59BDDCE7B1875EE38C999772CE5997B17C693B04B69E1561E34D2650907B5B2A44F8C31FBEC315171C72C86E948ADD7BF3AFD8CC7FC5B50272B0D3A67AB0B48CDF7E5D4C3EE72B76B3D974B3C97AB0CFCD37DE45677B5116AE52422F10891A6CB8D1781E78E8069E7CF6760E9FB23363D66FA5B9A78D6FB40B6C1D5836728BD212788A6229A3E1F8442211C27B3D3F27AB21120802DC888D617AF874293B3E92F057EEBEFAE237A29AB96D7733F598CD281A5FE9DEB55A8015E472EBD45F5E75BA1F1839723BA291C13CF4C047AC599DE29D777EA6B6BE0EC32E8A0D1D5D9BD7DE5233304D83D0C38846A37A6FD1D2A3516E5C82B1E346B0CFBEBBAB467905BBEEBAB32CC52C76DC717BFAF46D11F05B94E9EE57569CAFBEFE9CA79F799CB973BFA0AAAA821A65768BA51CB57529D6AC5D425BFB32264E1AC590A1BD65159AE8D1A356AEFC7A34D4543374F060C62AC3BCE5E69B72F69967AA54B417FD070C513F2D02FD465C30E77E3EF974155FCE6DC7309AA40029B9BB361D1D1D65973F21AB1C4856A1B5CA2A6E8CC5125A075F16D4918CF352949704A42B38ECB0C3159F3ECB9225CB183D7A2C7DFBF6A7A3BD8BE6E66679234D92D7489A9A5A0490ACC6B087CEF750096B0EC71D7B02ED6D1D846538C3B028791619D5631DB79AA79F7B892FBFFA9E6CC6926BDB44DFD6910CEC3B92154B96CBBAA5D96F9F1D38EDB4E389472DBE9CFB393111CDB8B113384A75DEA953A7326EDC187EFBEDB7FF55723A53F36F15998609C376B9CC9EE71126E77CB9A5A55209C330441C81F20F6B79EFDD8F38F1C41309CF8789BA3DF6D84320DD5C967C572EB8680E2111F4E93B988812599D1D5976D97557C68C1B425D5302F9CC20820BADF2575FFE4875753575F555F2503AA44B31420B1DD69C092264D326E1FFC4D8B6067EFA6E0D8BE7E7F8FA8B953C74DF9F38E6A873D873B7A3D8639723D979FB43D87FEF133970DFE97A3F95C30F9EC9BD773DCF377317F3DEDB5F33FBBCCB795FA5AF70BCFD07B692A888C803E9E2F1475F80128C1A3590FADACAC3860DDBDBD5E0FEAA97F9575DA58BFAF4392C1A8DD9E377DE655BB1217CF6C5B7048685EDE6D86A9B0D14772E964BF82BB168056102219025CDE5B28A97E71150249AEC66CFFD2731FBA223B9E6A653D8E7808D495597088C1C2140D7B6AD50BF794CC53C816F2996EDC0717D31BFC0ADB82393C9085049B6D8724342EBFDEC332F120AD990A5EE37A092E63E6B3163DFCB322C451E9716C165CD9A6E5E7BF513C5BA07B2F5D6FBF2E147F339EE982BF8E9874E468C1A8D15D1C44C1B0C875041104D785E11DBB604B016918C81ABE4492A1191C27672DF7D77118608A13B7DC5959713664AF3798F0F3FF88C09EB6FC8D65BEDC0FBEF7E4165AA4972A8E1032551962C5ACBB2A5AB55B31D5876D3C3B0A2A9B956722B89A48AB242696A6B52D4D5D4929072BBB643369BC6756D266F38816DB6DD8C152A138D18B13EEBC9BAC5E2AD7CA072DB1F5FFB44893C5BC49066E5CAD5B4B777960116BA90B96C41B2AA229419DA962B813579F2465C7CF1A5B27813E85436F8F4D34FE789C79F224C4E862EF36BAFBD46777737B66DD3D2D22210ECAEF508656197E3EE8305FE1F7FFE4571E6E322F012AB57ADA3E4D92C5A9E61C73D0E61D6059752D45AF4EEDD9B1DB6D9969FBFFD9E950B1672C545E732FBEC53F9D31F5F9075EAE6F3CF3FA7476B6F5E7DFD0329708348EF0511FD838C5B7FBC48D464C0E041B8F292F2729F137F26A6482442329924A773C5E2EF630A09CB344DAAAAAA24DBFEF41BD09F01AA43DF70F34D1C73EC34F6DE6F2FB6DD7E1BB2852CB1449C30CE5FB5AA9D2EB9E22161D4D426D86893714463062525D4F259B8FFBEC7CA04B1F9E61BD3D8244B9F69175978C46291F2DE51F63F7C66265D28EB5E67BB87452D665043504AC89D4E09EC368E594FA7723C6B561864BB9204C51A8AB9940C611DA9780F16CE5FC7FDF73C4DF8D753060EE9A9F199D2BCA842A4C5AC69CB904C45686DAE8B94BAEA4769F9FEAA97F9575DA58B22A5D8A0D16386B9C924626F8F77DEFE508BEE48B906E2464BB2381552A404E102D85614DB8A11712B087F0FF48D37DE022516529550F457D3D0EC32E598DDB9FFA16B3971FA61EAA31FB65354DCE7125A93B00FCBB2CA16556B454009CB32C848C1274E5ABFFCA585E5CBD690CBE5B1A31E1B6EB61ED9D2520ADE4A59A84E5DD7290FC1E0E597DEA5B3CBE04FAF7FCA85175DC58205CBF499A90CEF5A2D608A9258DE341CA2919494D62364C870A1C2B83164F65F7EF91994B8C864BBCA96F5AAAB2F9755880AE4CD4C548929972B1082E6D24B2FD7B863BA1F2A5235528847D9769B9D44226FE9FA14060E77DE7937E1B662C5321E7CE81E9E7FE149AEBBFE4A7EFCE91B8DA993F08F1B74B4756A1C452984A93139BAD7A5B22ACE11471E2CE2FC9CA84872F2E4ADD87EFB3D9500FB46CF4C95730B51790F8661C882A609C71EBECF66A599989AEB624E397946199C5B6EB925D75E7B2D03060CE081071E2CAF55F8D5D11B6FBC11C33008013362C470C25F033CFBEC3375EF421E7FFC513D375A26A1CACA4A56AD5AA3D062398944250BE62FE50679610AC769686A94573200CB84F7DE799B230E3B90C30FD997AEB6D5CC38F9040E3EF02029F02206CBEB58B6621583878CE2FB79BFB1D5B6DB72F95557D2D2B317860834047151EB1289C5C8C81074A5BB59B0608108AB5D600ACAE30C4937B4D0A18ECC9F3F9FBABABA32495D72E995C4E2491252B4683CCEDA8EB53428EF1053E232C062E87A23E8D1B337F1549CD56B56F0F127EF71C0C17BE81E1BB0CBBAFAC5E75F2999B6BD80952512F3C915DAB4072752225569912FB68B843D5D1F687DE21A8F3E73D1336DFC204DAAC2A52057D9D725F1582551792B7E29268350A511A4C8676D9DAB61D1C2D5B4B77593AC7018396688C82246BA3BC7CFF3E6535D9162DCD811027FE706FC959BF9575EA74197860D1ED20FD3A0FC2590F0A1E19BF0AF378656351A0FD867BF5D7123469959FD92A38144C446D53CFEC8AB1A6449C02BE8734BA0D52CCD344E34CDB6BB8CE382CB4FE2F26BCF235E615190304CD794B0626A71316A5ECC9D10602D2A6B2AE93F70185F7DF3234B97AFC6B00202AB8BCDB79E24009B625D07D3B609176EED1A812C17A5A6BAAF2C5A07BF2D9C47636B35BDFBB4D0D243163312979B578169C5304C173712A5A88C6C44EC8F9631216B10963B128AB34A5E0ED746A74BFA81947915A1D50A15E8BBEF7E2883F99AABAF23AA3E1B1A9A9478AB2C9787424242343460403F9AE5B6A65229468F1ECD983163CACAB7E9E69B50A5392D5DBE84683C46AAB20253A0772C97756BD62AD7A0E70505C9DEE2E8638E10E0BB9830692283870E63ECF8099AD3223A3B3BA9AFAF2724C070CCB6E61F8239FC6D9CE5CB9772DA69A73172E448AA64B942C50FAF89441D66CF9EC51F5F7E9169C71ECD8C99A7F0E24B2F70CBAD3771FCF1C7292F700A6FBCF91A4F3EF518679D7B169DE94E5E7DF5E5723F5F2B2BFEFC0B2F32FDE453A5E425296082F5868F60D2A40DCABF88D1DAD2C83D77DF82EB14646D1F1089BE446532C5669B6ECD4E3BEFC18B2FBFC235D75DCB01871CC479B366B1E1C61B1115684DCB428A414B6B2F1986182B57AFE2E75F7FE1FC39176A8CC7F3D4534F110481082486699A229D2821A02B2A13E5734D8D2D140A1E81615308AB186AA61BA15389BA356D1D32201E5F7DFD35ED5DEB183F611C7D9428DC6083F599307184AC79B37433A7F54BF2D69B1F94653961031943AB938A6A04FC02D7DD783E77DC7D053DFBC6F08D757A4E062FE8A4A9D5E4FE472EE181472FE29E87CEE7C863B663E4D86602B39DF0F7F10BC50CA1DC7D1FB2D92296191598115947C9A4F3780A1F37DE6C7DE95E4E630C947BFA094BBA366EF4306211632FFECF5BF90AB3FCF3AFF85128761DB4D1C61B90CDC0D79FFF44242AD3ACFBFAF5EB4B4A2C54DF185309AA370DB2B6A6D3AD01E625705796D1222CAF7CF5E50F524CE44A0612741ECC3CA92A03D3EDA0A2A6C87AA35AB9EBDEAB38E3EC63A8A973747F49F70684D665EDBA15BABE8B53661C2DC58911BAD588DF0C317893C079DD4DD7512A5460F8CD729D7C2D8A4922DA4C67BBC5F2E5DD84FFE74FE8B23536D6327EFD51F4686928F76B08340636A562406D6DBD140342AB6C1886942321CBB314C7B5A4348E2C659E9A9A2A2DB225B7B582A45C13D78908D4ABE59266F9E8A34F98366D9AE2B1D1FA2C4E4747BBAE4B6149417BF4E8A13E22EA3345B8986B5677889157F0D9A75F2BF4F88DAA9AAA72FFB95C4E092A8F9C163C0467A998C7362D793A49E231876DB7DB927665C9F34AF234363673E249D3FFDC6F82B02E1CBA9D969E87B6F6F676CE3DF75C422BFCE34FDFB3D14693CB71FB11471CC65D77DD458FD66642D0F7EBD7AF3CC68808CC756D0CE5211CD7201AB3D58B4FAFDE3DB9FBEE3B1546D42B41F6225F7EF925575F7D35AB57AFA1A6B28ACA94CBEA958BF0E5C23EF4E0FD5C76D965B2827502CDA718568974A68B4D36DB82D05ABEF5E67B4C997284DCF307E515F4D6F34D29B027B22ECA9B2AC93AA594ADFF896BAFBB8E9B6FBD8565CB961196C47654B969FDF5D7D7F5B6E427E597C50E892B62877A922750E896553861D927B7D8FC000010004944415451C21698168165626B7DF202772C91C294AE8C1B3F9A1E3D1A79E7DDB744B44BF8F5D75FE94AAFA2B13925BD72CA7D7FFFFD0FCA7CAF65D7DDB7C28D66C9155710986D34B6C4644860AF7DB6D1BC32802FFD36C9153A64A5D74997035A7A26D9739FED3875E6B184045352981613498564AB1BB48E290A8502A14E575454A97F07710D7DFA4A3FA266792DE70A279EE0317CD860ADB9B1C1901EC7D586F7FE9F9AF97FBAE02F9F37B7546DDED2B35EB1406891BFD269134FE9FEFE03FB89B1D7D09159C07A63EB38F7C2C3A9A8CB60463AC1CA69D226A170972E5B29C1CACA3A518123A27B4B6454E335EC0E2DE462ACC83ADC441B1B6FD1871B6F3D97EA9A58D9F5F355678B272C86AC57CFD8F5FB49C8AB450C6B3188E0D811669C791AFD078DE0B41977F0E3370196D1246B50AB7B532C9ADF29F2B0A4348318327828871D76041B4E9C4443433D5E3E872515C0374019C44031BD699A652023BB5855554D1863FAA2D250F8A135F8CBFB10485E295C489B6CA648FF7E03193E7C3D36DF7C4B5E79F58F2C5C349F78C2A653EC1F2A595757973C927C79CC3D9AFBF1F187DFF2FDB78B308204B5F52D52665F0A91A5582AE9BEB8163A2E573BADA4511C098A825CF8C02FD2A892D9262AC18C1CAE24D2F29552BE18DB6CB30D4F3CF198C28DB522B08CE69DC5B49082D82C5066FDBDF7DEA1AAAA52AEF47DCC98710A7BEEB593AECB8AB47C5CD7261E8F0AC886E65D9092E57022B6D60C3A3BDB890ACC9188A5F25A373BEDB4939ED14628A366791761E891CF77D1541BE194E30FE18C534F62C298B18A01ABCB16E7A869C7B2CB9EBBB35865B9071E7B8C81438773F0E187D1D2A38E6C761DBE12800505A639B5B06CF6D24B2F2B31F919BFFCF20B9B6DB6994293ED79EB9DF71837617D0E9F722413379C2C3DC96B9C251CC791ECA482F85454243526436B1E25F02D7DEE4B8E9A5B248A6798A4AAEBA8696892B52B29FE5C45D1EB66C71DB7C33223F28A1A68EF58C99AB58B09F32EB66DAAA2B10E43E1549FFEB5CC3CF32836DB72145B6C351EDBCDEB9A0C5B6E3D99DABA0A226E52EBE2A8592C5DB25ABA92D77D96926F6BB8FEBA9BF03D03C78E8A944B22F0248E63E1F959695C81F05B6289A44DAF3ECDC2444045658C4143FB92C975F3FD77BFA269D17B408486BAEA683108068733FD3F35F3FF7441F8F9C0C623FA29DB188F270C96AF0858B5A65D0A93A6474B9D0097205C70DB410BDE49EF7ED59C7FD14934B498F8E62A2CB70D279A61F246EB6B121EF95C5156D92BB7889406C5BF6EC49090B252A0ACAEEFD2F5596AEBC37E0D4C3BAFF319F6DE773B315F3BA1BB5B2894B46025EA1B6AE92957F9A0438E2412EDAD05A990E05A69EFACE6A69B9F57DCD28B91A3C6114A660B29C78672FFD6AE5B4EBAAB4DCA5DA5F36659F8A6692B9BBD0ED3B089A8B4611886143C5EB608EBD6B613823CB476AE1BD5B803297C41F7A2C571A40C75ECBFFF815C272B72D24927C90358AEBE2BCA9F99A62E0B4C6CDBC590527574740A0C9D1C71C4516CB4E1E60C1AB81E55950D9289079802964B3E5FC253D228E2C608FF9C4F109679F49965597AAE6481C7F0F506B1F34EDB48811632A07F6F654677A4B2AA82A79F7812CB7208444E05F5336AD4A8B28CC298F7F24B2F61B34D3696A790261A0DC763C80B284A8E85728B44B4806620B048D9B48F25137465D2AA9D7F409811BEFA9AAB08E7D3D4580F22F0552A995D79F9C5DC72D3D5ECB0C356F4E8D14C7B7B378B172FE3FC0B2E64D6EC3934343672C10517D0BF7F7F860D1D8223A0C40442B940E445142FBFF83CC71E7D0C2FBEF82261B26DDDBA7538FA3C2489E1C38773EE5967D3A3A9994824521EAB6DDBE57509C9355F2C94CF55299EF494000B09C6C4C0308CF2F5A18E20B985D7B6AF5B2B30C5D51232028B59BB6615558AA36BAB6B08ADE1B0F5FA12868601790AAA49FFE10F2FE38B3837DE741CD34F3D92A9D30E243426E1E7E1EFB90F5F6F00DDE92E226E9CF675797EFA7EA98C4235F9748CFBEF7D8A6FBFFE95B6755D5A070BCBB2CBE32C147394646AC3EF7B07469A1D76DE58CFF444E0196C897EE8B0BE58A64F475B8EF9BFE5084AB0DD4E5BE95C69187FC566FE15D7509148B6F4686D442120ABDBDAE9948589467D860DEF49C82E61E2C1A41223089927A238B6997B1FBC82934FDF9DBD0F1ACBD5374EA76FFF5A09590A6BF812925F5EB0404A5E2A45B1ED2A3C299F4F20320A301D28F86BC069C38C74B3D77EDB2B21B09E849960EED75F697D82F258468D1D4A437DF84C875D763B80F90B0A7CF58DCD89273DC4675F75B0B6DD60C0C0219C32FD04860FE92B77DBD042FE8A697918A6AD7E227AA24929F08908C09E6AAD452945289348C42D2F7CF8C589A2DCB364A24A2C0B9E8E0D3F50BD7C157EA9C08285BFF0E65BAF95AF0DB3C3A96425471C3E95762532BC92A139DB54565611F611BACBAEEB12E8795B6EB919A17545CC6D069AB0E7A8BF00CB960CA44496E36AE10DB1748E302EFDFC8BAF64C9B2FADCE3DD775F912BFF0623B4F81F7DF02729519EF1A347E008287314532E5EBC5C8A96E7F32FBE26FCCD20CB36E44A374A297C4C591BC7B6093C1D63602B89E8F905B98F5E590EB6EB90D7674B57AF66CEC59771F89153F8F1C779B2B409FA2B231DB52D36DF78322FBDF0149B6EB2A1F21109346AC5C32F70ED8D3771CD8DD7D09DED2CD781379C3C995422811D947005FEC5F37EE6B9479FE4B17B1FE2C07DF6E28987EEA3A858ED3765C3B7DD6A4BB6DD720B76DE6E071AEBEAFF7F9CFD03DC2467F7F58F7E8BCDDB1A9B1966269864624E6CDB7E62DB369ED8B66DCC4493CC646CF3B6DA5D75D6D5CFFBFECFE720F9A17357BABB7861EFB5D75EBBAA8798DA11F1DD52FB2C1DEBA8ADC2170A622DC6DE92C9241139B87990C3D278167359F5CF06CD8D593CD5B8339D29C2429A44DC47850FFAF71AC0EE3B4DA15FCFBE52973B58BA649EE8F55C1A5BD6B0CD0EE329922608A27CF6E954BA556F0FC8499F71E8CE34E3782EB6C6B740170386D4122FB3C92A9D709D049F7D388DA573BB79EC81F7F8E2C3198439F59918326A5C8DB5696F3C1E93CD15B01C45F5DD26B2FFC1DBEA7C5D384ADD4275ACAA2A82E704D8059FD75E791F2B06BDFAD7CB14C33DF5BFFFF24F3DFF2FF79184DEB1E9565B6F81418E254B96611AE77A213BEEB475C9298CB0224BD0FA08E67321E89451B4B0E7BE5B71C229FB3074441DE96C0BE94CB78C2D82EFC529D1A0BCADE9F14975E7B12C07DB46D12282A11D871EB12735F50EBBEFB925471CBD2F09894E2D2D6D8A421BB49F2D7AD8CD969326C8B8B3787E5C75D9F17CF0C98FAA1B3E2954ADA2FFC0716CBFD3AEAA716F8BA915F6EA594F904FB374F102EA6BEBB44F1147C2836559388E53CA5F6C35C0B22C2CCBA2BCBC1C63348D32E8743AAB6BCAF845BF0DC29BFD8C53A614B1CC83163FFCF0BD72C73F4A7DDF74D34D4B79A2018088C0C194743A54EEF98F8A0CC68963B108AE6797F6978D928C97E9FC8E226E8E20CC138DF9EA571AA3109F76C6E95A5F20164DF0F8E38FCBF016B26AF512ED2F870FB34CDE7A73E6CD9DA5B1ED64B168E9A851A338E5E4D3B8EFBE0738ECB02338E3F4B3300F497CF2D1C7742B8A24E458668EC250EEA77E1BF04AA8DE9C4E65F0C5384476F8E38F198AF8FBF1E61B6FA3D1C144485B9F32E93437DF742377DC7E1BB53595EA4BB1C45A0E38F0605E5529AB4D25B0C99327D3B76F5F310BB10701B5F448B22A1DBEFAD28B1C7AE0417CF3F50FBCF1FADB242BCA499627C5A8FAAAECB2A094CBF7E8D143796815555555EA9F199F3C96A5F90829BDA39769B759CC3CE48322E6B1CB5C218F2D80D166CC389BED422CD94C42F398148BD2B806012B56ACE4A7693F97DA565B5B8BA92F8F1A3DB6C418A6ECB1B3B49E38C5824D7757415171A5FA1796E62322504F75E7745C01337713268E2197EFC257DA11E4039A367673C98537F1F1FB5365637132298B64B21CDFFFCF3CFA02A56CAE53C7B4336070B5F2ECDDB19DBC00B0C0FF7D2A6EE0A0DEBA56563611B26E6DA3EC137AF7EB89EBDABBC37FFD6303B6E9FC7FB5F8BE7394B9CBC6F360E68CD9DADD2919DB98B123317737C513DA60E5E84EB568BD555A2A2AA3DAD6AD0617054CB992B3C4634950F449A7020D988B6B27B0F04A036E6A799615922F748B6EB43265CF6D247EDDCBD9E71E23D40FD4E11CCB97AD550ED2AE632D397B8477DE7D8D934F3D8DEBAEBD89175F788D30B0E5E019626551266D355E22CB968A4CAD44A28E286533961D623B6802270A5092A5C10A84E08E86B4AC2C8141F7FFBB548AAAA655EE326DEAEC6CD7C4C44B466194E006D14BE3143FFDF48326CBE3D0430FC53C4278D2C927A8A4314DB5EE1DE4708B94E77696FA9648C658BF616DA90F8E9CC7E4DCC6C163F1FF009FA193061C8C30F29FED99525BBEFDF6EBD2B94D89E880030EA05FBFFEBCF8E28BA5F37CF0C107CA7B5FE0838F3E9482BF9A5F7EF9A56464ABD7ACA1DF80FE2C5BB65C91743E5F7FFD2DB2773EFFF20B8D6B5EE393A22811C611909848615BBEE6C4C726C202E567575E7215471D760C599542A47B918CC6E959DBC00DD75FCFD34F3CC93D77DEC5C71F7C28C1EC19E5DC97F0F1E75F70FBDDF7F0E8E34FC801D2F88E4F576B275F7FF135D75D79AD4A4F17F2C3773FF0EB6FD3E9A912D3C2E5CBF1AB2A38FAD49359B27E0DED12F81AFAF6A62B97A153F9B2293735B7B6E0782E96636B6664A296233B01DBB2702C1B5BDF642A0481EC42F3D75D289037DB622E5E3482EDBB8A9639F28AB1EDA90E2CC716CB28D06FD04006AB4E3D67E17C3A32293636B7F0E1079FD1B8B18DFEFD064B5C2AC37363D88AE68B16ACD4B844080A21E68AC59CA3B1A8A5908586BA5E38B645A190C1161DB66D645FDD72BAA8BEBB7A7795A264959AA4F0BD288EAB767B393619D38BEB6E3C4F0E5A81E378140B2E8EFEB384E6F512628B41B6D4A7F51B1BE9E882DAFA3A62512FBEC9800175FC172FFBBFD85EDADCB76FAFFE7DFAF87477C35F7FCD558A132837AC51831D4CA733E9A28636426545AD502BAFC43F4D5757873A8506B49BA27203D3D950035B28E6B02C0BCF8D94CE6D9C2B95EAC218B32BE3CA2997F0B529B452446245B2F9664D66468316F0EEDB9FE0CAF9F3F922233719C4E8314331658F810387B0403549CBF24483D26CB6D90466CC9CCE430FDD2F039FC615575C26AADB5432E2D6E626B5BD16437BE3B132CCCB20B871A27C3E6FBE9696B2B2325DB3C0860D1B4A0EE1C8019B9B9B4BEB221135507BAD5AB5AA248EECB8E3F69CF3AFB3303F7173FAE9A7979E49D6E6D2F56C4D788372C5B6B6362A2ACAA9ACACC4139DB26DBB340E464033E09151CDB4A979238E6361B699EB99F62C5AB448A0B004D346B3CE50CADEBDFB4A85DE867EFDFAE99A7B3171E2448A45132D622566317FFE82D2FEBFFCF22B6F286FFE5EA251AA3BC3EAD5AB757EAF34D6E65C79516844ED9B3634F3E66B6FB3CF5EFBF0CA8B2F539148929058545B5DC59EAAF39E77EED94CFBF1070E3FEC10964B407BEAA927F8E083F7307D3DF5A453193572349E1C38AF92CF8AE52BF9E1A7A9FCA8A5BD3B851F4F50D7B397CA4D27E0C6E334A8CD83878F20F43C76DB6B6F36DD6233ED13A35B8E6CF92E8D72E28A9A6A3AC476E2B178A91FE8655996FE4F69CC4CDB4B638445596505224A02A99C58491E6568A539B21DD473E6CC000010004944415434DE6544A3BEE8714263EE92D535CCF676D5A657AF5D55B2951E3D7BD353E25D54203078C80005922C06F8E6CD5D5AB2ED88D8DEC60D6DBCF4C27B7CF0EE0FE432511C2B49C44F96E6C9B22C45D13C09B12A735C561585A4A2B16DB92412710CC34A675A4AAAF7BFCE3F41CE195560CB94FAE5D89E7CC825080AA5C054535B0104B4C956BA04A4C9A4AE257BC8E7BB7B68C33FFED9FFB8551B070C383EDAB75F8F1E52FC59B3B69555CBD7291776E8D9AB4E0D08D4A97251A7048F3EF232B7DEFCA03AEA10F52BD5897235D62212F1F145412CBBF09F0E28EF70BD105B796A31C860102D080B4454DB3451CA4C9065593A364F36DFAE6343CCFED23658B86015E954015779C78041F554D57AAC10CD4C673225441D317C940C7C3BCCBF0A689C79FF03F6658B2DB6C08835868219C07094E7F4E9D39B783CA96B58B89A714B83E7D8502CE430EF6631F4B6AABA42746C45290216099573B7EA7A6B84B469705C0E3AF4301A1B37F0D9679F956E9878E79D7778EFBD77545E7995B973E762C0C9B22CBDBB18CAE78B6A999CD57C364061DA94D335CD4FD396CB202B452973A289B220217227C64077DF630A975D7139FF7EEC717202B05E7DFAF2F22BAFF1C38FD388A8B4F1C20B2FF0DDF7DFA856BE41DAC4105E7FFD4D468E1C89F9A10473F3C3965B4D669FFDF6C750E83EBDFB4940CB631CD8B00D5B606222F969A79EC155575D058A6E551515B8329EC30E3E80271F7B846C771B4F3CFA000BE7CD94C30EE6D65B6EE0EE7B6EE7B8E38EA1ABA31D9D10BF6853947A9F88268824920CD96413F6108338E99CB3B9F1EEBB182160F5C478769AB2BBE6AC96B2F24AE2125C4CAE1E4B26E83BB02F194D70BC2C891771D5F776D1EE32A9CC2DB2C0FFAF3FA50496569988AC37395D88EF45349F715CD793EDB98402359B1047B9735EE9404E2530B4CECC9501A2F7DF7F9F790B16B04E2CA9ABBB95652BE6EB9A1BD867DF5D90B9A2133077D6220A595B695F8E4F3FF98AD75EF884271E7E93671E7D8F179FFE00C90058455F4E1C128B253437190D5F81B26425E9544E012D4726AB0015CD306A6C6F6EB8F902868FEC8D65E789443C32CAAF438A0462158E2276B22CC2662A8D9A3EB52B453169647939129393BA466A8059FF4F8BFD4F1BCDB6783E3EA2A1672D463C5DA7928751F53C2F22B44BC8096D72699FCF3EFA8D0FDEF9911FBF9BCDA2051B080A71525D9622B743261DEA3D046C0DB42BA37608C21C798910965DC4187532992CA1685493EB3A718D63844034D9A05C51C28F894C1BD6B560EAAF96E5082462F4ED5F4BAF3E1598DFBC8AAAC67AC82187B0D9C4490CE83F983E7DFAA9E65BCB2F3FFF86296BBCF3CE7B148B01422081430AE3A41939BF85C37F5E81AE1794DAF09FEFE0380EC3868E509EBA91EFBEFB8EE5A28426677DF7DD774BEBA64DFD19F3544D656535E696BF952B56138D4635493129B7ABD861871D4A40115714B22C5BFDF6744E97CACA4A8AA26B06B46A6A6AE8E8E8288D4B8B14DB50466A9E0233FD3539B839C7375F7FA7D2D9264A299A6850ED78CF3DF691D35DC38D37DECAB9FFBA90C71E7B4275DEA7F5FE98F2CC5DE5C8AF73D0811A8BCDB69031E539E184939822012997CBEB3A3E8EED615916EBD76F143D7E8AE34F3C9199B3675229BA6B2BA11D2215FCDA2B2F63F2569BD3D2B8963FA64F53747638F8A0FD79F2A9C7D876BBADA9AEAB66C6ACE9BCFFE17BA59AF2679F7D2EB6D68D012AA327542A924FDC7C8B12B0B8D118961C2C1F06945554B14AD47FED86F572D80865B2D4F6F6D6520AB241CCC7F4DB3C0A1B8944282A7218B0432FCBB24A6D36E3630CDF2C5A5DFAEBD2F805852299AE3485541A5416F46D0B57D7EB6E6BC691FD940BF042398E06844E45FCA10307304AACA0A97123D37EFE017377DDF1271EA634E555D9659776CB20CA2061B419DB7658BD6A0389684FD29D31DE7BFB07DE7DEB6B9952946824A9F134CE9CD77E76A9CDC69E0BA2FA71A59BD178911EBDA39C7EF6A1A5489C2BB42BF2C6C9E572029E288E00D37442DDC35660DB6CB34DB11C5B8E5B2CA5469E0393A54D392E13CC7EFFB4FC978EEC3AC5B13D7BD523F0C618ABAD8ED9968B7918C094499AD66779FAB177C9740A95BA92DC71D353FA1CD100561375EAF0AC4A5CAB5C6AAF433E136A005C5C634C8A825688F292180529C1ED2D29ED17279752EB0B098A99A4A28147D42B1732C20A3101D789959CA5A848BE72F502E6CDFF83997FFDACC1F1983D6F2EABD6AE239B2962EE3AEBD77720071E7018BBEEB227175D78790935CDEF69555426280A48424DB665597260702C574E17FE9FC5D2BB85E9E3C4899BF3D557DFC8917F10457D4BD1E836962C5D469372ABF95260FF9A398B3163C670FCF1C797EAAC8D1B9BA9AB6DE0E8A38E65D2A44964B359A64FFF83CB2EBDA2E488C6308D78669C361012B7B6B4637B2E5139BB1F8BD2DED58979CFC9189B5ADAE8290A7DC2C9A7B0D536DBB2CBEE53D862D23624CBAB0560FD69E8D987CAEA5A7C096A96ED12532E5B5EA6B1565E125554CC658B20F47DE1F99759BB66A3AE91C428B1AB56ADE1AB2FBFE1C0830E29897291B8476015A816AD3BF5B4E3E93FA017EFBDFFBA58CCA93CFAEF7B39F4907DB9E3CE9B39F890FDD49F6E3EF9EC438E38F250A6FD324DB9785F168A6A2F5EB91C57F5E86C41D456FDEA2B2AED6113733C39578621FD07522DA735D1D0F53D51ED1E58BE4B6D433D9658C0B2C58BF8EBCF3FF034279D6DED3AD2222BD5D812B0A1976DDBB2BFFF986AA075321B2CC7C213338B2BA894F951B29D9DC43D172B9B262BA6D0A4B467DDD2E5DC71C3F53CF9E003ECBDF3AEAC5DB68C888E9F34610207EDB30F9B8F1BC725175FC0C5979CCB6BAF3DCB79E79FCA9871C388277CBABBB3FCF8C36FD881CBD08123C948C02AE462C4DC7A625E0D61C1D3BA3C9EAEDF2D1089C69344628952BDDA89A0F6A5E4C4316EBEED02468FEB4D65AD4F68E769EFE8C4D6B818DD058DBB492D43E5C845D598070CE983E33B041A813973E72BB0C04E3B6F8B6B07FBF15FBCFE333AFFB05318E48FABAEAB4480CE72E53FA1A24928B4AC6BA846E3CB92C5AB24E5DBC4A375E4B351DA5A0A5C70EE751246DEE6ADD7BF62E5D20EA165544E5AAB49ABD40024088B71081258C44B54DC3CC75951D683A0A06D85721EFFF7EBDC72E3232C5BD2282777B0AD288B162D25548293C9A4A8AC4A522187DC7AF2961C70E0BE0C1A34A0A43C6EDCD02815753D1F7DF8196FBFF5BE22D5B3BCFACA9BDC79C7DD7CF2E9A77CF5D5575896854144C77671DC887A6EE368606DF35DEF9665615B2EAEEB336CD8303A34F0E6668FE1C3462817DD5C40122F45B3CA8A6ABEFAE65BA9A66D5ADA15119FE0D9679FE5C71F7F9411A4F9F6DBEF79E08107296ABC4C9E6BAEB16CE90AE6CC998BC9599F7DE6F952F4FCF1879F14354FE0FDF73EE0EEBBEFE5BCF32EC03C446F14EA871E7A84C71E7D5CCB93BCFCD26B3CF9C453AA573FC8534F3EC7FDF73DCCC30F3F2AF1EBE5D2F2F9E75F327BF65C29D74B31B5EFBABA06897A9BD1B76FFF1283482A6F8BC8E93F53F4BCE8A24B686BEBC0F3655C56C0E9679E82112EDF7DFF5D1A9BD63174D8206EBBFD664E3BED24D1BD092AAF7DC5238F3CC4C5175F5CEAE376DBEFC8763BEC48603BDC7DEFBD1C77D209B832402FE26A7C7CD9430A57D416A50271DF63C592C59AEF90665500229E8F838589B8E6470336AC5BCF2E3AD7F0C14314F9A3D4555513F13CA2AE004691D602CD878565FDBF17E3D8AE9CD8F31C223AFFAAE5CB79F1A9A7B84582DCC9C71EC7E9279CC08DD75CCD1B2FBF4098CDD22086B0CF9E7B70809CF7D0030E24941632F7AFBFF84D60F4CBB49F59BE7C5929E7FFFAEB2FC4E67ACA810A98BBFDA64D9D0E6AEDE8D163B06D97B83415C3307359D1E978443DCC130A182291A834A16E0C7BF4FC10EC2E468DED53A2D33DFA44957DB4D2D9D584ABB4AEAC3C0E564024AAFE09F402E5C7E6BBEB59A5E0685996824B50BAF3CCF857BF3E356A4BBA7607AE73F98797FD0FDB4A9B42ABD0AFBC22A9814451A5591D328704F4E8D94036D72D5AB99898A84B365320283A726697756B3A79F5A54F79E2DF6F73C629D770C8016773CEE937F1DA4BDF32EBCF0DAC595EA079BD8D7940BB904A524C27B08BE574B5C0CB2F7C2CFAF21DD37E9CC7334FBE455175B530B445ABDBB0EC10D3E1F68E163EFBF40BEEB8FD6E19D8233CF1C4133CFFCCB3CC9E399BE9BFCF60FAF4992C9ABF88F56BD6CBB0A2F832D8C52ACD34363529976CD140FBD88AEE61E06169A2B212280C48FCDF278134378A3E39A50F951887BDE6EAEB9834696B2C4BFDCB1539EAC863308E91CDE4F9FDB73F78FBED77A8ABABA7BF224FBF7E03983F7FBE4A387F6268F2269B8CA6BFD61B43F8F2CBAF4555FF62D5CAB558028BC58B97B1DF7E07947E7A67E8D0A142778FA38E3A8A9D76DA45117E5FF696F874F0C187B2BD1C676745946DB7DD91495B4E66EC984DE927C6D1A7F7002C6CAAAB6A24306658289630FDF799A2FCEB89F8317A34F42A89759F7CF229ED6D9DA5FB958D7E608CCF2C0551C09B6FBE99E19B8C64D6ECD994699E2FBBE2724E3EED544C2968D9B2155C79C5D53CFDD4F32C9298B8A1B1557479135A75AE9ADA1E6CBAD9E6AA28C491D9530803F96D91AEEE0EB5A55B465E2C2D96E24B99D886552C3078C0007A4BF81B3F7A14BEA26F7924C2DC9933784B39FF8C5F7FA7B6BC927C779A6C67B79C46E7D55887C54060DAA1F9C8969C465320C7C8E278B66AEC69F53FA071C33AE5B11FCB3ED7118FFA24C40EDA45A16BAA2AA9AEACA05B11FADBAFBFE4CBCF3F93CE328FC95B6DC951471CC229AA919F24B1EEE8A34EE0B4D3CFE48CB34E66FB1DB6C50005AAAEAC5FD75C9AC3F2F232EAEA2BC9E5BB711C0B9382E4F29DB2C71CC5A216F5D413F8184775FCB41887C339E71F46436F475970376EC492DDDADA2BAF7374E93D8BC2B316174B7E6F69EC42951D31635551862B705AB776238E5C4DB8467959A47E5EC39208FFF0D2AE7FBF75E2C4533D394EFF4A893E9934329075A50BBB0E18B1CB13222E5BB644839CC6167C38B6AE1546E4CCBEF64BE258D5A2D46574B5FBA57F2CFAA5E73EE5AACBEEE5B4932FE384632FE6D8A3CEE3DCB3AEE7961B1FE5D69BFECDF5D7DECBFBEF7C2B5AE56187E52C59B45E7D8B68B23C0C25CC28AFB55534DF6DB75D44FD2E90D11F87F951BB238E388ADD453D070C18C4D8B1E315892648F4DA86238E384C133359D166138C32F9FAEB6F483CA8975167647021B69B50E7D519FDDFF723E4443B1CC72D21A27184742A8B11A75E90A0F49BCA271DCAC78AC590FBEF7F507DCE52515ECEA1871ECE844D37C3F4FFE1871F5134EED6B61C3BEFB46B29F7EB94513A8E474446BBDD763BD05F4E6D80C396236FDCD0542A0F5996558AF686AADFAB0877F5D55773D5955773D34D3795E8EF3DF7DC23677A5625B697F9ECB32F94F77FAEEAC16CE6CC9927B1AD15F31456AB68BA592CCB12A8D4B1FDF6DB9744AFDDA53A9F74D2498CDC64B8FA972B29DD43860CE5E0830F66DF7DF7E5F73F666098424F8968A3C68CE705A9D6A7A9F67CED75378A717C2FDA79257DFB0D1425CCB0FD76BB502C38A453457C2F415B534769AC2AA44C47640BA10CD1004447577B8962BABE8365DB256579E58A1534AD5FC76251C64F3F781F375FA04355802DC74D60FCA8314AC7BA59A8FECC13CF44531C00001000494441546379F8C187384B02DCFDF7DC5B02E9FBF4FEFAEBAF1308611DC7C1F77DDA3A3BD49F2C553595D4D4542935A8D2D58B2A71F561C79D77E290C30E65ABC9DB70D8114772EA5967F0D1A79FF0A91CD93CB0B1CBEEBBD0A77F3F22311F330F96E510571F443475AE0A8C5D7BA2CCC21EDAC45CAA750DD72FE2B805CD33983EFA724E47D1D715A05896D6919380D5CC965B8DE49EFBAFD1F9CB75FE02863E9BADFF9F0B7A19D7B3B1746DCBB2D4B7029EC6ABB2B2BC349F1DED294C7B544DA3B222E926492474D0DFFED97FBB451B9A9BE38920CC793D7BD691EA8636D5075D5180AAEA843A5C45A19867EDBAD5D8DAD7B56C1C7D72423942CEC22E46097311E5CAE5C4DD7AA2761DC5748C54BB4BBE3B06B972D19E32562CED62EAF7F35477FC8379B3578986873A262E3AA1CE151D8A058BCE8E9440640DB1580CCD232B562CC3FC624573639758804F5B6B8AA143866384864D2462B4B7B4CA7947D1A3673DBDFBD4CB101B686CD9009623BA3C96E79F7B9B071F7C5A4E348D3F55175FB67C0546C82B14829273983B991E7CF041BEFCF24BCACA2A3029C530D1EC214386E0A89F7535B58C18365C439BA0478F1EECB9E79EECB8E38E2576B0E9A61338E38C33D879E79D313752ECBFFFFE6CB6D966D4289F3574F0D24B2FC544DFADB7DEBAE470E6364A732FF6BA75EB70D4B98B2EBA88975F7E99279E7C9CC71E7B4CC2D6559C72CA29F4EEDD9BD1A3478B09244BD735A0E23A1E13276C2ED0B4C53CE21830F9F6EBAFF9F0BD77B9FB9E3BB9E7DE3B44D7EFE0EA6BAE60D2E69B316BE69F25407BEDB557B9E5A69B05127772C9259771CAA9673276DC446CCB97F195EB1AD5DC74EB3DAAE15F4C1FD55795AE327EC256AC5ED328104CE1C9AC5C2B8EEFC6950747E86A6B23100DD664B172CD2AAA6A6BC814F2A4F3193A335D84A2922D129EB232A2209765F5E2257CFFC597FCF5EB745E7CEE79899253F9FCB34F78F699A7F84A75E9850B17CA49730C50044FC87ECD7733361181A101737323485491D7F11D52B93435BDEAF8F7D34F72C77DF770F9755773F0D147B3B7806A82C6B8AA670F62E515583A56A5600A8E45AA902310CD0D1D1BCB814290D752C0F5A14FFF1E1807356C25AFD460B522A32BE01838A887F6E9C4D6F106CC0DE897DA92CFEA1C39BC689A51E37A70C125C753516D61FEC590AE5417A090ABFF2398F9CF52FA02A1AB45D7D76635A3040EB60DB512120BA2DCEDB2F9B56B401904353515D8E492FFE7C8FFBF6FF6FFDFB5FF67652C9BAFF084B435F5086D209FD355D5A05E3DEAD4A110A3329AA8E57B51C2C0C174D0C2C32CB68C427389AA0A25A70C035FEBA3B876424B9926DE9358A0CB171310E87B3E5E8AE4841EAE13D5B9AC12329968B376ED7A9DDF2528422E9F52346D55BEFB85D0FA296EB8FE66AEBEFA1A8E3BEE0466CE9CC9F3CF3F2F07FD86B3CE3C8733CF3C93B3CE3A8D134E3C964F3EF9842DB7DC8AA143462B6A060C1C384A0E51CBCA556B31CFB41ACAF9D34F3FB160C10239EE728C30668C68F0E0812C5AB480CACACA92E319C5BB50CCF1E9671F9393FAF8C4138FF1A8CA34C6F9EAEA6AF9F9E79F3174F5C69BAEE7871F7EE0D1471FC1943B8CB2FDF9E79FCB712E9178F61D575E7965E97DFEFCB98AAE7FB15CA2D17A5144137DAFBAEA0A6EB9E516CE3DEF5F8AFEF7F3F8E38FB26CF912FE9A35A3148D128918E6F6CEB40AFBBD7AF6E490430E13333894FDF6DB4F517838575C7939471F7D047BED3D853DF6DC95FDF7DF9B4CB65B401865F5EA15983935912408028DB5A7D9B634372E1595B56CB9C564B69ABC3D83060FA7A6B6A78E2BAA9F01463D8F45935489C6A7457F5BCDA381CA357570A94D8E0CDCDC91651603B46FBCFA1AA70A80CE3CF534A6FD3455F9E8AF9AB3AF74FD95D8B2D86FBEF9465AC37A0161BD802329208A96D63B8E53021B035A3DD537039E67FFEB1C0CC3C82ADF8DAA3260C6DDEC67E6A7A5AD95EE6C866A8D7DD1B2C91A1395E359AA41B709815AD5564742544A0CC08DC4300EED28A7C5B664D3594C892F1E8B62EE764BA5B398BB003DDF2E31A84065B57C4E63246FDA6997AD28861D1404028EED6BDCFC52BF5D4F7E506C63CF7D269522712C99C771E5D8F21BD3564AAFA0F4FFFFFCCF02E3C4FFF9528AC4E6A319938090EAEA4AFC88ABF604CC9A35CF6CA2477D351AB2EAD297BFF99F3CE96FB668B5E3642B1AA42C6A4CC8A60339903A1AE4841A15FFE990EB894616D5304F8E07267AEA302CCB5267D46039BDEB5958764029A957434D832DCB52C31C1954048D0BBE4A4E31BF4C2770752E1B4F48EB3BB6D6BBF87E84197FCE219B510E960F300AFA430FDFC3B7DFBD87291D7CF5E5E74CFFED77E6CD9DCDC9279DC08DD7DFC4DD77DCC7EDB7DFC505E75FC4E9CA7D2CCB1205AB01DB532EB898BEFD8733580E3DED97DF4BC614D1442E95A3C4933196AF5CC692658B19292A6A28D5165B6EC6E8319B48B87B8D78C4A77F9FDE4C1837164BA8D2AF8FD05EA247595992CACA0A2DE5545494138FC7E8A94870E041FB970C748F3D76A7AC3CC961871DC6D9679FC9EEBBEFCA05179EC71D77DE46BFDE7DD84E1430934AB1CD565B3374D040466F3282329D63D488E17475B43276F42624A211CCFDC44B172DE497693FF1D20BCF0934A671CD35D79428F22E3BEDCC8E3B6C2770F886830EDA8FABAFBA980FDF7F9B975F7C8E575E7A5EA5A347993B6F86C4BF17344F19194A5663EB629CD992F11BBA1813E38927CA30809C55FEAF012BCD872B9AB993CE4F5824D5D9C10A8D55474B136DCD4D74E552648202D97C8EAEAE2E72729C36898E1FBCF9364BE7CC67C18C59AC5AB8045B29C9969B4FA2BCB28A408E3160F830068F1AC1E49DB6E788A30EE7AAABAFE6A2CB2EE588A38FE2A8638EE6F8134E609BEDB7C3A8FFE3C78FC7DC326BDA6840B44C4096539A65BE1B07364B6B57075E2C8E27F5BEA8309B91AD44CB64FB5E4CACA040E044082C9BB4FA158436A1F6314B51596C5A51D5B66D5D23A23420A6C89B9693A731EEB76AE57A8D4791099B0DC7DCBB60D88565BB84AA08148B7945F12C871CBE33279CB21F81D522DB2D10EA9CA954064B921FFFCFCBD62707425F8B8EB77476AB806559F2A502B6E5E2C83E8DFDD86A8B634758BE6CA58E819EBD7AE0DAC56D4B5FFEE67FE6EC7FB3096C8AB15EBD7BA079222DE121A59CD1135A55D724D59110CBB2281602CCC43B8E836980E94431C86A5D0E836E969DD77B0E4B3563597FA9D15921ABA1B168402391888C2A5F427DCB52474114B91BA34EC7255A18F45AB9623D9E932499A8A4BEBE96FA1E3EED9D5D148ADD945724D4968042214B5B5B0B26FF1C3C7818B5D5BD55071E85A9A1EEB0FD8E3A6786BDF6DC0F2316D5D4F4E44129C26FC8D842CB62C080FE18BABB565CC6FCDB4DAFBFFE9A44BCA5ECBAEB2E3A6F814E19EFE0210339EEF8A3257A54B3E75EBB138D79DC75D79DAAE7DEC0E5975FAA9CFD6C2EBFE25229BB172ADA5ECED5575F2996702C615894E3EEAEB1414E23C147117E1319F0F632D22DB6D89C2E89437BECB93B7DFBF6C13C6678D5D557B0E79E53686A5ECFA4ADB6A09726F1F8E38FE3B2CB2FD6F92FD1FB258AD08F49917F4AECE3597D7E5CD1F768E9014768DF9E3CF7FCD3BCFFC13B6C29007AFA99C7F8F0A3B779EDF51778EBED57D9FF807D54AEFB03E30C7E44C6AC89D5FF357E21E954B7984A37CDCA5BCD0F2CC4E4D4E6A691551A93DADA6AAA45EF5C817253E37A962F5DC0679FBDA7F4E46E4E3AF178AEBDF65A2CCD5D4D4D9D6ADD0D02FD1CCB449F1DCB6560FF418C1F3FA1340F175F7A09CFBDF8024F3FFF1CF73EF400D7DD7423975D7525A79D7526DBEEB483C0B61ACB7389894E270588A61DD8960047C60F5880655998886CD29442A18083556AB3E74630366596404E9632F62AA72DE8F3AAD5EB09B4A70A0812E442CD039A0F57E78DE28AFDA55372481D6F74A0946AD115151518DB34CBECD9F3B57F801F2DB2E556A3B1EC0239A50CC689E34987C38FDD93D3CF3A5C00E5525459D4309D508067A2712E5700B50F1C9DCF2CEA876C1EF3FA3F8EEC38967C25D41A1BCFF328AFAA242FA66359B644C31CE6D520B6213FDACE7CFEBBC5FEBB0DA5F556E83734D4A92360F2E330B0306253BD78BC65856A40915824028A4E6A8F0625C4B143BD074006DBCE51C87711CAB12DF29A93A2B623A774716D47DF2D82308BE382AB9CC594240CCA46229E6AC3712A2BAB756A87E6C614996E686FE966C89041B81E14C376BC48965CB6435130AA6BE5759DA22627A2B6A688F9158A6A755455D673D699E7934917449197959E0832C0B3E5965B72DCF14761ABE16FBCFD4629BAFDF9E7F492531F7AE8C1ECB2CBCE7C5EFA558C31F4E8515F5A6F26CF0C7C5D5D0D024DCC84C562117E9AFA03D75E773577DE793B2FA9E491C9A68827A2987D6B6AAB3431594D92232A1F53DB6D1D6B6941A0931630D5951CB06FBF9E02892A14AC94135529A237D0A74F0F7AF769A0BEA15AF4335E5A3F60401FF5B70C33FEE6DF6FAAAAAAC04CB461108639D4AB6D35D5E5148A19E5C7B7979CF7F63B6E1135FE5CF96D13861A6AF448297A7ABE452CEE51286631CEDAA3A146147E91528D45DC72EB0D028947D59F67B46E815289F7F9F5E7EFA50C2F63C4887E62126A53D421291AEB8596F48F2CEDAAAF0F91903678E830BEF9E947BEFCFE7B9E79F52526EFB83DB18A321AC43EEA1B7A52535963823BD1A8C6C3D7F56D08E4B0B63E674C0E2DF030F75B7B32EC2008348E4E09644CA0F035F9058992321CE92BCB78EA8927696B6C26D47EB9740E5379C865038A05F5B26831438C60C9E2E52A2F7DC26BAFBEA3AAC82B3C70DF83626D777197AA1E77DFF510F7DFFBB840F9312EBAF85A6EBCE176CACAAAE4B831397D407B4717BE403B17763071ABE124CA6C39734EEB2845E9830EDB0E27D246476733B15882BC029B65BB8ACA39CCF8626874100589C00854345498A88EA005BD8CBDDB3226355FDFECD21C5B0EF29B8094D80D215456951304619576F8DB3FFB6FB76883FC365A5D538EEB435B731B5668CBF832945726B07531CB025F9D2C92A568A5D4CE2E9C6817D1F2345EBC0B37D6A909CCE027BAC1EB5499A29340FB599E9CCECE0AD9DAB1EC8CDE3B2906395CD7C5715C0CAA8672FCF28AB8B0CCA179631315C90A4C94B07496175F7A8537DF7C9D975E7A896BAEBB9AF7DF7F17935B36AA4E59A7BCCEB1A318653599A8C077628AEE393CDBE383F73FE415953A3E97A03266FC18162D5D4C9BA2B8A9F31645937C19E5A9A79E5C5274DBDB5B4BA2D3DB6FBF295A9C50BFD374A73A31836E00C7B4352FE4FCFC8B4F79F0E1874B11FDC0030FC4FCFB49175F7C21AB56AE2127444E24E25449F5374F4919A4EF2171AC412598A028D0512E140619D5A1D78A6DF87292D532C456BA54874BC4234464D87DFBF6D679329A0D4AE3D3D1D189B97E32912067228E224F4274D8DC6462F253E3E09EE7505D5DC9A1871D24E5FB3A060CECC38001FDD8A01CDC53DA421896C63297C9D22DB6210C25A2638C426FCE6DCA4E4B962F63E6ACBF98376F1EA6DEDBAAF1A814806FB6E5169C75D6591C76C4E1ECB2FB6E3C28A7B8E9BAEB292F4FCAD80A34366E94B197515651A1067B24CA2B083D8FE56B566104B06E85BDC0B2292A3C663345313D399DE5CA913D3AC4F85AD4BF9C0C2F941D3436B5B04173BF6CF94A394A37F3E62E90FEF1AD98C88BEC849A88A70000100049444154A5D25C834061F58AD5D2339A983076A2CA763B8BCDECC35693B65135635FAE539AF5DDB73FB164C90A1E51CDFDA3F73F5149B2514E120AD80395343B58B37AA340FC37BEF8E22BE5A4B3E4F8334AACA2BB2B8DE7C654936FC7A419D198C3D8F143E93FA84A7DCA53089BE8D137891FD5E7623731F98101F68258826559388E2300CFF1FFFB0A40941AF44EA8310B4AF31A881DE50B69CA2BA20A46AE7C00D942166C8827A33A26D88A7F7869B7BFDFEA38F6EE3D7B55CB90A0A3AD5D1755B4559E58A52843585047914297C08AE4C9DB2D0C1B57CB95379DC2F5779ECE75779CCAA5371CCD45571DCEBF2E39940B2E3F8E6D761A8D1B4F13BA7268B7052FD1054E27AE9FD76261EE3376EC44290AEB7F6C2A6733FF14898B451864B1C31CAFBEF60A1F7CF0A13AEA4B4CFA9D1D77DA950F3EFC9881838690C9CA90363463052ED9741ECFF195CF2DE7C107EEC397931AA5F8FCF32F280945E6F6CA0E9593BE91E892527E6A0C2CA79AE5BD0F3CC8B537DCC8BA8D1B4A395AEF7EBDD96D8FDDC807792EBBE20A395D2B26A2A7BAF33CFAE8137474A564B4E5DC71D73DEC7FE0C1526D573262D42625836B6D6DD33C580452746391A49C255EFA9ECFE6706D0F1359366C582181ED0F1AD72F63DA8F5F71E98567F3DE9BAF52548DBEBBAB4D51B415CBD2392CA4BCB7966EFA78E98597695AD748D4891089C4686BEF241E4BAA5DC5D2929592BB6EFD5A1E127D7D5EF9712C19E7C38F3FA4BDBD9D9CC60801B2A3FCCD92C31840B22C4B76156ADC2C362AAAF6EE3F80830E3E9CD34E3D8BA38F39818F3EFB9237DFFB88A79E7F997B1F788C499377C24BD612387119721C4FACAC2BD5C16F7FFCC27BEFBFC5F73F7C5D8AA006BC3634B551DFAB374B56ACE4E5575F911AFF14D75D7F83D2846BB9E0822BF47E3D679E7531175E7235EF7DF805E974A8B9B5F953BAC8F32FBEC68D37DFC1E1471EC7C79F7EC185175D2A96F1A098D2B7EA4B9A850B96949CB841E0DD6FC01076DB7D5FB6D8723B76DE7D2F36959ADF5BB5F684AA0EEB366CA4BAA28AB264B98EEB64F6AC85346E6CA3A33DADF108C40CA2D84E8142D08DEB151455BBB1EC508E619191368422694E6299E3855C7AF5690C1F5B4DA23A45BF411A7305A0D0B208AD404B410E6C95E62BAFFD6DDBC1352869E508C23496186AB1982294D346E54706341113C98AAA7BDACF968327CA1CB2B90E6C62BA7688B9412F5915A3104A2D568BFEEEEF1F1D390CAD2126A258DAAB5B39299A784B34C08B78A5C65ACA17B6DB69332A6A4533260DE48E7B2F67DC66FD1832A28E51E37BB3D57623D866C7D16CBFEB6876DA7D532EBDEA54DEF9F0593EFDEA2519C52DFCEBA263D86687710C1EDE40249E574733EA44277EC42159E9D2AF7F03867A1485DE3995318A72E6C30E3B84E38E3D8186865E2AE09F4B2251C1E9679EC5B8F19B958CB9B6AE8EEEEE4E3CCF66F98AA59C28C57AD5AA155C7ED9651C7CC0C18C193516C7F6A008871F722877DC710737DF7C339B6FBEA5D6FB8C193D811DB6DF15F3BBDDC7CA882FBEF852468C1881F9570ECDC3092B572D27100FF23C8F68242E677944C0F2119E1F65FDC646CCCDEE0F3CF0808C23C6A5975C4E4555A52618A1B3FA6759388EA388DB454ED11C02D6AE5FCDAAD5CBD4EF6EDE7CE315E1639E45F31760A265341A252B11C9721D96AF5CC1A5EAC3F5D75F5FBA7BEC24D586FFFAEB2F0A2A91789E5F3A7F51ED4286E1AA6D465F38500C61A71DB6E70F89813BEFB813BD55C232D78F8AD2764BA18D26CB28CA5E2DCBA2B9B91553E6A9A9AD272DA069A8EF497955B5DA9A52EAF033BFFD3983EFA74E53BEFDA6F2EDF778E7DD0FF8E4D3CF38FEC4934A8AB251CC53E96E8D4D01D3AF5D76D985FD0F3890F32FBA10F38FD56D3D7932A61F8EE76ACE121474E1D07658A9FC75C9B2E5CC99375F947E054BE5F01F7CFC11EFBDF71E8B972CC1761CA2B1983484FE02D429F4E8D18BE5CB976B1C3DCC4FFC5E70C105BAFEB6B42AB79F316306F3741E73F34F4662D8C68D1B296A9C07F4EB4BB56ACD996C5A8EDC4EA56AB5F5753D983469129B8C1826B57F6F8E39F6504E3EE518F6DB7F0ABB4FD9896A939EA8EC92959ED325B08E6A2EF28A98B57565DC7ED735BCFAC653AA08EC822787B4C41B0D3B338BB1575B3E62D699CF86C585323657F668DE0DAB741D1F5352759D08AE1793DD56626CDCB56C7D075F6364803E23C6A455B851175B36C03FBCE4A27FBFD5C6F22A2B2BB16D34D1CD25E775CCC0AA539665E1B801BBEF3991BB1FB884732F3886789926D14E2B42F9681719591785A013C7CB10586DB811E5CB4E2399E22AFA0DF6D975CFB15C71CDE9DC7CDBC53CF4E8358CDDBC37A1D74ABAB88148324BFFC17574CBA8F22A03140989C43CB5C52E95991A1A6A4996C5257CF5209EAC24AB418F487DCEA83C55DB504160A778E3ED1759B37E45E951BF6143479057347AE6C9671831643807EF7F0043243CD55657E2D90E73FF9A4765B2864D866E4ACCAD62CB89DB3167E6422EBDE832D2A259D515E5545524052C79B5244B5454ABA3B395952B57529EA824543EA6A08DA164F95C919744E12FBDE24A868E182E67CC631CACB5BD8D40FF955796E9FF4545B308B83E537FFE03C74F72D36D773365EFFDD873DFFD492882E4E4A4E5527933D93C77DF7BBFFAB29E854B97F2CBF4E91435FE8F3EF9A4CE0B9D022E4793BF5EB4B61886D89E4F4491BA6FEF7E449C2807EF7B006FBEFABA8CBD4DF97515C26302D7A62393D2E5FD92039B129961276FBFFDB622DD22CC4F17BDF8E28BA2E31B4A406784B8F3CF3F5F29CD9B18008945A2F4A86FC0009A0136C370CA1349FAF4E9A3397209344AED62000BE5585F7CFA19EFBEF736CF3FFF2CEFBEFB0EE63A29B1A07EFDFAB0B5A8FA05E79DCB4D375CCF1DB7DDC4A5179FCF85E79F5B02CEFD0FD8977DF6DE935B6FB949F5FD594C9CB829E6B1D55B6EBDA9F40FD74D1703F86BE67431B27778E1856778F891FB79F5B597785CE5C0071FB857CAFED3BCF0FC933CF6E8033CFAEFFB78EAC98779E2B1FBF8F723B773E1856773F81107890D9CC4FEFBEDCE6187EECB09C71FCE69671CCFB0E1FD058C8ACAE470DC9096D6463212C17C3752EA5B2E1B689E7304454BB4BB505A178B258868CCC126A7B2A41913570E5B5E5609A15B5A0A795BFB8738760C576CC622AAF33AB4B7E6B43D42282619295D030231DEAC4004BDA20A188EEDE9D3DFFFD97FBF495B2C3C23FBEB13267F324863A8982F9A6AD65952A2136516BDFA94D3B77FAD72C8563CCFA5B3B313B0884422FAEE8026351005B19DA24420874834D044776A6927B43AA9A87328AF2DB2EFC15B13AFC8093E3AA4628EA7B236A6E89015D501E3A4F9A08823648B27A22C5589E8BBEFBEE6861BAFE1BEFBEF60D1A279989F3A8D0ABDD66D5C4524EA881EEE8769FFCBAFBCC8824533E5F09626F034CA445FA6FEF41DBFFCF8338B172D65C58A559C73CEB96CB2C926A51B5CB2D98C8C7BBEE8D95829B257D1D8B88E37DF7A4D51A1377D657CE69CF5F5F518E48FF8513C2F42185A544A9C8BC793D8B64BABEAACE68692743A8D1FF188C462C4053C262A3577B4105801ADCA4F2BABEA1938742459D5E81F7CE8DFAC5EBB81575F7F9335AA9DBB5E54135FA4BDAB5BF47BA10CAA9D725D235F0CE4C8367E3C46C10AE5B82E3876C9492DCB914822E09491FDF8FD4FFC3AED773EFEE033562EFB4FCEDEA11C342570F4E26AB7CA356D1DED5C77C30D54555595FA3160C0C0D23898FE995CBEA76AB9DB6FBFBD4A5A0771D821074BF5DF5CAC65147BA884768AEAC4C71F7FBCD28ABB79E699E76423CD1846525353232DE2955254FD51B5F42FBFF88C6FBFFE866FBEFC8A37DE78838F1571EFBDEF6E4E3DF554CE3EE77476DB6507266E3A86F1E3C72AED992C67DD82DD76DB816DB7DD9A5D76DD914D278C65AFBDA73071B309FCF0E3770C18D05FEBC671D861873261C2A634D4D7D0A76F4F1AEAAAA92C8FD3D05085EF4222EEEB5DE323BB33DF8342869C686C460E124FB8DAEEE07A16AE40CD712CB2AAB5979525A9AC2A97ED7A9A475BDB7C9A9BDA940397695C8BEAC72F9C75C625DC71EBBFD9B0AE8B889B5434B594126431F73C8461583AC6B66D8AD2414C7A91172B303611F163727EB43EC0D7E75CD6A2B531C382796B4877041807F7DC080503040A4C81EC5D29B7F6F5B1F51FFFF0B2FF619B3685E5860AA86DB4B5B5E138CEFFB398065B32A28C54E32094E1E8A2867E98C81471CB44693CD2FFE797402C7CA2D1246A5B89AA1931CBA88AE67CB65FC472BAF1E229264CEACF332FDDC1FDFFBE86134E395851594DB043E5A7454C2EEA0B40BEFFFE5B7EF965AA8CE143C68F1BA19CE95A6EB8FE2219D8381A37AE2612B54924A3D88E43754D03E7FEEB42C9F8DD8A02EF73EEF947B1DF815BF0CACBF733A87F0F460E1F4979B29A9AAA3AD6AE5E233098232391630DAA66A79D2772F125A7C980F7A0A36323874B38CAE732A8CB12885244E4648B162E2597331310113D4A629CB8AAAA06CB7258BD7A354B153D870D1F4EA86E44E331396B0ED49FCA9A4A028A44B46EC192E54413D5D85E1C143DB7DD6167E58DD7282A6C82E3789AC4286DAD1D12C29A308F1EA644B7628932FC7802F379DDFAF5623D793AA5425B96856BB9242271ECC0E6ACD3CFE6866B4DF47A80F73FFC88830F39BCD486AC0C252BCA6E40C680CFD34F3FCBDE7BED4BBF810338F0A0833037D25C77DDF5DC7AEBAD983BCD6EBBED562EBEF0222EBBE4122EBEE0428E38F430F6D96B2F76DD7947B693934F98389171E3C695A8BBF955CFFE3A8F89CC3145EDA8E78BB124B18210C3A022110F6C8B643221C7ABC4D1675FE09C8847B034269D1D6D7872AC8EF60E7C097068A4CC525B55495625B20D1BD69722BBE3D82412318DD320860F1F4A5EF5ECF2B21845952103199AE785C4A30E9695C755C031EBCDBA44C2C3750251FB8C6CB14BCE99A54CCEEBDA116C3CD5ED5394696C6DCB270C3C5DB308C528DDAD21F96E8F271E7E8DC5739AF9E3E76598C776A5DD81C63AE2C688CA391DCB153B0B746C802D6389463CCA9271D2DD5D68035105B774770AF374979AC929275EC0A517DDCCA38FBC80A40D12B1049EE7094822029634C282920D68D0F8A797FD4F1B2DCB9EE0CB798C231B64B12C4B68E3625956E9B050031F89FA1854EBEA6E2197EF262ACA8906CF082E151542465F5145D4302FBAF97F1B68DBE6B236AE68A531A654AA4BCEE7134F5878F12C9B6E3194C049D399EE2093D5602BAA25255464A5D2EEB7FFBE72B21DD86FDFBD153517D0D2BC919FA7FD50CA29CBA410979747A99438D07F402F060CEC4593B6FB119B934F3B9C8F3F7F5E06FD28BB4C19C38F3F7DC4671FBFC3A78A0E9F7EFA29B184AD94C0E681876F283DB5F2DE87CF71D22987F0CE7B2FB2F32EDBD1436A3312893C370AD832826EBAE53C914804F36F45F97E448091C2539F5C3960211F3053A58FD6D636F2123ECCF85548C9357DDFB0761D06088D68367AD4A6B4B674C95C7D6EB9F56E01D2B6F41F3058ACA61B83F06D6D1D78B64B3C1EC7B51D0209679665E9FA5D389E47575AD78C4688C562B4B5B5950CC4737C2A2A6AD4BE2CEF4918DCE7800379F091C788892D441349394099B12992F1043939B5694BDFFEFD9832650ABEE6BBB6A11E4FE77CEDB5D778F289A799337B0E8EAE6963112A0F8F69CE3DD7A55B0669287254397741ED32F36B0F9EBC6D0000100049444154A278428ABA1997840C3828E64989797872D8FF9BF79BE92FB55576E15A687CB26A77B7A2799394E399259036BFFC19481432FB9A8061DA79DE79E749619E5ABA75F69B6FBEC21158BB6A87A977C7E351197D1E734C5AF664EE43B8F9A61BB8FEFA6BB9F79EBBF8FA9BCF05AECB49A73B4BFB384E289B8B603BA81F59AD4FEB7C96C6265602DE482482E90F9AEBCE8E34AE13E7F7DFE6283DC90A20EA080BC9FFFCD8C0436FF0D947D359B1A49B5C4AE35AA8A49833EF1538D4904BC7553AF571ED6A8159055DEDB682476FB2A908F7DDF914C5AC40B758C1F4DFE6E13A3142096B593106470393D7DC5801F88EABF596ECEEEFFFECBFDF54DAA2BE783A0932AA8CDE43CCC0599685314863000472E77C4E03E06059DD64721B6594ED4463215DDDCD4041FB4231C8630919C3304FA190C3F16CCCED9DD14815B168B53E071AD034D5B5099A5B57136812E332DEBCE890E73BE424DFB9AEC7C8114338E5D4E3557ED88BBDF6D887210387899AED851D4659BBBA51258575BCF5D60BA262DB89A28DE6C5179EA458E896B3AC14455F4724DECA68A9EBC79FB017FF3AFF782EBCE06CFE257AD7DEBE864C763DF73F78A572EB0739F3EC43193EB25EED4F919188D3D2D4AA5CA69B15CB56D3D92EC713A5C8E7B318076A6C6EA2A3AB93645919EB143190D15A96551AAB1A094605D53D33A934A9AE344539785545359EE3135199AC98839D77984241FDCB2BBAA37CAABDAD9BBA9A1E9A589F4020E0DA0E710145D4F31176CA08B232A490A88488B56BD79291B093D5E2606189E26733396AAA6B39F8B0C379F4A9A7D96DAFBD79E5ADB7E8CA644949E432ED8FDB1ED98E94DAE196D20F43FF227E94542AA33EDB98F3FEFAEBAFBCAD9CF9A1871E2AF5252BB168F58AE5DC7BD79D7CF5F967849AA3CA4A19A7A87F99FA2E63D1BC0572CCFC7FDAA43E5F74EEF91CA852D1210293C30E3A909B6EBE8155AA1327A539D8B23EA30E17C4745A9A1A55137E8CEACA4AC68C1AC56C09794D12AB0AB99CFA1432FD8FDF9833771643870D46C321A76FA1A870A5EE62FD1F43CFA8DFC6098C6877F9E597ABA4F405071C7000471E7924E65A46FCBB44ACC2D0F39636D9A61D128B7A447C8B48D4269797334BF7B1E5E4555509D964076158D475F21A1330775A158B9698A5453E13D2DD61F1E9077378F4DECF38FBA4BBD97FF7F3D86BC7B33860CAF91CBACF45A5E5C233EFE3C13BDEE5DE5B5EE7F6EB5FE08E1B5EE4907DCEE5D07DCFE7BBAF1652CCC9E1AD72D9678AAECE2C8EE6C5B2747ED916F224E1268E0283B987A3D488BFF99FFD37EBFF9FD58EE3943E170A05752AC4D68858960C460B8A50857C280A94A09877B131EF429542B9A88406C8AB21D55D949397E1B84539528A4049BCEFC7696BC92B779BCAF557DECBCBCF7E485BA3F68BD409BD5318E788B8118A720033592662FB7E54C6E49740A028948FC792549457E1C9195A1BDBB855CA73BB44892BAE3A0FDB69E7D2CB8FE7E17FDFC071271E886108E565D5784E92AEAEBC26262090D4EF68D2A23147869265F498A1ECBAFB36584E867CB103F3EFFE44946F3B8E236A54C1975F7C87A97B0E171D7F5875E3A6A68D54D754505616C3F75DECFFE3BCC6B011A687A23123478EC4449298E892A3D189781EC232AC22F89AB02E958D2AE21564BAB2EA4B0D112F4E773AA3FE2714913BB12D0BF3CA0BA1870D1E42502C521097338EDDAA3251A8EFD5359578B625074CD1A688AC83300AF7079F7C44597535871C712481FA60A98DABD7AD259F2DE05936AEE86009184063D2A57E94971CD0531B9BA5009B3A7845792546C4F23C47F3D5AA6E859CAD0AC10FDF7D2FE1E849FE9A3153E09BC1F13D4CB4ADABA9D55C276427452D01F7DC7D273D6A6BD86BCAEEECADE519814A5CD1FBD8638F96603643F3502C1DB76ECD5A550FEE52FFA3A5EBAD5BB74E65B6D91C73CC319847428D0D18FDE290430EE1E0830EE5A0030F29DD2D67C0C718B859BABAD36A4B9ACB2EBB829F7E9AC695575ECDBEFBEE2F40C96158C2A8516330CC699294EAB7044EC6D1CD4FFF98686E9C3527303154BD5BC2A1092266FEFC888B99FF9484B9623190E2DD89E7FA1A311BCF8B09547DB2694751374A419135C89543B152765B46BA3346679BC782B91BF9EAF33FB4CC90463093DFA62DA179834598AFD41C68DFBC47B1608BCE570B9CDA8888E19939C8C90E7CB1239911E61528609AF7BF5BECBFDB60D65BD67F0CC9BC99C1FCBFEB02C1847168B0D56807972AD6ADCCF3EB0FEBB8EDDAB7397CBF6B3974EFAB78F6D16F30C0D729E4374E63D9B9D2C06452366FBC349547EEFB50C7AC94237FC9F1475CC80377BF40211D13DD7091F5C9C1EC525432527CA884C20C7044086AAE9DCB15742E5FDBA33C2D257AC6CCDFB8EF819B78EAA9DB39E1A4296CBFD36036195D41AF5E51B6DA7273AEBAF27E5E7C6E2A0BE668429A2B04089A08CB91C1E5C5163272BD8226BA524EA4F558B4B576F3E3F7BFF1D0834FB1C5E6DBF3D9E7DFAA34711077DF730F8F3EFEB0A8EADD6CB6C5386AEA6AB05C8B826ADCA95C17B17804D7B3F17CA72420C51535F38A84AEE3D029C7F5DD8898C33A0AB9A2285A02CFF6B4BE0BDFF54B8E94507AD095EEC2D639F30AD73A33511954C477159D73C4446BA3FA1CF11C9AD66D502DD9D3B19E04BB15B474B473C9B55771C831C7B0E9D65B12AD2C639A22D9F73FFD88655925273311DED07364189696B0502C198F19532352AA5E59DAB7BBBB5B35DA8DB8AE5B3AAEA3A3037373486757BBE8FFE69C74FC71BCF9E69B1843C78445D05886188A5B281404E0DDFCF1FB74A92330F7CF3FF9E6B3CF38F5C4131421F7239BCD6254F12EA526C8863EFAE813CE3BEF029DCBE3D9A79F53647E9AD19B8CE1C4E34FE2EAABAED55C74609E0BDF69C75D308F6E2E59B24C635BA3B6F9A405F6A1ED9015D3B9E5D63B38FE84934B4B55650DA3556A5CBA64398D8DCDFC3EFD4F7AF7EDC7943DF7E28EBBEFC1F67C1E79EC716CD7912D144A63909728E52B60388EC6D48B6000C2B21C1C7D0FD5C70E09857955123CCD6156D15F068AAB5CDC969896C976EA33848AE061A05E599EE6D8D22E5181A74D50F008956B5B611CC78A139AB27018C1C2C3F36202FC3CD555B5A5B6682889C5A302A194F988F13D333FA52F7FF33FFB6FD6FF3FAB8DD39A2FBED0C1B22CF31183566621F484A2B54CFF7509975E783B575FFEA094E0E5B46E8C0A71EA79F5C52FB8E5C687149D51831D1C19A7996423CB1B4731B43A978E4A4488C981CBF8E2A35FB8E8DC1BA19024E226D4F1B0B4A0C92E8A531645675DCFD3C91C7CE5770A2E981BE4B7D961479A5A5AB9F1E65B54B39C81E5C48925CA51E061B729DBF2C08377F2DC73CFB168C15A2E38F7264E3AF1322EB9E4661A9BBB1026E168A20CB3F0A440767514F9F2B3695C70DED55C7CE135346EE81055FF4014FD65AEBDF61A0DBA87AFFC71ABADB6E2BE071FE0EEFBEF2612F731B97E878CBDA0B421A11CD1A0EAB265CBF0356EC6406AA4E49627CB4A63572C04500C35D1C592806552889C01AA30A45B91A1A0903D67C15C52F96E566F5843608774A53A882722E424E66CDCB89EB6B696D2789A6BDE7AFB1DBCFBE107FCA5635E7DF72DE275157CFDF34F340CE883A73CB5A1772FCC8F2A34ABCEED08508C23B9BE27E3C961595669494A7C32CE1B9550565E568939AF89862945231B87584C735428B04A755E93E3BB72F00AF527A73931E7C48082A296E9B74EA973864A0FAA049C730540050EDEFF00B6DC7C0B0995BFB0ED7693159DBE2A01833452DADBBAF9E9C76925E038E2F0A3B8E28A2B4435DB05ACD5B44AFD7FFEF917E56831FAF71FC8D0A143350FD7D2D6D686EDB932FE1AB202C559B3E63076FC04C68E9940425AC0AC597379F2C9A7B8FEFA1B3851CE7DFBAD77940443C78B10AAFE76D3CDB7F2D7CCD94AC5DA70DDA8E62F27200DB02D1F0B3436056CDBA758D03C09ECCC3CC6E3311CC722934D29BF8EE2F9A1A6B14DECAE8DAA5A4F73B401735309769E6EE5E926F5B12C0F4FB6EC7B095DD7259B0928E47585D0D7B92D5D334F510CD3722C9265117D96A5EB7B5E6CCB8CA5E3806559A5857F78D9FFB00DE3AC054D9ED9C7340A7D30EBFEEF12145D3EFFF8372E3AEF0E5A9B2CE5A9E5CA272D12B16A8C4318F459B2601D1BD7764190A0BBB3A0098960E8EB39E71F2327DB5ADFE3C4A3B542AC38AE55C39A65DD2C99BF118AB6CCC721E6972922C511B489C9171093A74B7923AE434A6D4BCBF8276E3D99CDB7D981AABA21FCFAF306AEBBEA055E7DE137D6AC2A90D3A07464D6E2C7BBB8EA9AF3F8E2CBAFB9FCF21B8945EB39F0806398BCCD146EBBFD41DE7EF373AEBDEA5E76DFF528BEFD7A0EDB6FBB3FD3A7CFE7DEFB1E51AE3C02571156A04C5493D9AAC8FADCF3AF48D5BE8A4B45E56A6A6B4BCE1D511DBBA5BD0D5326CB28EA1464A5AE2FC3B02CD66FD880518ACD52506E196A5D5A79ADA68D156B57B2B6713D392BC717DF7FC1F3AFBFC0BACE4616AD5E4A4543159DB94EFA0DEB4FBA90A24801576A6C241EA159D77AEAF967D9758F29D8FA5EDDAB07BBECBB177E55195BEDB23DCB36AC42B648536B13FB68BD796432A568EFCA894D1B5D01923116E3AC966561C438DF754BF36E28B57156B3AC54ADDCB22C4219B50129DFF7696E6C2A458F5C2E872D23348664A8BEE7D8A5E38B32C4CAF20A36AC59C7809EBDE96A6D63876DB625A5483F71E2C412C0CDFCF32F164BD9EF12587CF8F1C76C3A613336DF724B7AF5EECB1E52C5172C5CCC98316379F7DD774B39BB699FF98D34D3DEEFBEFB4EE2D374A5052922528B6FBBED0E76DF7D0F5DDB62CEAC795C71D995B4B57472F9A557E138BED8C35BECB9E7DE3CF2C8A34454EF35CBFEFB1FCC9B6FBC435EFD8A46928452A925F740080AF414E5F09E17251E4B62025A24E25128667115858BA4295A1D6C3979083BEF3E9A099BF763AB6D47D06F40359E5F201677E4F0694C84CEE9640581B76347F095564622097C457EDBB6B5AF055696B2F288C0248D2D45DD8CAF015BC7F1D02E3A47C87FF5B2FF8B1D36E63451F2154CD43093631CDB74CA2C0263DE7BF7730A395F4B04C78E138B94D3D9D94D5959A2D4916834AE06E68434E81C65C81EC88A82DA6E17471CB537FD07F49050D485EF2551D091BF56F0D3B77F924915753E0D9C28932FA127ABFA9F3C9DEB6EBE912DB6DA9A1DA7ECC54342DCE54D4DE4A33EA75F780E33E7CF63F0269B3269EBBD78F1A52F38F0C05339EFDCAB4B75C04824427B671B4945913DF7DA9F1B6FBA834F3FFB96E79E7B85258B57F3DA2B1F327AD424BEFEF2371EFBF74B9C7CE2BF4824EA08A40364A5AE1A033622CD5BEFBCCBB1C79CC0ED773CC051471ECB2DB7DCCA92C58B4B91C218BD89F0269AD98A166B257CA532697C45D2E68E36E2E5491CD1E46C9083884377A19BF64C071DA265A930C379575DC4D36F3CCFF445B348F42CE7EEC7EF67E692BFE822450F29F0153DAB68CB7412B808CCD2442A93FC34E34FEE7EF2311A06F523D0B9ED9847656D150145060E1EC05CD5D753F92E868C18CAD73F7D4FAF817DE948758A92A6294AAFE8D6E7F2645C20DB459BA25C4B4B53A96CF6FDF7DFD3BF7F7FCD594265B9452C5CB8B8143D32990C268736CE64229349778C2D18A3449D37F6110AA884CC78B685AF252701AD98CD51A1324F2E9D61FC98F1D83204C35466C8992D1C397846064B094C5CD7C3755DDADB22936F3600001000494441543B30CF25B7886D2D5CB850B663617E3BDC94B6F6D8630F7AABC66DEAD67951B3C183865291ACC0735C9E78EC491A6A1B38EBF433D864F8089291183D1B7A30698B49FCF6F32F3435B510F1FCD2B9DF1183696969C113D3735D5B6D084BB69A15105B5628DBED2259160339DB987143B05D8D7B3C83E37773DB9D9771CDF56773D9552773C5D56772C555E7F0C453F7F2F8930F52559DA42076E6BABECE57A4203B46AF406364C6D0A8EAF9208BE5E670A3051CB7405CB56D93AB17157C62B1B8E62740E6474E01CBB22C1DFDF77FF6DF6F42F312AE4AABF4636B2F8386A61166A2CCBB39CE44E6583441CC13C2D8118C7D5A96A54605AA71365351E5124F860C1CD48B94944D8470A61351094C5E2447759DCB4187EF46B2D2C1E4838E284E2E63A924F41D1BD7B7185BD0C45662C0242EBA9A53FE317CCC180AAECB9A96669E78F9454E39EF3C4EBEE01C7E9AF3333B1DB83D773C7C0BAFBEFF1A471C7D12575F7D2FE346EFCE2B2F7EC739675DC78BCFBF5B7A0266EAD4A9AC6FDC888996BD7AF5154A3FC99B6FBDAFFCF7415DAF81B6F6149E9FA4B1B99D2FBEFA8EBBEEB98F4BAFB89CF35543FD4BA598238F3A81975F799344590D179D7F29141D0D96455D753DAE0C22C4C6F1DC529FF06C9A3B5AF1133E39E5521D72AAA21F90B53334AA649726CB9FF36660253DEA344E6D4117AB3BD7F3FBA21974B9597A8CE8CF273F7EC96B9FBC4DA43A4175BF3A3A8314292BCB6FF367B23AD7C1E0491358D5DEC236BBEC88B98163D080FE024158B66C0905897A13266F49975DA0AA7F03CBD6AD265291C4F2DD9263F88AAEC6A162B19854F9561979137EC465D75D7765EF3DF7E4E9A79F2EDDCAF8F9E79F636E84B12C470ED649341AC5809B7160E3CC3688916928C4962CCBC29C371A11B82B9854CA28332A55150588662E5DCD9FE338A5286BF264037A9DAA11873A774AB967265720994C96DA1288D5140AF9920866ECAD60D45CD941221EA5A6A65A1A4D96A43EF7E9D140226A3167E60C8949EBF1D41E37B4A829AFC428FEEA2D03FAF4D53E31058AEF09D4CEBEBD7A9212906D6C5C4557BA0D9C027ECCA610060A429D381243E3E5369144112BD2CDF82D0671C0613BD0A39FC785571CCB905155D8D12E31A56642AF9B84ECD893CF471311AA24F245A5779873399EC6C1F78CF9EBDC39BDE7408EEB478B845617DDE946F6DC7BC7D2FA42982B01A619573386EA46E9BB86D47CFCDBC5FEDB2DA50DA1A26B6729BC1BC5CFB2AC925399C86C591696653162D89012E220E335CA5E3AD345449DF1A26939AACD4DB75C56FA5E5151068217CF8DEACC3A8FA4FE021D4CDE610C99A0094F036826389F0B959FA578F0FEC7E9969A6BD64562115A3BDA7135202B55BA300EDDD8DE4EBBA2438BE86663BE9DE5CDAB64CCABD9729789CC5BFA17CFBCFC14F1B24A76DDED408E3CE20C0E3DE41495A9F663B5A8DEB5D75FCFB9FF3AAFA46A5E7FE3F5BCF1D6EBCCF86B06869E5D78E1859C72DA191C7EE4319C7CD269DC7FDF232C55C969D75DF7619FBD0F90F0B535B5AAB3B67776AA6C75AEEA9E73148D872BF729C8F05A701C0F63E4AE26CE89F8985FAFF87DE674E28A9ED3FEF8990FBEF890F5ED8D6CEC6CC62BF33191B845CED89469E5BBE93FD06DE7D8906922135534881468CCB593D7788EDC622CDBEFBD33071E7D38C3278C26EF86ACED6AA6EF8451D88AD491DA0AD62877EE6C6B65F49021F46D68A0A97103DBECB82D9B6DBB053D87F567AB5DB7A7CBCE73D783F797C6D338956559623F69C2C0B4BF11E3209565E51C7CE08198E8676EF430259BF3CF3FBF34DFA66F06CC8DE39B77470E49312839B12616DB01DFB5C5CCA254575668A98230C4FCE000D205AC50DB7D1F735F41676757C9765CD7C7CCB3715E032ABEEF2A376ED5E9426A6B6B31EB8CDEE049E0F33C0FD30693CF5B04B44B2B6854BF478E1846B7EABD33FE982E25B91B5FFB75777590E9EE1240B5941CB7562AFEB8D163F8FDB75FB074F678222A1ADF83369D231438048A96E6DDD8B7898A66C966BBA9A94D1292C104A6934E3D94C79EBC9BC9DB8D927D15F034479E1FE2A86465F6372CC280DEFC790B31743A9B2960DBAEAE66ABAF79FC88ADC81BC116A8670B9D44E321BBEFB10D071FBE5F093C02CD83E53AA4B3192211ED270F35F314A8053AC9DFFE69B7BFDD66C63F6C6B6B43734D5555951AEB941CB9746275DAB24349E6CD148A190D7616CFB711CBC551B499B2D724EEBCE7727AF58B535D1BC544E262C1260C7C8A798FA8F20447FD2B58AD0CDBA4816C41832EA7B4947F182359B470851C43D7B60375DC27912C9753E4C829EC57F7A8A597689FAFC8D29C6DA2A5D8C6C235CBC828FA0C1D3B98BE231BB0E269EE7BE4566EBEE336DE7AFB637AF51CC8C041C339F6D8E314811FE1C107FFADE5414E38F148860CEFC1B011BDD9EFA0DD38FEE4A3D87FFF7D55839ECCB5D7E9F89BEF65A71DF6219BB16536117EF8692AFFFEF7C3DC71D78D18A572E71D76A22C564EC48DC9786242F834F942113479DDE914CFBCF82C9F7EFD39AE22F29F73FFE2D5775F2FE5C1675FF22FAEBFF326CAEA2BD4EE1CEDD90E7CD52EDBF2DD149403570F68A0234CF1F3ECDF99B9742EAB5BD7D1ADBE7FF7DB4F2C5EBB4211A49D3E9B0C25A6D4245516A5C7D0812C5BBE9CE50B16D1A7BA86B6B5EB98387A14C3478D60E1BAE53416BAE83D7A08C79D752A950DD55C73E555DC79DBED981FB6330F79989F4232116FB9CE317BF66CCC7C197A699CC8946F2CCBA25DE0699C77E79D77C69103271209B1B6A064408168BAEB5824147D2DCBC2EC57515141B94449E3C43215CA12495C4563B3CD449B32D59E8DD11A03B35D8758222E034E9157CE66E8A42FCDC13895EFBB98A518E4657F99D262BEA72428AD53496D839601FDFA90539DFBF5575FA65ED1D0D078E3C8BE40252A40CD6533E8238306F667C1BC3984BA866B3B8C193D4E11314F249624B45C9DBB48265DA050B4D48E404D7388C7E3580E389E851FB1C0CA6244AD40E99049317C2F4E183AA4D33909A3EFF1F863CFC809E304626A8EED611CD9F4A320AA1D52202370CEE53BD55F1BF31342E75F70A6CE99A7B22A49BBAA02C8D25C8D93A331B66DC829AD2C8A6EF30F2FEDF6F75B2D8B4257471756115D340E9A8D7CDE0C669EA2048230B04AF70047148243D1187351DBCD327AD3019C7FD109A8748BED649503B7E20A4D43CBD6C058EA742803401D45EBA1AE5EA84D88E378848143AAAB4826E5B27CE946A1AF4B26DF414186520C8352BE60F2CDAC902B595D89531E67C9AAE52C563EEA0A71BFFFF337466C36962E0DF2C889A339E5F453F869DA54EEBDE77E6EBAE166BEFAE20BFEFCED777E993A4D79DF7C366C5C21A1C1A777BF1ECA6BCA145D07134FC4183C7830A6BEF9D5175F6AE2E7627E64E0D9A79EC4184DAF1EF50C1F3E4C065345E3BA55E433DD8A643E66E06BABEAE8D7AF1FB1AAB81C33C6BA8E2652A26CCD72CAD5DD8D14A33623268EA125D54656D1B1B2A19281C306317CCC28AAEBEB28AFA962F0B06124CB2A28AFAAA6BEA127DB6CB7A314EC90D7DEFD80858B963274D8700E3AEE18466E3A0EA23EF57D7BD06FC8202AEB6AD867AF3DF9E0E30F58D3BC8E515B8C27EF04186610F73D45ACCE12204FDE766B39652BE676D7F2F272B6DE7A6BC68E1DCB21071D8CE7B84CFBF1076E9616611CFCD5575FE195D75E156037C9C9B2A4E4103366CFD2E70C2D6D6D02F03CE655D4FCE9600C08878AD05945C2881B212267EC4877A3C1917986F83A7F3C9A20A26893C96595CA546040C00087010AA34798714C24124465573D7BF6C29730148F27B1E568B6E563DB6E49E45ABD7A2D8F3EFA28BF2AC2F69632DFDCDC44A15028B1C8E696462A051479A957665D5C736A80A99F1CDE5C2B25D12F0C43B694B8662267287BF6E47488357675A5C82992BAFA6E188019A32000CB7274DD0E1CB121DFB7413D8A4692987B25D25D0E9F7C385569DC27D27912D85614CBB2B00500C8798D6FF8119730CC935724AEEB1163879DC773F6B9C76239296C372F70EEA428D6126099D1242600311F8A52E50BF23BFEE1655AF3B79B8B41F04B7B730A9D976432A96607EAA7CD86F5CD9A8838AD2D5D6CDCD04621E7A8E11E8E10394F3BA79F73046EAC5B724B278EE7520C6C1CD703AD09C98022368185634528EA58738FA96A2CD87262CF8AE3599514B35572B679B89E8D1F29922B76E3453D45648732E5A659216ABCB21C3F510E5E8CBC944B5D8D665D6B597B373B1F70205FFFF2334FBDF42C3DFAD4B1D75E3BB3DB4EDB91572ED6A7470F5AA412BFF8DCD35C77FDD51C77E2711C74C0011C73E471ECBAD3EE5C77F5B5DC7FCFDD5C7DE525CC9DFB0B3BEC308101FDAAB8FEDA8BB8F0BC33F16D8BDF7EF885FBEFBC875BAEBB8CA30FDD936123FA0908920C1E389055EBD7B2B2731D15C3EA690A3B698F14A81AD78FE8907ABAC438D6AAB8DE2AC12FA69C375196A0560EEC467CE57C0D0CEC3D989E55BDE85DDF97413D87107404DC7CD9CDAC5CDDC6B6DBEFC5A0BE2319DC770403878C209E4C502387AF9263B48B52D736D412AB4CE054C419B5EBD62C2FB6D1291059BD7C396B67CE235CDBC49C5F7EE3A3F7DEA33BD54EABF2EAAFBFFE5A20F525DBEDB03D871F7128B75D7F03B7DF7C330FDF7F3FA79C72B2AEB90D0529D0575C752537DF7A0B23C78F65B7FDF6E6AD0FDFE74FE5A369691FC641BC4484D51BD7E268BECA2528BA02F6B8F2EEA8687A9B04BF98A273808D6BB9E4C554422BA0B6A1862EE5A8BEEF1253FF533A57475BBBEC291440847477670970516A4D9BEAFADD5D3939BDCBAA551B38FBEC0B98F6F36FB4B476C8595C0E3DFC0866CE9A852FDA6EDA53947D3802AFACF2EB5C2EA3A051242EC7F0749D8C04DC7C41EEE2D8D489BA3B58B2459740CE6C5B218B172E504B1D1C3C1262189EE312062E85BC4542FD31A5424BC7866A9B63C72197E485273FE1E5A7BF264CD7E2146B30D1D8D0F4204C135A196CCD7B312C9297C095ACF098386910679F7798D6B712582D14C2AED2D8657305B5C6D37A5D536318B121D596C3B73CFEE9A5DDFE7EB3C0A97DC3FA5610E8F6E8518F6998EF4535F85951CDBC22D67A5C27424E17771C07411163C78D54DE514D7BC746E2098F8C50D70C6EB750391277B124BA381A84A290A758B08978152C5FB65643E263729482A47ACF8DC99111602892BB96503B46998C36D599A1BABC8109E3B7C4B56DE2AE4B5CB5ECC99B6D47BF9A5E44543E68A8ACA75940636E1AA890F1989AABAB31F8F8E30F99F9D79F9AF85612E509EA7B3570980CF759D5284F3DF5749E7CE219CE3EEB3C8E3EEA38AEBDE6462EB8E0224201CFDE7B4DD1B57D56AE58C477DF7ECE0BCF3F4393EAB1DB4EDE4E6D8F326CF0300E3AE8206EBEE126DE7CEDCDD233D29B4ED88A4D274C022B2A2C7675BD1A9546F6E280030E6180E8FD98D19B0930F662FCC84DE95DDD93C6E56BE95CD3C6E09A7E0CAF1B4C2213C1E980CA48357FFC399F3EC3C7E154D5B360DD46AAFAF4A728C3FA79EA2F8C1B3A823EC92ADA97AFA14BE5A01A959D7EFD759A5288FEA5889B9342EC4AD4695ABD9A7C6B278D2BD788412D20746C45D634FDFAF729A51753A64CC1E4C0B7DF7E3BBFFDFA33116D775D9B5EBD7A48D91D252D61DF92E8F58418C949A79DC2D295CB45D947B2E9C409BCF8E28B0282CF59BD7E1DC9CA0A56AC5A496B6BAB8C3E4F6363236B9A6C440338000010004944415436624522AC971ABE4102A351887D4D4846B5D85973664B9CEB516A537FA54AE66932531E7AEDB5D758B17C15B6E5D2DED605324413A93B3A52BCFAEAEB9867C4431979E3C6664C80D976BB1D58237A6DFED58B814306D3AB4F6F1CCFC538AE01090378DA5D7DCEC8962AF0A31122620A41515384833C89AC54EA9C1CDC7C5EBF76838024AFC8992391F43111D8E4E5AEEB2BE548C94E0BD8AE433653A4B539C7B34FBFC5C71F7E4F475B11E3D8BE17C7BC2CA58586CEDACA9F33626D8184AC68CC62B7299339F39C23313A5218A688C5FF738D8C229A792EBC5044D74997C69F00BA3B53500C169973FEDDF2CF8E1CD89975EBD6212FA3AEBE9640F43627A76DD3E01685D2A6CC922F64890AF9CC058C00611EF636F42A914890D3E0D856115FB94534E2A9411DCA23B2789E4FA8C8E9D8517EFD759614C9666C0D7C6017356759B5BD5B285B24DDDD2A64CBD3B3A107DD6DDD54466B6859DD41855BC91EDB6F4FB50CEEC8AD77E562D583CF9E723003C338BD0A3ED5596859B09C4D078FA0A04138F688A3B8F2EAAB64501E5F4CFD9E13CE398B5B1FBA9F6F7EF99595ABD612143C010ED435F4225156851F4DB05AB46DDCD889DC77FF839C76C69998A8B9FF8107C8C12F60BD8CB645B5D9CB2EBF9A238E3F8B6F7F98CDBF1F7C81D34E3E8FC79E7A8594F2693A23D4DA3DA975FB104F9731FDBD9F59F8E52C6886B0DDA67D51075EB3C7B0AA41EC3F690AFB4DD885DAAE0869D5D04724FBB2F2E705BCF3C23BD40D180C3DEB295456D09D88B1D629F2F59F7F3069DC662CFEF14F06B809AA32011B162DA277553509DF2314352CCF84CC78EF0B9AFF5AC2A13BEFCDEA356BE914AC6CBADD560C18398C65AA0D9B7F93AAA6A60E63D093B6DC5A2076AC6AE7D339E38C3324E2CDA25028D0D1D1F91FB51A87912346B1F34EBB72CED9E772E9259773E10517739044B155AB56297A9F52BAC163FAF4E9A5FDC5E698377F7EC961DA0DCD8E257034EF9EEF53548A94889795CE5F555989E7B85C72C965F497330F1F3EBC7463887990C5B66D6CB11F6357E631DA4B2FBD9839736661EADA3FFEF8A3B6D9242BCA29AF4862F278D3DEE5CB97D1478E6C8E1512289AE7146872846148540CA14BA5B08A8A2A32CA672DD75360F134DF515CD72D2D9ED62D5BBA1264859E5FA4B23A4221E8249FEB8430ABFD03FC88435E298689D24F3CFA4AE91F5548893D949547755427B942AB04B7365C0B2291889C324354C7442245266F3386934F398CF2729B30C8A80FAECE1D6059DA5957CD660AC422714C7B3DDF01AD6E6D6D965F84BFF10F2FFB1FB6C9719DDC860D8DA55D62319758CCD700E4696A54235D5F03E313047945AE02EA25C679E31237DA5BBB30B9B9A5C98FC7E31814B66DD4A918113F2E0747BB7B748832BCFAD2BB1AEF58695291A145A20EB9620A47D2BC51F6CCE0D4D756CB40E314BA8B38598FF34EF917979C752ECFDEFF00171C7332DB0E1ECB61DBEDC13377DCCF2337DDC17DD7DECC2B8F3DCD1DD7DDC429C79DA012D1455C7BF5756C686CE6869B6EE19A1B6EE0F0A38FC296519D72DA39A5FBA81F79F8099E78FC59DE7CF31DAEBCE25A16CC5FCCB8719B72F3CDB7F0E9279F3366CC38D59C5FE0D8638FE5ACB3CEE2E4934F66F32DB7C09341BEF4C65B744AC58E88B6EDBAEBCE4C18BFA900244339312AED24671E7E12E71E7E3C87EEB81BC5C6566A9C04D524A9B6CB183370387DAB7B30A0AA07BD12B5B42E5D4BCBD275AC5FB88ACA988C5C93EA44A298886096505A431FD58C3FFCE03DF6DB7D576ABC286D72CA7ED5B54C1C335646BE5C79752D7366CE6440EFBE4C1C3B9EC54B963278CC268CDF666BFA0C19C25A45475FF963AF7EFD15750A6C667E40BFA646FD7B0E139DAFBCF24ACCEF74DD73CF3D9865CD9A352523370E65E658B387AFB1ABABAB63C080019C75E699BCF9FAEBA5E8BCF9E69B4BDCACE1F6BBEE64869CEE973F7EA7A1774F9AA40C3FF9EC337CFBFD773CF4C823981B675A9ADBA8AF6B2839A17974F28F3FFE285D67FCF8F11C7EF8E19C70C20998F25422199393F72D45DF2FA47198FBA33D8DC3D871A3313F1AB84191DF1CB3C30E3B6084B2B5D24B7AF5EE5D6204994C86F6CE0E2CD7C1445D638F299554CD581AC737F9701858EAD27F9C29974573BFB4648F26920E1DD64F11D3062B102014706C8FA298A4C98B9F7EE265BEF9FC378C9E138B562848A5755C4E63E362590E966591576E5B903DDB5E8A3DF69ACCF9179EA460A1D3D905F94E806B27743E1747E795F7D22496611EFE88288D4CAADF7221362A0DB42CEB2FFEE1A516FEC3D6C0E9DCB8A119457C5C0FCACA13384E04F36FE2F89AC87A93DB69BDA10CA1F8772001EAD769BF9288578028AFA525505E6110C638B6E744B1421F8ABEE86F17B7DF7A3F73672F23EA959355426FE80F0E182AA39D28AB8AD325B168E28471622801492F49A6394BB1BD48AD1CA8D2F329B33CAAFD24095C5CA98D0DC94A46F61B4CEFCA3AA2A2647BECBC3BE5D12493B698CC4EDBEEC403F7DE8FF99590AEF62E361D3F5122D8439C78E2A98A4A16CB96AEA257CF7E6CBBEDF654CA31AA6A6AF9E4B3AF38FDACB359BC74B9A8E444468D1ECDFE8ACCC3460CA5A3BB83FE43FA51555F4EA4CCE25FE79D2403DC9BEDB61ECFA861030895871EB8F30E2CF9E317361BDA9FED361D4943D2A173ED72C60CE8439C801143064AA0DA99EDB6DD8A83F6DF87334F3899F97FCD2ADD74317A934DE85955CD600968D539A895C1F99934F94C277D06F7E48E87EE64D6EC3F38F1B8633964EF7D59B2603EE67EEB973F788701E347B1D361FBB346B9789B175031B81F8D4A6F162C5BCAFA26CDA90CFBB9375FE7C7693F2BEA7670C82187607E3EE8A5175FC1DC9F6CDB2E1B04E2471D758C9CF93E1E7FFC4945DC05DAB70B57206EA8AE11893CCF93E1FA545654D3B7575FC64F98C069679CCE1DF7DCCB97DF7EC7732FBFC278094AA1EF9255DE3A64F808564B51CF89C6CA38292B2BE3AAABAEE13DE5EDE79D779E1CB396B7DF7E9B175E7C8E2FBFFA9CE79F7D9AA2D2AD96961651F666ED9F601329F1471C7918E6796FE3BC8B162F1418D4E3E91AE8F5D1471F517A1E7CD932962A4227C40E0D83F465B3DA5C7220D36E73FD6E8D67210C341345E479D20E90E374CAA72CA0507ADE392335DCF7E252BA7D12D15A9A376478E4FE97A4354CD55CC488FA358AC036F9AC4DC42FC7B19338564236E5118FFA5455FAECB6DB04CEBBE008DC68174610CEE7433C47769F76B56F5220A1361445D89A3AB043AD23A4A1BE1AF35AA3DABFE385AF9BCF7FB7D87FB7C1AC17FBDD98CAE630EC5A418188E88163FBAC5DB58EA28CAAA1670F0D6C125B6731F96D269DE7F75FE7F0E7AF0BB0820A627E833AE86185653854D0DD6191E9F699FEEB222EBDF82666FDB114278C634404D78A6106ABBB3BAD414554A220A7194A454D394307F7A72C19A5A041CF76E7695EDB0A69A159C122CC0574B575963A6FF26EA33E3ABA5A3E5B2819575D759DE8DF61CA5FDFC08819179E7F11E79F732EA3866F4242D1EEAEDBEF2AE5C7E6D8769557162C58C8ECD97324B4742BCA76B3C30E3B70D79D77630CE1B9E75E90C8723609D51F0DF5D979975DD871E71D39E7DC73F871EA0F3CF9E4E314E52C3F7CF515DDA243F7DC761B1337198525A3ED9218B576D57216CF99CB783968BD4496A93FFDC00F3F7D47CE18921388C2E519397A243366CCC0D535DA525DFC20C5DDDCF33C47EB16FD359B0ACF2729832D57A96AF7BD77A367430D99F6367EF8EC73BEF9E4530E3BFC1076D869474CDD7FC69F7FE2380EA3468D21164DA80F21BD6B7BB2F0AF79D82AAF1C7BD4B1D4D7D7F3CE3BEFF0DB6FBF959CC8D4D17BF5EA558AAEA79E7A2A3D7BF6E4A69B6EC2E800C6E96EBFFD0E1E79E4114CFA64C6242C06A5489755E433F9AA59EF47A378111F041603860EE6C8638EE69AEBAFE31ED5AFCFBDF082D20F17DC78E38D5454546028B5A1F277DF7D77E99C078AAA9F78E289A4CC6D9B1F7E28E76DC553F435CBEA352BD96CF30902980DA5ED8601AD5DB78689132762E8FA618AE28F3CF628E3361DCFAFD37FE787A93F690E3BA9ACA966957402736FBC7932CCB4BBA9B54580E4CA61C392FDCA48F56ED3D1968520225B8C96C62E168F10957A9EEA0A71ED6A1AD7E5B9E9BA4798F6C3120AD9720AB9082642DBB6271B95E329507577E5B1AD282665E9EA6AE388230FE0C24B4E215B68C4717364B2DDA56BB4B51459AB54312CC6892818B96E8475AB1AD52607DB81899B8D8210D6AEDF482AEB76F10F2FFB1FB6512C7A1B099D70E3C68DC41350519EC0384A7B5B9A8D1B9B4A033F72E4C8D2205A78241335A425C33F70EF8BBCFFC65466FEBA96F68D3E6D1B1C7E55C7BFFCE84F2E3BFF4E2E3DEF0E36AE0D49777BD8A29F41CEC2E4CB7628679581192771051AE3553EEA529E1C2F8BD043F5D67C2145B91AF2E9079FF2C0DD0F73E9455773F9B5D7F1E6C71FF1E29B6FF0F3F419A494BB071A055FFBB548E0B1DC28F3162CA677AFFE7CF3CD77DC73FBDDCC9F3987B8F619396828AFBFFA1A4F3CF10403060C284596DE2A638C1C394279561F162C98C7BBEFBCCFB3CF3E8FE378A24E59562AD79CFEE72CFE98F117E6151118B4347772EEBF2E52443D8CD9D3E772E01EFB71C4FE8789DECE6663730BFD749DB98AE8AB36B472F60597317493719455D773CE4597D030A80F9FFFF415DFFD3E956F7EFD898FBEFA8C6E72D40FE84DF5C03E8CD96E2BE27D7AD06FC430369FB42556BEC8A2BFE6B066D56A7E91934F9BFA233F7DFD25037A3650ECECE2CFA93FD3B862151BE62FC36AEC22B7AA99E91F7FCDAF9F7DC7829FFF64EA075FB0E5E0D1E436B4F390C6E2D30F3E52DE3907E3BC068C172E5CC82BAFBCC2A04183A9AB5394137044A331CAA4D6565555B3E30E3BF39940E3D453CE1000BCCBF2E52BB16D5B94B2A0A8922B45BB8E8E0E2CCFC589782067B66311CA55DB2ED3F10D3D7A3161E2E61C76D811BCF0C20B1807DE7FFF0359BB763DC7290DDA46F4DFD4E93B057C2D12C78CE26CA8F57031A06BAFBD56203B9BF1E3C7E9BACB5489D88B65CB96A9543850607303BDFBF494A2BD82152B96E18B9A2E5DBE8419B3FEA2B1A9498CE2F152A9EA9AABAFC3713CE5A89525DA9B16F0868ABC8155501F0256AF6C269F7364FB21E65557D540D42D837C9CD54B3BB8F4FCDB59F0570BA9F64AB1C4BA9203A2D063687A569A502E5BC49255BBAE5F1A972DB6DC94830FDD8BAE5423AE5724E2D904B990B52B5A38E3D44B39F3B44BB9E3B60731AABCE726E8684F8302543219A3DF00C81760A352C27828E3E7EF5FF6DF6FD216DBD9582886B92E8927AAE5D3D0A3462BC108556BD76CC4E41F13B6184B544A5C4896EE6E218D1069DDEA769E7CEC0D2EBFF84E4E3DF1324E38E6426EBBF951EEBDEB3916CE6B221EE9254048E0BB1518CA1DF1A225953A9FA3040E8E0F7ECCA6AE47357175A810E4A9EBA9CF091733F0266F3AE5C433A4325FC0C9A79DCDD8099B3371CB490C1BB50981F8793E0865481A483F5AA2ECE626FC2DB69ECC30A9BC26E2F4EDD34B83770B871CBC3FFBEEB7274F3DFD38BBECB2230307F5A5A8F2C0C24573193A6CF07F7EE6E6F65B4A1164CB2D2651962C977ABD4A946E79A9AFE647E81A37AC67C1DC596206053A550A696B69A345D435CC6798BF601637DE733317DF7C39C79C7912A75D782E675E7201279C7B266B532DF41CD24B3ED9C700001000494441548721CA5963721663FC1F7DF6291F7FF325A3C76FCA82398B68D9D042A71CB71089108A822E6F69A53B84BA418388D4D551884758BA7205068482429EEACA0A0C55FC50D4F2ADD75EE7B5175EE1E9871F65CEEF33696F6CA1ABB9834A2FC106A9DC7DEA7A70E2B12794A2DB15575C51726443774D7E6C1CF3F8E38FC7E4934110C8A88B10DA9C71FA59DC7FFFFD25673651748AD4EE5F7EF90593CB1A8DA0A8F051149026CBCB30C7654D7E2823CFA96D194DB4A646ACA38825E73691DBB26C0C73D8638F3D38E59453E8A1B2E068A52E53A74E2D896DDD2A4DF5EDD7BBA44BB44A091F336634E79EFB2FCCB83FF0C003A5EB3EF7DC332501D218E65239F5C3FF7E849754FB7EFBBD77D96A9BC9D2079670D5B5D7D0BB5F5FAA14994DE46E17F3DAB06103A69F06282C2BC4538AA0420A8D1B3B44911D428963AE9880612C6DD27C82424436F3304B17AFC70ACAB5541016130481B97288A51CDAB243E5D33E8E6B97ECD495D32E5CB894D9B316C981AB4BC7B4B7D874B4F80A4277D2B4212097F1F9EDD7D96452216DCD5D74B4A5709C08B575D518F55A43486B7BAAF0D7861752E64A7FB7D87FB7C1ACCF84B9D620B0D3CD4DADA506F7E9DBB334A905D5E03628DC9BC9D87A9BF1F4E95F4E216C23120B09A46C5B969058D135DD6DD3DD899C35AEE8EBE25041908F6A00A258E85DC813EA5C9EED69507DF2325A53E20AAD3C93268FA7A6A18C7C188892E4758D1E14EC1C79FDB762CD6A814784FEFDFBD2AF6F6F868ABEF55759A6B2AC4AE010C51730140A2196E510D81E9DE92C11E5494D1D6D2C58BA90F6543B471D7F0477CAC9AEBCEA125A5A3770FE0567E99C0ED7DF7015CF3CF3A440AA9B9FA4707F259A3C5D4AECAC5973F0050C3BEDB48B22C13EECB8E3CE1C75F411EC3565070E3A608AF2EFADD87FDF3D98B2D72EECB0D324EA6B233CF5FC7D44FA479874F0F64CDE7F47763A740F1E7FFF05F63CF1205EFEFC35EE7BFC5E7A5657B3BDCA55FBEEB227D75C792D0FFCFB31AEBCEA7A7A46AAC9AEE91403A9C22DAF02E5A04545B54C7515D9BA1AB252B247ECB803675D7A3133E6CED6A840ACAA928681FD39F6F453B9EA969B79F4E927F9F49B6FB8F7E18739FBFC0B98BCFD0E44E3317EFEF967266FBB2D03060DC4949C4C246B6B6BC3947D8C031BAAFAC61B6F28279EC7DC39F3296A2CB38A3677DD75177DFBF6E7CF3F67621EA2582DC57FEFBDF7C6FC8288B933ECCE3BEF2CB11E935B1BA7358E62BB3E96ED96965091CA8F4535B619F2AA7EF8AE87B9AE39FEF6DB6F55944CB266E52A225A5F5D5329DA7D4989FA7FF7DDB7148B056EBAE9065E7EE9051E7FECDFC4947B56569693D0BC3A8E43A150C0A420E6DEF03E725A53E39EB0D944CE96E34FFBE567466C32B294879F78E2F12070F9F2CBCF711C8B5C3E4B54A9405A0298E745E4543374AE62695BAF5EF502B3A83E7B5C79E5D52C5DB29230F0F0BD04C582836DF958B26A7928B6138095255FECD07B1AC72DAA8F4584455C76D1DDECB7C739ECB1D3D91C75F0F51C7BF8F534AE89E0D213C7AA948F1458B7BA09D789A9DC96C2B22C2A2BCB107EA3604C3A15CC01422D7FFB67FFED166D88C5ECAE006745A39456050D060CEC8327947285381B37B65014FA26CA6CCEBFF014CA2A742A3B8DEB85A586987CD973E3EAB8AF3CC22128984E47B1E4C04151DFD5EF50B36D90D0E4439E630BCD5C5C3F2F4028EA9CA7623905CC20C51271866D329C5C218D1F73D4B92656AE6A51FE54A0AD394D576B8A7645C35C2A4B3E9327D599A6BBA35B03E382AE6850D35CC7E43BF144848ACA18FBEDB73B63C70EE3D3CFDE57541CC0430FDFCFE831C3159D1FE59E7B6F2B891C5B6DB5A5D4EA511851C594374CD42908780C233011D494208A851C7690D73017C94B4FF0232E1D992EBEFEF91BD24E96C1138753D64F4E19B7D928916A69EB46B2FA9CE855CDF77F4C65C5D265D83AA78F43555902B01934602013478CA655F5CC88AD2D5E54FAA047DE755038A3AABC86FACA3A7AA8B65C95AC1448A6048E686E22D437F424745D7AAA94D363C0009174248075D0D6D14E5EF0FEE30F53659C71097C27E26A3F33BE6118967262C3A8A628CAEEBCF3CE9C76DA69CC9D3B57465DC0084D26FD3091D7A8C9D75F7F3DE6E773CDFAB472E3882CEED0C30EE3C2F3CE97F145300AB4A1E78DCD4D98C85C10185B6ABB610BC661CAD44FD39699336771F4D14797A8BD71C4CF3EFB0C132D476AAE9F79E619B6DE7A2B896BED254031606DA2B501139306545454605B9646CDC2D88F51D60DA8589685018641622D26D2CF52ADDAE4FA5B6CB18558470F0E3DF450B61588997D9E7AEA29941560C0C4756262541916CC5F8279D96E9E6DB7DF02632F2D9AB342314310E6E4A079D2D9367D4ECBB3646F4A848B023A3386A8D46A9CD97232DAAFA0252490D094CB38CAA793DA5C476B2338618DE62B09CAC5332A1DC66315253FD9B8B685EEAE3422088C1D33121391972D59AF794A369936FDD362FFD3C6C58B1FCC12582BD7ADDD28478401FDFAEA82792D9ADCE6367504E2652E7D0655B1F394AD68EF5E8F13292A0AE6B1D49A508EEACB081DC747D68585F79FC572B05C0B3FEA122A82FB114D46A615EC6EDC488A53CF388C54BE1934982921A52D23E8D9A79E629857E78AA21A9DBCF9F6BB3CFFE2CBFCF8FD8F2A7DBCC16B2FBDCC47EFBECFEB2FBDC2BB6FBCC5FBEF7EA0F5EFF0C17B1F327BE65F2415892ACA627CF3C5C7CC98FE23F7DC799D44B7EFA49CDFC0B1471F8EE78498ED975E7AA19C78B054D36739FEF86395CB1D2611EB4956AE5C2D83C994A29989D2EF482032E2D7076FBFCF9FBFCF62C5F2752C5CBA923F672DE0EB9FA6F2FCFBEF924B4659DDB481E654375632C9EC552B89D5F4A055A260B3FAB5463960A79CDE006341F433CC0744356E3D2A2B99B4E5E604C53C811C25EEBB25832B8F46494AEC1B6E95B37BEF4D08E7AD66DABB9FB3F7F6BB3276F048D62C5EC1271F7C4C534B1B05C72125049B316F2E6DA994C6DB935105346ED8C85EBBEFC16039BA635B25F031D73FF3ACD3955AF42FDDF861EAB4D16884830F3E081319CFBFE05CF53D552AB98D1933460ED1AB7423C9B871E328179D773D8FA8DAF68DA2FFBB6FBDCD169B6DCEB831E379F1F9974A517595EACC0604CBCA9278AECF9AD5EBB94B22E303F7DE477545A5D2ADB99A8BDFA82AAFE0DCF3CE618B2D36E7D65B6F51FE7C2731E5D723A40F78029D6D264FA6AAAAAA742D03CC06241CF533E27A8C1C39BC04087788151C78D041188660E8B349A5AAAA2AF17C9F96D67645FD72CE39E71CF6DC7D0A8F3EFC88FAFB2C894419145CC2C0C5FC34725E399E11A576DE751205D2CAEF634ADD464BD7B0048CCDD8D1362A6AD362A14DE8D2D86E041C1DAFF10CAC80A289CC74894DA6B4648897C50965F345399B6110D95CB78E2B500C3224B54DD3445CCEBC617D13E5CA612DBBC8A021BD29EA80AFBFFA8142C17D5187FEE39FFD8F5BB5B1183A0B36AC6F5627C1E4307EC416B2E76893521C0416DDE2CEB184C769A71FCFC187EE4326DB4E4816844EA61C6528595191DB52472CCBC3D23B7A158B05E5AF3270BB4031EC22561660B99DECBBFF0EECBCDB9654D7C60934888964547B078A3455F4EC552B2A9481D02975FCC0030EC344CA0103FB918847291473140B059A256ECC510967B1849B997FFC492F0941855C165FCEDAA757258BE6FD49F386656C367E38CB962E22088B2412314D7292AA8A32F6DF7F5F9544AEE001A9ACBBAB566B8C578DD0F672E2F138E3C78F67C48811ECB1DBEE125A86695D3915955514B1083D97DBFEFD10EB35E53B2A07EFCA64090B211B247AA50DC45A36113F4E2E53A4AEB6A7266C1859198E2D712F93CB10F73DF2E96E7A2B8D89FB0EC596662CD51623A2B6B9E666B22AC3CCF8F147EE9192DCA55CBCA1AA862F3EFE92A93F4E63EBADB661E79D76E34B95CC66FE3183C50B96B07AE51A962BEAB7E9FA662C5C5DE7B4334E35DDC1D14C19473111CD9143ECB5D75EECBFFFFEF4560D360CC3520D77D1A245D20F7629E5D2C62167CD9A85C9A5A372DCA4C029168B61A2ECADB7DE8A89D4266A9E77CEBF18317418179C7B5E496778F1C517B9F7DE7B3122D9A79F7E5A52C0CD79BABABA04902B31D71A2750D866DBADC594F6A5ADAD85FAFA5A4C441D366C18AFBEFAEAFF031CBE1C320802D960BE749CB12F13C5BFFBEE078C739B9FE33591D6E4F05BAAEC55266DA1ADADBDD4DF0A13C56D9B1AD5CC2FBBEC32060C1880F9D59496E676CD5C943F2454664BACCA26AE326159854BBED04D2CEE72D22947F2D4B3F771E53567B1E5E4210C189260D27683D8647C2DC3C7D4306878057DFA27A96D7029AB0C89267278D16EBD6748E7D6912B36125A9D9AEB762AAB62E40B294C99B5B3B30DCBB2E8DDAB3F3F7CFF4B69CC9302AF81037A13AAD53FFFF2877411FF757DFCC73FFB1FB79636BAF356AE5A1FAAFFF49413F4EDD703AC826AC94DA236516C455B4B6814C8718F3FF168B6DD6E921C23ADC626D5D88C90070DB0836DBB72B2807C11D067D775D5117DF6D2CAEF5AB1BD368E397E2F4E3CE5200D1C6C58B702D70E1595D2140A5D72B490E1C3FB6126115C962C5ACD92C5ABE4EC01C9F2385B4CDA9CFDF6DB87BDF7DE53B4F178AEBAE24A2E38EF7C6EB9F95A5DDB12B23B24342141BE939BAEBF84BB6FBD828AA4CBB04103294B949193A314040245814E75652551CF6713D53CF7DF775FC68E1A8DA191914844347C107DFAF4629B6DB6D67B1FC68F9BC0F06123A86EA862C8A8E13CF3FA4BCC59BB9C9E5B8CA65920357ED4A6AC98BD88DA8A7292CA0F9B57AFA5DC8990287AECB7CBDEC42371162E5FCECC7973F8EEE79FC84830B414073A331DD21352AC9F369D0D3FFCCC9CF73E2839F57EFB4CE1C0E30F66FF530FC7A94F326CF428CC3FB9F2C9575FD29E4E692C2A39EFAC735938731ED3BEFA9E5E65B5440A369FBEFFA1686A078324E225AACB4854C46560692CC7D69816701C4B8E51C4E4CB35B5555A179444A4668187A1DAE79D771E3FFCF003C61167CF9E4D53530B45A943398193EDF925CA3A61C2049E7AF2499E16658D6AAC0CA89AF2DF35575EC3F1C71C57BA8DF5D28B2E55D429A7B3BD8BE512A70C885C7BDDD53CFEC4A3989B499A04C2575D7515861A4F9DF623974903282A7DC9AA968B66DB38BD6559A5F6191BCAABCCF8F597DFD0B3A1173F296DC888C198C72E23021ACFF7458353C4125122510F239E9927A45CF5B5AEB69AFBEEBF877EFDFAC91E6EE1FB6F7EE5DD373FC6C60101FBA0C1BD71BD62C946CD8F00A4B3AD9455386CBDFD28AEBBF95CEE79E80AAEBDF9046EBBEF786E7DE0686EBBFF446EBFFF54EE7CF03CEE7AE022EE7EF062EE7EE862EEB8FF3CAEB9F9144E387577468CA9205296A6A5732D7EDC13186589E9BD5A25D69C3483693F4D433DD31C46A8EFA131EA0A6895F8B576EDE32979CA3FFED9FFB8551B3DC7FD6BF5EAB5D9D5AB328A3C3066EC26B8AEFD9F892C20CAE2924AB769A00262C9802BAF398733CF399A447951CED929FAD14621E8D01474627207B3048AB4260AE76913F56863CC84FE5C76CD991C72E414D2F93645F54ECC1D3BBA3645D18F6834D08066E4A43B5351564ED44DF0CD173FF2E6ABEF94F2B8356B563167DE6CBEFEF66BA6A924F3C5179FF3FA1BAF8A7EBFC16BA2D98B972E2014F834B5AEA7A2264645954F341E0850D23AAF45AA3B43C48F1128ACC34B95000010004944415472E67239F5CF252243B46D1B5FC6607247137DD6AE5DCBCB2FBFACE87237975F7E2937DD7A13E661822BAEB99A33CE3A8B93CF3E89573E7983497BEF40A6CC6575670B7F4EFF835E8AD656573756773BAB96CCA72E1963EECFBF9370A36CB9EBAE5CF9D07DDCF8D4E33CF6D6EB4C39F2508E3CF564FA0C1AC0C5E75D409D1BE1C0AD77E0B0BD0F60F37163D9D0D5425B982688B994F5A8E5F7D9336952B9272D5AFEECF32F93568E555E562991E73C76149B98A3129AB9FF79BC6AC99E529DD34E3849694642258D8D2586D1D5D5414545851CD9C1B2AC52BF0D0D365176FCF8F1A5FCD43C0B1C17133191D53020037626275DB078114F3FFB0C6FBCF9268530C0E4AF26D27DFFED771C73D4D15260DBC98991987C77DF7DF72DDDA461A2E68A152B300E7C9028F0E79F7FAEB9AEE5861B6E60D2A42D95BA4C65FDFAF59C7ADAC9985AB3018E279E78820F5553364E6C8E8B44E4A04A4D0C95FFFAEBAF4BED37206318C50E3BEC50EA83B94E5E9A8079378B39CE711CCCE740111D59647D6D1DB7DD769BC6A192F3CFBB845F7F99493E57D458C096932682555410B04B36E0FB7A8F846074A048A6C41E71DAB023ADF8B10E1215392AEB2C7AF64ED07F500D4386F562F8C8DE8C1CDD932DB61EC4D127ECCA238F5FCF1BEFFC9B134F399842B15311DB22A7C03270603F1A1B9B30C058519994732BE828C8B4B53553C887EDFC375EF67FB58F18D6D25CB6D8F48DF21F052CC68F1F0DEA603A95E1CFBFFE242B95CE89A6C9851BF0E29D04EE46F63B64324FBE7033279EB18F3AD8851369A1E83462473B71237268B71527DA46B22ACF95D79F23C43A9F2D260F275616108D59D88E86594E658CC95654CBE75AC9651B193B663055A24AE9CE2C8968153B6EB73B279E702407ECBF0F071FB43FFBEFB70F7BEFB327071F7220C79F781C071C7C00FB1CB02FBDFAF7A22DDD4643FF7A3C0D90C221ED8516DC38588E531A4033B74635378FD8599A2FF3D858366DC02B8E417943D5FBF7E9CBB132D0CB2FBD941BA5A05E7EC5655C7BD3755C72F90512784ED4784C63C0A60388F7AF24ACF0951FAFA55DEAC64829EB7D1211FA57C48986195AD6AE60B3C14378F3F537E8B5D566D4EFBC2D955B4D6498A2ED19B7DF426C403F2EBCFA1A19548487EF79888FDEFE88EA8A2A42CF65415B23ABB35D4413093CC7A74D11C815C53537DB3B81CDAA652B99357F3EAF7EFE314D76911EE336A146E78BBA1EF13CECB1F5F644F321319D2B9BCF6000CA38AE89788E229571ECB8D2949A9AAA522EB9DF7EFBF1EEBBEF621C2522703BF9E49325426D29E57A3AA79F7E6A89A64E9A348901030650515ECE14A51BCF3FF32C7BEFB1273366CCE0C8238EE0969B6E26168982CA825D9D9DD4D5D6966E2A3954C2932DB01C356A1403070EE0D8638F2D51EDFAFA7A0C3B32006AAE6DA2F475D75D572A49C50528AB57AFE1F9E75E64B3895B94D6997D8D839AFB1DF202E284F631EBCC629CBFADAD0DDF75C4F02C815528A0B64BE7377D1FA68AC745175C44AB4A3FB6E5899584A5F91E34A83FC6E183A255B28F743647CA3CF810E4281453847656B68C5EC6855C50BA47E82AF0585AA0A0BE16823C79B1493F9A23709A49155681D7C6D127EC454DBD47513E1A8D394CDA6A0B3A25CE7A5E84F6B626FAF4AEA75CF6631EC5CC6473F37591FFF2CFFEAFF608CB577749356EFE65EAAF8479442D87A871052D365F7FF5A306C547A14C28E2530CBAB1DDACB0AE5D88D5CDC187EDCC6B6F3DCC3D0F5EC205171DC1F127EFC909A7ECC305971CC7FD8F5CC59BEF3EC656DB8DA2BCD2C5F5B3747635615921C54288018D883A16713D6CB5B2AC2C4226DBC1B0E1834AA86AB67FF3CD7718C6655B168EE5622285318C82285F6859C444A98A568EEE7C17B16494790BE6D29DEE2AED17575434885D505E6D0C14912A735C105AEA0758BAA81F8D9052841BD87F10BD7AF45414E922B443B2A27A111986311E5BD74D965748787B8654AE9DCABA326C51B26C7B2B83744CA572EE75EBD6602B32D5DA3E152AB9CDFBE537D537E7A3923B557D7AB07CE306F23A6F4726C5AC250BD972C7EDD8EFE00379F4F1C73191EF5F679EC12FDF7C4F79344E757D2D1DB93CE6DEDE410387F2F9979FE14A34DC6DCAAE6CBFFDF64CFFED778D49860E8968F3962D6443CB469A9A364A787A8E438E3888AB6EBB861DF6DF953D0EDA9BCBAEBE9C99B3FE02DBC2F15CF2C582E6A20293B31B5A6C6BDC478F1BC3B537DEA0B93C18CBB2B484FCF2CBAF545457B0974073DEC2F9640A99D29866949EB89AB3D68E4E3A5369CC6D9D6B944A5409840C4537917FA81CE7CC334FA75B25C0CB2EBB84934F3951A59D2B30AAF27DF7DDC7A502C99F7EFA899B6EBCA5F400C72EBBECA668D5C861871DA1481B2B3D69357BD65CC68F1F8FA925C762318C46F2D1C71FA8DA70171DA2EC5D9D7234CD6354E3E5388E58C51CFEFDE8C3CC10B0987B22C0C6F7A39840E108BC76DF7D77CE3EEB421D9B251A4F50A5D4A34FDF5EBA9E43209A6DCE11F53DA2118F84ECA8289B2916B30406FD4B0EEC80CEA9FF61691E8D0DEBB4381A3FDFB3B0AD22C542163F128A9EDBB477AFE1E6BB2E5509746FFE75E1714CDE6E2286F5E40B81986391E12306A17C93B5AB3612E4C317F86FBC74A97FDE6BEEDC37721DDD5DEB36AC6D25C8424555051535756A98CBEC3F179353ADD8B192A200964EE412E260CBC86D37C0F5D57845E911A3ABD873BF891C7EE4F61C7CF88EECB2E738060E8F107A1BB09C3485621AAC7CA9C39E13C1560E6CEB3C08E132E950465BA97D2C0D84C7E01103D5C7147EC263FE820512AD9AF97DEAEF7CFEF117AC59B941B97B332B57AF63FDC6F52C5AB180156B97D0DADEA4B678AC92F0B3615D0B56C1C70F62D2D03D7CDB2614CACA428926CB093C8F8C64ABB4D47469798A24714C592B232A6759165DE90E2173275945C2A204AB88EDD0D996E6AB6FBF62D3CDC630FDE71FF9F9A34F194219C5E54D4A4792AC6D6D618EF2E41D37DB9E8DD397B076CE12C232872DF7984C4375398314517B0542F1352BE9D8B09A95AB9650569D64F8D8E1DC78C74D8C193D92957FFDC5B25F67E0A6F258390B738FFAEBAFBD4BA7FA3676F4605C21FB21471FC646F5BB3C1EA35775354167374D4B96F3E74F3F72E79D3772E3FD37F2E9D29FE8B3CB266CADBAF6ACA5F338FFF28B98B770811CAF1B4BF396922868BB6EA9046266346F8552682BB17C875C90E5C5979EE389671E9726B119E75E701EC79D706CE9CEB85FFF9C4E8B1C788EE6E4B433CFE4A1471E63B1AE9D1280E594478F1F3B8E4F3FF998975E7C81AF043E11DF62F59A654C98308EB3CE3A834D3619A172E0684C6A6368B4D1246EB9F936962D5F495D7D0F36DF6212CB57AC9293D5B25179F45CB10E7383C7479F7CC859E79CCE6E537666ECF831EC2D0AFFD8E3CFC83E6D8AC580F5EBD7F2C083773378F0204C4E3C6DDA2FD8964F369B57407040612714EDFCEDB739E4F31E813EEF3665172AAB92E4F2695CBBA05D321A8F3CA11C3897EDC4D23AC7F120F4B4DE8C950D415101278FE36475CE8C961CAE3CD90A748D82836F27E4946E0924634ABB7A0EAAE0F0E3776787DD4781D3465B6797D24C0B2FE148E4DB1D270FAB17351304CE6CFE1B2FB5E0BFDECB712333BADA7288B223C14F83594EC48F92EA2ED0DE922E35D00A7C2C399FED1415D13204AAB915E50CA11D829C143BA5067781DDADEF1942D588CD8020A9DEB232A5C109E5A2994C5A0362115A39428A787E52D72962A87CB222CE965B8DC5FCD0402AD52501AA5D45FAD5A259AFF0E8A38F73F6BFCEE1A28B2FE794534FE7B0238FE0BCF3CEE3CACB2F9383AF44A3449F86BE12979238964B5B7BB7CE13D335100D2A961CAE55CA6ED1443B3F4299C492A28C3A1EF131C6552EDA9896333FFCE8BF79ECC9A7F858CEFAD9279FF3F0C34FF1C0630FB341146A55AA83FEA2897DFA0D64D5D2D58C183C9CB41840DFBE3D99306E242D1BD7317AF830361D379E7A95F27E9F338BAFBFFC94F52B97D2AFBE0A5BA8BD68E16CA64EFB9E758DEBE933B0AFDAD9C422959086D437905674EBA1F11854D583A57FCEE797AF7FA0A6B282F2AAB8449DB41C612CA3466EA26B2F6770EF7EF4AFAE67F9CCB9EC38693237DE7A23F9B84562603DCD569A8C17104A990DEBCB38F5EA0BB9F9FE3BC908D08A1465B0458D51282305CFB5696FEF101B2BE060D15769825932D9148E4A883D1A1AB8E6CA2B983F67AED28B3339FFFCF359B46419A1226257779A1E3D7B73F5D55773B9F679FE8517B8E3AEDB4136E1455CC68C1985296DF5EFDF1F132DCD7E2632997AF58811029BADB7C1B08CD1A3C7CA266CCC1C4C9BF63395959525E5BBB1B191679E7DAA94027CF4D10798F3989B590E39E41056AE5C291DE37266CFFE4B7390E6B1C71EE3B453CFC044F30E014E44D1B5A00858949319E174E1BCE5F85E9C480C81C18EA4B26D44A20EF250F525A4147DF5CDB21C2CD90F726275A4B4CDB191CDE7D5464BFB15B194D2283EC82F723AC2FCB9C8E0F5413B8636A19D07A783C06D239608B47F81DFA6CF285DBFAA3AC190A149ED0F5F7CF27DE0441C19AF0EFD2FFE74E6FF620F6DB63CEFC7B6F66CB868E12A2AAB60FCA6C3D5F002D94C8125528EC3C053876CD40D2C278591D915F628AD0F9204611962BBD2628B0476405183415046484280E0522876EB7316D70BD5C90C8E5FD07E3A8FF210C35EB07DA2D124855C86DA3A5F1DED21230BF0EC38DF7CF50B77DDFD206FBDFB16EFBCF7164F3FFF1CAFBEF1261FBCFF318FDCFF30D75F7935510D5EA12BC7D8E163E8D3B317B6224F794D059D3A5F4AF5DB482229342E20124185E79395521BA8AC56AEC96E177AAD5FBF9A8DCD4DF4ECD7877E7D07D2B7673F1AD7B7D3AE125C3ADBC437BF7D46576D84CE1E1534CA125A22EA6F430FBEFCFD67DADB37509BB448C4328CDD6C101F4FFD84B413525DD39BBA9ABE4444BDE7AE9CC77D4F3FCCC7DF7ECA464558CBB7F941917DFEC279254ABF42516EE4C041A455036E99BF882F9F7D9935BFFE49B5C6A51016694E751251BB638EC3E1071CC4C2BFE660AB569D6E6C252EDED1ABBE278BD6ACA5E7D0A1E0BAC46309162C5AC8CCE58B7037E9C9C88377E0A3193FF081AE9F2DA42586453011C6B72D9272C85A2F8A2B80AB4C26D865C75DD872B32D99F6FD54A6FFF433EB97AFE2B79F7EE1AD97DFE0D71FA7AADAB08ED6E6461CC762CA94DD44952FA6BFA2E1D45F7F61DEE285981F2058AB54A26085DCFDC07DFC271AFEC6C71F7F2C606EA1B3B39351024353761AAAF69AC86C7E80CF5073F30C72526D78E699A74B8ABA01D6975F7A954F3EF98CADB7DE8E030F3898871E7A904A45D32FBEFC98DDA7ECC477DF7ECB69A79CCE169B4FE6A38F3E13001C4C595952D72DAA8D1E1462BCF7E6B7B862958E0D159501E5D5395C4F361814C08ECA763D2D0E45415948529FCB282A7005D8B2DB8CEC3B2D2F296259B66C592711933436960FF204DA12580186DD213BD409B1D0917617B696B4F2EE2E693E6BC426F3B980F19B8E940FC1DA35012B56ADED2C7AD65A9DE2BFFCD355FFCB7DC851FC430C69CDEFD367A2BEB0DB6EDB50CCE7E44C36B366CC23E22684E2EAB8A2B015865896A546DAA5774B8614EAA01017D9048165B6872054B382906C761DED1DCB24666530FBFA729EA255D040CBA93550458D40507490F7C9D972C4131E871CBC0F11E5741919EB07E918CC1E00001000494441541F7ECDBCF9AB44A53790CBA70835F865D10409D7A7576D3D71BD9BEF857491BEBD07E2583E9EE7610CC3881D9E17219FC92BE2144928DFCA65D354962789C4E36A5B56658006D629C76C543DB7A9B185BDA6ECC53E7BEDCFB1279CC421871FA974E148D2CA11070E1BC400E5EF3D7B37A89F052C2760C79DB66387AD2613B11CB6D87473458FE7E9D018F9B565FC39F30F509EB5C5A66398B4F944097793394482DD31471C86793FEDCC5338E3EC33193E7CA81CA3891BAFBD86C71F7A8831030773F3C597F1F1ABAFF1F64B2F53D7B34E65A76E2AEBAA48C6136ADF1EDC7BEBEDB42C5BCD21BBEDC3B38F3CC9375F7F47B4BA8A9C6B336AC4281A376EA4B9BB9BCD76DD9EEE042C685DCD3E471E20DDE2013ADBDBE8E86C57BE9CA320432C888514C492A25E842093A32887DE6D975D31CB979F7FC5A1071DCA25175DCA62D59B3D818463D91C76C8A1BCAEAAC19DF7DCC9F73F7D8FEFBBB475B471CB6D37F3C4538FF3ACC0B65FFFFE0294246FBDF90E469936D1B86FDFBE98CA007A198171F0E0C1A5799A39732693274FC6302CB3EFA9A79ECA59679D55AAB91E2131EDC20B2E2EDD073E7BF65C95C10EE69B6F3F67CDDA65AA6B5F2D4A3D58D778970BCEBF44A5AC2B31CF505B9685393F451BF2F0CB8FB3B18B117CCF61E26643F1A269E2C99074AE53766781E6CFD86EA8BE0538B2315B730C883566B28DD24ED6978E2D162C6D7308E4C821E830B35F00FCDF05F98C852D87B6B44EAE8055F4F8F38FD9742BD0140B05B6DB7E4B7205983AED572C2BF6C362735316FFF54B3DF9AF775AB1A25763A1E86EF8FD8F597238D874E2601A7AD41004010BE62FD7091C0CA5B6943B046A98435CEB22FC875A67D5E93C21B69A6E63D91A39455A64D0589DAC6FFA4D03B118AB1012E422A58E1A63B16C9D2348E0BAE5BA8EAB7CA7882D0075ED50D474B426A4028474B65BC66D77FD9BF73FF88877DE7A93A9DF7ECFD71F7FC257A2BE1FBEFD2E6FBCF2AACE9F2190FA1868E2D2A99CF2FA3CE5B172C8CA792D8F50EAB4113372C53C19014106685359A6B358E0DB5F7F65636B07BE22ADE338BCFBF63BBCF9D65B7CFCD557BCFFF997FCFCDB6C322D796A940B856BD6104F35526B75506FA5A80E8AD4256BD8B83EC5DA5529AA6A0651D36B004EC2A3BCC665D1829FF9E9E3F708557AE85ABD9AD1FDFB51138D505B962027B6D0AE72D5C6A646868D1A498D4A4D83870EE2C4638E66F71D776040AF1ED20E5C7AF5EF2B9ADE1B7C175B54B74CE5B22D866FC239471ECFF8FE434179FC54895376590CB72C4E98CDB34EAAEFD28E0D72625BB97839BD1B6AA953ED78DCD851DC2E0A1E08608838149D90BC03B1F2B212889A14C3F33C7EFFED37E5BA2FF2ADA964183557B9B82F47EFDF6F00679F7D16471C71383FFEF803BFFDFE2B35B5D54CFD792AAB56AF28CD21026F03385515D598687CDC71C795DE9F7BEE3976DA6927E202D0B7DF7E5B209AE6AFBF6648A86B2A456AF330C7B469D31832648844B4C779EFBD774B9F7BF6EC5972D69696765E7CF14576DE6547EEBAEB364E38F1680E3C683F8C8DDE79E7BD7AB774EE24A6FDF942165FE384E8F1E71FCF90CE9211DBB3080B45D1EA9D719C8C6CB703CF30435519708A5802E6C00418146464C3966CDDB1D362100B696F5B8C6F3B047917D792DDCA918BA2A0663E42D968683C561E60ECD5324E1CB83885044E318E6104DF7DFD8B8E8B904CC61934B82F3A153FFDF43BF9C0F944A6F8DFFAB3FF5B7B719DBAE8CE5CBC78A5728F16C4064555C6972666FDBA66D62C6F147A383826CAE282916303AB344106B590E3CA24E4CA608781FA53C40EF258611B41B090EACA661291BC2257510E97D1F1453C2BA68860E91A7921A4CE65E708C22CF942874E9261A22299A3EB757517E9E828B0CFDE0773E08187B2FD3693D961BBC96CB3ED56ECBFFFFEEC242A984E67492B0D28CAD9668A41DC7BCF238A2C0E9A4F5DAF482412D1A0E5951765706231BAE4C07E79350B54CAB9E7FE47707DB5259D23DDD6C1E44D3765CF9D77A4B2324957BA9D390BE6B05675CF8A783911F539D3DA4CD0D646FBD265FCFEE55725BAD92E0AFEE9F73FF2CBBCF92C6F6964EE8A256CB1F5668C1C319478C25704F9027363C0AD37DFC81245155735E18A5882BF7EFF8345B3E670D8BEFB9157BE69A92EAA840F272F43140F34D477C3BAF5B8AECBCAB56BE892F3A3F5E67B5C8E6572FC583C4249A9B7507A12C1D54C22E44FD457D29892F027AAD5235E41C2F3D4A7727E510E6AE8AC6C91549043A32EBCCB52544A64CE1D957E70DFDDF7941E756C520A92CD1714BD92ECB8E38E52EE5FC038A2C9876D31A69933FF649F7DF6A2BEAEA674834EAFBA06E18D4BB998434A79AA67D972844ECCE38966AE3A45AB4DA434CBEFBFFFCEE1871F8EA929D7D5D53149252EF3B0C7C1071F5C9A2F47A06A4A61E647045E79E53575A9508ADE53A7FEC8B9E79DCDF43F7EE1DC73CFE1E8A38EC5969D5454444BFB40581A2FC789D0D559E089C75E26D355C0F76D468EECCFE0817DC8A8BC57C815E5F4310AC5A25C2400ABA823E5C40AE18E71623426C50DDA3E87A0308F20D784AB7D5DA514B61CB72861B028A7C7CA131A00D0F8537A05B27B0B2B88E894653409E4FF939F7B443C9BBEFD7AD22D2175DEA2650A7CD169A543FE1BFFB3FF1BFB947629C0BBED9DE9C2D4A93FA340CC8489E3B085529D1D59BEFB7EBA10CD272C46B1F10865D08190D7B16D4299C27F04AD2CB6EA57B610C955BDD32E66718216EAAB5BA9ADDE402E3D5793DC8A1BA6140CD4ACB08823342B842DCA4D9A31A52DEC34B164816439A2ADDBC8AE3C216182954B37F2E0FD4F4B6CB980238F3B8A4FBFFD84A9D37FE4DB9FBEE10719A61749081460C69FB3696EEA62C5B246562D6FD384566A3A20ADFF6734416D1270BAC300275EC6BA8DEDBCFAEAFBBA469C6226648144A39826F7816BAFE7DCE38EE6CA8BFE2507FC18A5C3146345BEFDF357BEFF6D0673662C65F15F2B19D17B3823FA0CE2E0BDF766D9DAA50CD9760C03B61985D590A4CFC86102241FBC040D2307336EB7C9A4A23066D2047EFCE13B52CD6DE4DBBAF8E1C3CFB8E5922BE915ABA04CFB26F2D0108913C96B6C44712529E0E72D9AD66E64E9F2159C7BD9A55C7AED157CF3EB8F74A84F968C372DE6135324967F83D2A159BFFD4CC2B7F0CB3C1272F281896A7A0431664FFF4B861B2190217EF2F96764548FF5A3113531A6F25D162F12C19281A6C4541E7CF07E3619B309CD1D6DA4052A03870CE55F179C4743CF1E74A5BAA9A8AE60D1A2056432297E5534DE7BCAEE542BAA87853C86371605AC659A135B2C299948B06EDD3A7E15F349A5B4BFDE4DCA63EEEEAAA8A828DDADB7DF7EFB3077EE6C0591E55C7CF1858AC88F966EA19D3EFD371CC7C3FC288289E8D75C730D4F3DF58414F04DD86E9B6DB171E4A051AAAACA69D37886125FFD88AD612892EA0858BDB2A5640BA1ECD4F2DA5562DB995CBE9B9AEA5E586105F94C8C30744AFD367DB7157C5C39A72FA7A6D04E2EB548FBCEA7AE61B1C0601E9ED58DA77D2CD9926D67B0AD34C691B102905B86FA3FE658BDDB726482B8DAD041B700259F6D67ECD821D4D4C758B37A23EB1BDBD24E2EB758BBFEB7FEECFFD65EDAC98E05BFA839ABCDDD2FF24E7AF6AAC117FD4A2952FDFEDB2C72198F40B9AC65592087D5217214174B8E2B0FD760A4E5F86D787623AEB356EF2B70EDC5549735E2848BD8B8E10B1D3707C75E83EB34912FAED3FEED44E3014198C6F5C0762D45CD6E42A9DC63C7CB01361DA2FD2190314FFF73215B6EB71B6E4D395F4EFF8EFE9B0E658B5DB6A1A65F2F9C6894CE74372919FF238F3DCBF8CD77E0F5F7BFE3C7DFE789796A785D07C7F7686F6FC7B71DFE9C3E83E38E3C8E3F7E9B491F895BBD7AF621DBDD85A08A1E65097A55945116B589CA21A64CD9113762D37FC470464EDC9C9113B664D4E84D71029B6542D57B1E79880E81D6BCA50BE931A02FD1866AFAAAD4B27CED7A32CADB7BD4F764D820F565D468A6883D0CED3B882F3FFC84D75F7C951DB7DF89430E3C18147131D13808C9290D7042AD127A777574B066F172E6FD3187EA1EF53417D2FCBA7221FFBAFD5A6E7AFA01FE5AB59848D2A7A7E8EDC0867A24FFD3ABAE9ADEF5D5D497C5C42042D62F5945AAAD9B39F317528C44D86EE7DDF8EABB1F75499FBC687846F56043434D8E5814C8459251A50515DC7CDBADAA206C21800C582051EEE65B6FA5496CE4A8638F62BBEDB69171B673FAA9A772C841070A30A298281C8809C4158D85CA181A9B1758FCF9E79F7CF0C107A2D259CC4D47E79F7F3EE62EB04422A136B812B1B6C63CFC60FE2D2A13A90D7D36143FAA3935CBD34F3F2DA61165CA94299873193662D4EB1E0D7D3464B2586CDAC488926551A2319B9C584BA8F18B463CA5629FE30B500A4181DA86042346F7C1F303329A6B9B189600CE21221BB3B5A4B5B4E2B91BF19DD5102C11A3FB8B5E0D2D5A3692CB4EC7F51613DA4B705CD9B0DF826577527A191F301F2CB547D1194B0D30DF25982D5EB806429F44C2E6D8E30F4138A19462316DEDE9CF16343DFD7F4E6076FEE7C5FEE7CDFFEFAD4B963CBA511EB678A56874770732D6FE72B0AC56F9AA5D762897E902CBC73C2861D9456CD36845E6B01021E20AD94489F3F9254462F389447F03F75B21CF9B5424D65399DC4055E57CBCC8CF72DE3F855D33952FAC509F966BE05B34803606CC1D3B2A4088C9A15DB2AC659FFD36C30EE460AEC7CAF5DD7CF1CB5F6C7072CCED5EC39DAF3CCA5AAB134F869BF75D8A6A4F737B1B37DF793F6327EDC4D2469D41A8DC9DB3B1950E44F1E8293A9DDAD0C29B4F3D4FA51B25ADBCCB712C56AD5F454E916DF98A85AC5EB64074778672DEA56CA11A68B12BC5A03EFDA8146D2CEFD39B2E815B3EE163AE9550DE3968AB89D40F1BC26A29FECD2B3792ACAA61C1DAB58C9C38114113EB672D6544BC07FDFD2AECD63443A588FFF9CBF4D28D1A45CF211DB1C9389095E3E6657C79C7216B5974178BC4A4B6F7AEAC6750EFFE14D4C7B0A182706803C1F0065EFFEB7BCEBFF31ADA3B5AD87AF4688656D7417B27AD1BD63356EDE9EDFA6C98334FF317A1D7F091EC7FC2891AAB3A6275B5AC6B6C26D39921A9F136B7911632790A0241ED4C87F2112BEED1D0A707B7DF7E2BE3371D5772C2197FFCC1FDF7DC2BE3CE71D6196770C179E7138F463020606EBC3176E1A93F994C9A8200A15391FBFE071ED07C5A2C902A6FA2AFB925B3478F1E8A82E1FF739C655998FBAEEFB9E71E45E2C7313F44609CBC5028B0A9D29CBBEFBE93A54B17739FB66F21D1D0737CF98983EF2508030D9C22AAE7790A32190A8514B69CC852DE9096B97EF1D954F241914069DB763B6D4359852FDB52D0F00BB2E340FB7AB8CA79B312FC2CBB590164A91C79AEB6FD2C7B9D47457209517BBD9675F8D13FC0F95273F2BBF69B8EE52EA4186E201433F7DD2A814A1E13ED5DDF5190CAE0451DD23AEF179F7F8F6D7B8AEA71266DD94BED84679F7D9BD0897CC7FFE065FF0FF655F42A7CB2765D27F3E63423D6C3FE07EEA546DBB4B6A558B47039C58285ABE81168708A128E2C2BD4779F4E21E2EA352BA5CC6D90C3CF54BEFA07C9E45C89151D8ACC1B34F0EB1834583987F507B6371FAC55DA6F251B5437D569342136163E08B90281433EC81093AA3878581D83FAD5E009628B699BF51BBAF194EF357676B0A1A395773FFB903113379AD7A42B000010004944415465DF030F60D6DC59740A81CA2BEB78E2A95768515E3DE3AFA572C8261108879C8C3597CDB26EED6A0D709706B686F2FA32FE983F938C9BA5AAA18C91230670DA71C770C291876BFFACA8638635AB56AB36BC09CBE62EA251258484ED4B502A525F5FCFDAC60D34A88492ECD59BF2DA1EAC5FDD885770150DAB685BD7C4C17BEC8BA75AFCCA590BE919AB21ECC8F1D60BAF1175228C1B3D5EE5B4F798BF62B9AE0F813100D7A2E040E8DAB8F1284B44A7972E5F4D477B8A4200CB57ADC4F15C2AEA2B88D797D392EFE4AC4BFE250ADC4C5E96DBB47A253BEFB00D513954A1AB9B81BDFB52F43CFE5CB4845F67CDA5B93B4DAD40A9B6572F01A4AB885C2839E97AA9DC0F3DFE28FFBAFC621E7CF1491E78E12996AF5E8E51996F565EBFF5D65B4941EEE49D77DEE20E39B71993BE7D7B63C42CA3C4DAB68DA60DE3C08520E0CB6FBFE1DF4F3CAEC85EC5F3CF3FCF69A79DC61E7BEC416565A59C440EA4FD4DF48DC56272BE022647EEDDBB7749DD36A0D0D5D5C54AD5898D339BE8FBFC0BCFF2C8BF1F62E0C0FEA5E35104ECEACAE0D891D21CD90EB802426393BA3C1A3D9E7EF2639A3676626E536DE855C57E07EE8EE5E9DADAD744ED20CCE2C9E48A414EFB07AC5EB98A6CBA85AC61BBD63C72B96972E6B544FC2ED96F23BDFB74C939E7D09DFD453EB154958165AC968099978690562A914894138D24D51E0185E6AF5B63BD6AD51AB18DD692930F1DDE0B47AC73D18234AB5775E49D68EC6BFE072FFB7FB02F96E3BEDBDE9E5BFDC5173F118DC371C71F8D6559A288597E9730E3C888535285239E47221921956E2320AB9CA98AFEBD875055564B2827F4FD361265CB4996AD025AF0CA659CF61ABCC84AA289B514831639718E81BDB6569CAC50A613C342170C23A0EB192A6469C07B486DDD6DC72D70D29D78198BF6E5EDECB3DD5E0CAE1F40A6B593DFBE9FC66FD3A672E5E597AAE4F104179C7F0E6B35211D8D9D0C567B322D59FE7DCF137CF4FE17620909D2A2C0D5FDEB39F0A48399B6783A6B721BD8F7A403D9E9C09DC9D85D983BAEA67DF335D5B1247595B57CFBCD8F34B6B5304C3922AD594ED8F940F2B3D7B2DBF0CD14DD6B6897B3CC5FBA845034B17AD02062E5D56C3E6013C695F783D56DBCF1EFE759317F19EFBDF101975E70391BD734F2DC532F10E602228E475151F7B1A79E147E3974A553329A087945224BA94046DB82884FB2A181418AB8CB172CC1EBC8B0EC9B9FE998BB145F11AFB236C9CA5413DFCCFD5D80B0843EFDFB50278059B8781176C4C349C6D4B618C9FA3A52529F03F1E7619B8CA2AAAE9E4E51F8C0B2592B41EBC473CEE2DBE93F337AFBADF8F4AF5FB8F9F10739F0A84339EEC4E368E859CF95D75CC98001FD0894839A7AB0F939204BCE646BE65C4548CC6469516182BB14856FBFFF3EBE9EFA03A64270DBEDB7B3C9C8918A4445D946405E74DB751CF5D527AD9CD97C0E83802FBFF88C3651F7C30E3D98575E7E910F3F788F58D4D7FE19950DA3C46291D27885A185EB46F1CC223B2C973E10160B7477779310C8134458BC70236FBEF1118E1B215EE6B3E73E3B525E05F94297C0CBC6B1E38AB045BA33EB08E8241289D0BFE718B25D8E98492B65654DF891659457B6483F69C5524E1C4DB4E144D62AC034EB7B17E42BE8D7631CBEEBA96F6908A204850896C6D4711C5DCB92B2FF3BFF69AF8D09122656FDFACB2CD269FBD358AC693EFF8397FD3FD897952B9F5EE6BB89393F7CFF33D22714451D060C1EA081F399F6D30C3A64CCBE0CD0A0664ACE158DFB8422C89DA29F58095DAA9AA8DB9FEE0E8FE6E6263C3F28CD71BE332DEA9BC28BBA2C5DDCA46850A77AE7B61473094D481CDB50F622146509AE26C8B13581794DBC5560CFFD7766934D07E369D27252B03F78ED53FAD70EA247556F0C322F5CB684DB1EB89DEBEEBC9117DF7D95319B8FE7BA9BAEA7410EB07163134D6DED52A797B2B1AB85E5CD6B79FFFB4FB8F6DE9BD87ACA64F6397C5F966F58CAEA75CBB14529C70F1D4C9D1321BFBE951D274E66E9FCC5A4547A09A5043B9980699F7DC3B0BE0398377B0EB366FFA549CF5350C42DF792D45535D0AFA11F1F3CF33ACFDDF110F13C6C357602BB6F3F85D34E3C8377DF7897F3FF75217DFAF4E5ACB3CF1130FE4EEFBE7DF84435D1AF7EFC1E2FE26AF2F332324D59319001E53051DFD0EB1552CD078EDD04AF42D7E95943DB867534AD5C4DA6A585BEFDFB3064F810B6983091DD26EFC88AB98B2155A43251412252567AFC6FF58A952C15A3983B63365F7CF1158B162F6583CA5E73972C61CAC1FBD37BF860726203CB1AD711E955CFDEC71CC696DB6FCF9C05F3D8EBE0FDF87DCE74CEBFF242EAFBF6A4B1BD955F7EFBB5F4CFCB18E1CB8091B107DB75B05D97FD0ED81F3F1E63D73DA670F0E187C9765C197388EFFB9897711A93031B63B76DBB34AF96659110187EFBEDB72A2DDDC560D597CF107D47AF64324E2047D7AEA57D73B902160E91882796D05552C563F108113F2EA7B721F0F85281A8A32D5B621B2129266F379654A69978C2557B7C081D2CCB299DCF8B3812FE0AB2E3327A37C831EDDE2ADFA5145D431DDF88539E40B341A1D8812521ABBD55AEDF91D07C8F961DD7EA1C31229108A64F263ABBCE7FDA5114B5FAF9E75F28147244630E3BECB82DB92EF8F6EB69385EE2EDB973DFC8F13F78A967FF83BD517F2CEFED55ABD6F1C78C3948E762D21613D4588FF6D6229F7FF2339E1BC372D5C97C0ADB0BB12316B6EB510CE3D80CA02AB60B95D15D856EBD35B095A25B3E5E590C5BC6BE61834B6DD90144C39D28662B08E4A8860E85423CB318A370C2049E5541A809C96A3D5521E3771E8F15B7288ABF2D9EB356E28DABE8DF135C9F351D1B98BD71095FCDFD990FA67FCBF7F3A773C9ED57317EABB15C77C7B59C75E5F97CF2F3379C71C5F9FCB264266F7FFB2183270CA74991AC23D32626D183AF3EFC808A62407536645C4D2F2AA4325E79EAB972E6ADF9F3D73FA8149C0F1B3884F94B16B122DD4C672CA4BA6F0323860FA545B97165CA6158655FF6DE6A57DA16AE66DFED77E1BEBBEFE1D24B2FE5D28BAFE084A34FA4A1BA07F1489288A8CE94BDF7A1EFC0013475B653D5BB07773FFA40292D28E6B2C484E64EA14099E312532A835282D6B63672A2FEDED87E74F54A921CDA93B41CAA73E92AA67EF829AB66CC25990E79F5C1A759327516D10E18DF6F34A3C44ABE7DEB03C6F4EC4B8DE3B352F4FAE377DE61E5AAE5041479F18D97690E32342AB7AC50DD7A63671B1B531D3467D36CB5CB4E5C79DB4D340CE9CB9577DCC0B9D75CCA98AD27E295C758A8E39F79E1795E5659A843ACC43CBB3C67F63C6EBDF5769E7CF249B6DD765BD6AE5BCDC6C6F5B4B62AA2C9514DC474D4B7300C31B4F9A0830E2A3D62687EB8E2975FA6C9E00BD4D6D68A3E0F64BBEDB693D358D8B65D8AB4AE00C27C2E28BFB0E4C445CD552E97976346F1236080242BC656CCFBAA56A479E5C50FC864B2628411A6ECB535753D229497274AD7C02A625EB9B48FEBD4A0D3684E12E4B2BECA553524EC9DA98AEECE82796D02D72459457A379E24950D94DA85625313A84D4E11A31A826B5753C8454AE06039595CF94321E7618795AC5ED98829AD15493362E440D94A5F6C0B66CC9C9B7102EB03D386FFC962FF4F7636FB160A99B7F3C560F98C3FFF4241906DB69B4047C74612D172D1D8BFD4E1500D8A904C54D2ADDC20A50173A351B0A3328D98728C244158A389A8168548502C0E64E3FA24A15D2BD4ED4B77671941B19ABC8C346A8E3317157E386E00568E423187996C7DC1726DF24E8A1D769B8499B0A254D672A79AC6251DD0ED515B56AF89EE523BDA885444A968A8225193A0ADAB91DBEEB989B32F389DF73F7B87519B8EA467DF3A76DC6E12659E4512D8A4475F769BB015A9B58D149B74BEE62EAA70095B3BE8912CA7B3B995E38F3E86352B57307EF4284E3FF1649C3C7434B691133DEC4AA7B02C0BA4087BAD592A029F1F3EF9821E95359C75E699AC58BF965FE7CDA160DB1248CA50E20B02A2542A531274B69CB8195D6D6DD4D4D7B24800F1D28B2F10F73D723A6FC4F3711C8788E7B18900A4BEBA46E3679177C1298F1211308E1B330AA3868F146D1D36740453BFFB89E30E399AB1FD4751EBD730F5F3A9FCFAD5CF8CECD18FE6C5CBD966CC588E39E8400E3BE000F6DE730FCCCD1E4B962EA55BE5A56E51E61E12A14A513C91C057447513313EFDF15B36DB753B4EB8F86C36DF751B7E9933838DE93602DF252DEA7FEF03F7B3EB6E53D879A75DA5609F41221265979D76E6F0830FE1588DDD538F3E5E8A9A0501537979B96CA1581ABBA79E7A0A738FB551A14D3DD98CA7F9D182EBAEBB8E783C5EEABB2BE7CDAB6DD1988F7999486C9BB18C45CD57D94F16CBCE6B094A0E1FF1E2E4D2F0F8A3AFD0DA92C1F7A325473EF6F88388273476625C265064B3DD1A440BC78D924AE70934E781ED103A2E5E2C21FB4ED0DEE63274C866A4BA62D80CA4B3A39A44F940AAEB860820E2846105B9BC27BBD3F16148AEA49407789AAF2008F1BD243F4F9D49216F138BBB1C70F03EE8447CF6E96FCAC38B2FCE5FF37033FFC3D7FFD89117AE7DBCC9B698FBD75FB33068B5C596BD1930B0826221459B68EA9A552DEAA0256735C696C0F5CA300FBDA7F2DD046E86A2D7C6C215BF13AD743530BD68D9388CAED6F17476364841F458B5711679773D91982BA70FB05C4F0313E23AA126304F687569703BB5AE20EC0DF1C8515BEE73D629C7529748622B8F59F2FB72395F40B9CA07A3FAF5A3D273E85F57C70E5B6E2E612CC784F123193CA08ECD260E1798349388865439D0214A995FB892C4AA56BC451B99F9F2A734081062AD791AFC72AAA309FAF6E845A816387187BE43FB95EAE9514DF42E5B6DCB3E5BEDC488444FA2DABFB2B21ACFF7A9175A8FEAD98B171F7D8C746B0B7BECB93B07AB44B3CBD18772F445E772F69597B241E3E6447C1C196765790576B1C0B1071D4AB1A38BAEA626FA2A0D78E3A59758327F3E05197D20253D254AE6CBA13A5A5A49AF6FC6DED04AB4A99B68264FC4B2346E1691DA320A5549EA36194A759FBEBCF9F6FB34D4F566ECF071AC5DBE915D44B5779A388986581C2B9BA59049E3DB3A56D7FFF0ADB74ADF515F2DCBA269F53A8A6D5D02399F960DCD4C9F358B42CCC39750D4EE66E9316A1023B799C801C71EC9B6537601DFC5F6236A6F51C05CE48A4B2EE55F679CC3CE5B6FCBE0DEFD18396030A79D70126FBCFE3A6BD6ACC144E64014D92C7B48F87AF7DD77D97CF3CD25A0BDC38001034A9F2DCBD2F90AB81AA78C6AD4C6318C931B07F4E598A180B04B22976559C4D5B65CD6806951B6D529FB8479731AF9F1FB19C4229598EB6CB7FD246271D997428C71B66432A13993D392C589E4C1CDE328DD6B93706AC77264C226DCB236DA32ABC8AAE449D89FF5AB07D3D6328AF5EBA3142D0F27912267AD215B6CA2A23A82E3E530C25920B610283574EC22EBD7AD62DA8F33080A517AF4AC659B6D472139805B6FBE87C073DFF91FFA706977BBF4FFFFE1FF8AF0CEFCB92B58B9B49B78024E3CF9701CB7C81A4DF61F7F2E20EA5711167D2D36415E031F8642BF18D942A72638C78A758D148201FC365D68E96C4D24BE0B1BD6F7A7B5A38181C3C7D09DED105549634B81B52DB7448D0A325C5BCE6CDB219616D364DBB27065D4846976DC7E5346CB988A126D624E19B37F5DC0969B6CA348B30D671F7D1AE71F6B74DC83000010004944415477BA3E4F60FF5D7663FFDD76631B19C92029A1BD7BD4B171F56AA67EFB23337FF895AE65EB492F5DA7652D1BE72CE2B3D7DF211E7AB8A183EFF8A257EDA246015565E58A98AD5AE75210E2BAC0318A341B162E23B5AE85FAEA0616CF5B4CAEB59B868A6A9E7DEE69C288C7BD4F3D8A2507EBB3E9287A8D1EC6CAF626662F5B442A9FC344957477370919A5F94DB04D460C232FB5D977028CE2FEFEC71F114B54485C2C68FCF2A4B35D1AB3267AD455D1B67C39313962446263D099C58D2559D3DE418DF2EC8DA2E89622D5C01123F979C65F2C5CB69242B640AA23C5076FBFC1E239724AD54E3B5A9A68ED6C61EF03F661DBDD7664D1F2A5589683A7092F13E5CF7474E0653238BA4E7BEB06FAF4EFC146BD9B874FB2619E9A9E0DD4F66E50F40AC5246A64EC19DA74ED44B24C35E61672C502BEDA11A86EEB62317CE830F6D96B6F9E79E61956AE585D72D268248EF9AD2D73EF7545450577DC71871CB99F9855A7189B22A02C369B4D6322B37162DF8B63A98D06E06CDB26168B20B328D98CEBBA027C4B4E5D29A781BBEF7C446A729BD6855408B90F387857D94F50DADFF75DDADADA70954B0B2B4BD7F33C47E394A3A6A686AC80CEA47959A9D991442D0586B0666D1FFCC80E78DE8E6CDC38884CB63FA99C4DDECA93A888D1DED12C27CE9580C7F322EA5F506207B3FE9A272D681DB61565ECB8E1C4CB60C99276099AACEF6EEB9CC6FFE2A561F99F1F95B2A2EF924BAEBCF18ABB1160B3D5E4494412314DA08BB91B2A9D76245439446C9F980DB6A2B5954B11711D36AA46D97FD0641A9BB79010732145771281339164F2600AF9ED44D36B65B4964E1B8255D0203BD88EAF9358E4040A6120A4D70008BC311317146D8ADA3B5291638F0326E12542722A3A777558B46F801D379DC2D6C3B667D2E0ADD866C496EC377927F698B42DA71E7E0247EF7F24179C7A1ED75F7113471C7CA226CD53D4CCB17ED92A3CBB801709C8887265C3224E2426C660A99F71D11F19B3CA07B66AAD337F9D41795915513188DA1E7AF76D2A12657CF2EA474CD97A0F3E7FFF73D1CB3D79E3A30FF9E2CF9F19BDC74E14EA2B497B508C3AE46316B73D720FBE0C302BA5382E8741AFE973FEA2CFD04142EF95F85E48CF21BD79FEEDD7F97DFA6C5C626223169DE9363AAD0EFA8DEA41986F63C5AC1964D6345213AF6463471AB7A2062C97E6E6661295E594F76E28DD49B6D53E02B29DB79731CD67F0E0019C72D2F1ECBCED56ECB8DD64FA0CE9CB7752A667AE5D42ACB65C0C274BBEB18DB8A255FF21033037C30CADA9A0C2CD31B84F2D42135DAF8CFE0DBD88DA361901C2E8512344611FE2A61BAFC7D278AC6F6FE69E871FE24329CFE9B000AEADC3B244A351860D1BC194DDF7E495575E65C5F255AC5EBD060B87CD36DB8CD34F3F159D52CEA0B9F01D4C5A6569AE3D39685EE98BE7694E7221B613C1186236D78D6D5B18A7B66C9F40E98C4D199994CDA71FCF64FEBC25A5FDFC689EC38EDA49E9948BEDE6E5F45905224BF31D2193B1F1DC2A7C2781A5081F77A264058C5E9820E2D5D1DCE2B2A1B99625CB8650567514D9701296BB0D3DEA4F61D9A2617477F6A1A519393E3AA769838B657BA2FA057D77C966E0E7697F12060E9EE7B1B35212651C7C2191AB10269F58D9FE722BFF8B97FDBF3886B5A2D7DDA9E0A7D52B36B2785187EA894976DB7D07022151737337DF7EFD2B9E06A02868732C70C2000A45D09F2741A7BC7220B1E8A6848C24173668B5503C1C4EC41D433C3E8878A21E138D434D7A9B688DAB89F3BDB8104C0E2D3356995AC79A094863BB16651549D28536266E39823DF6DF01F3D44A507478FCC11755825A48021FBF10A1DC891108599D6248215324E1EB9CFA5C5F55C3807E6A931327568058B688DF996288286D5145FB58224EDE81651BD7D3D8D9415E78DC26C57BE3F2B5427A8B5EBDFA28FAE4294FC6A955BEDAB46603179F7901F7DC782715D1324C5DF5A9E79F66F8B811D40FE821C02BB270EA0F34C8B96AEA6B98B76401D3A6FF46597505EB1A37B0C7C1FBF3F45BAF3171A76DB9E8EA2BD86AFB6D58B67A39058DC703F73F24030DF0A2119ABA5BE874B2740769CA4463D7894164D7B791C87B0CEA3548635CCEBAF51BF1449B2A5476DAD8DDC927D37E60CE8AA52C5FBD92FDF6DB8F4824CE3B6FBF4B5D552DB148845A95F472619E5E43FAD377707F01B1CDC299B3F9FDF75FC98ACEEEB2E5368CEA3B50F4B80FA9A6667A242B496A4E1A57ACA665CD5AE24A11028D50B3E66DE586950C1E350C2BE2B1564AFA830F3EC81B6FBC410024CB1398081888AD6DBEF9161C72C821AA29BF505A9715ABAA50CE1C6847E39466FE3DCFC350E88C043F2C4BB6E062B6C56251D1D214BED218B39F71663FE29249E7B44F8C5CC6A5B30D1E7EE849B2D93C55D549060EA963EFFDB6270CBBC9E5BB8908508B45ED6F5B786E04A32E5B964518E4749E4EA2BE87EF7AFA9CC776CAE8D37702F5F5DB93C90EC5F307D391AAD2E701D4D76EA5F563810469A53806A86CDB55BBC3D29CD9B6C7C675DDFCF4C31FC41351860DEDCF3693476B3B7CF7DD2F85543EFC5007FFAFFEFE578E6CAE94B3ECFB5B3A3ABBDF7EF3232CADD87D8F6D719C8CC036CAE79FFE40B1606BBDADC1004B9DB16C5FDF7D225E2589582DBED034D42486619130B4B42D8AEF5611F51BB4D460DB36C5204B754D999CB648477B9AA018C173A39897EB1444838A1454FB6D6F6FC5755D12498FA38FDB97D1E3FAE15A90EA2CF0CC936FA92C0691884346889D284F5210741475D68265A2BECE914FF1C843F7505F916054CFDE6C52D5C0E8CA06B6EC3D888B4F3B43B5C50C2DD96EBA4471D775B5912A14302AEC271F7D5A8AB6C9F25AB5CDC1F712DC79CBDDFCEB947338F6D0A3F0055CB672A3A71F7F8C5CAA9DF1A386536E074CE8D79721B5F5E465FC5EB148269391916559B9762D373C7837079E7622E376D996356A6F8B03F58306627E27BA674D1DF3E7CF60DAEF3F915394DE98E9A69894B1DA1EC3A4405F7DE66584CD79CAF3115C093AAB662F222771A5B67F5FBAD58EF2BA06BA5D87D5AD8AE42A9B15B232B082C7F061E3B9E7EE87F9ED271998E5535356C172D59A0B6236C79D780C3D7AD42ADA2CE4DB8FBFE485879FE26709657FFEF417737E9FC7BCA97FB271EE328629F7EE5B534F42F360C6F6D50FDE625DAA8DB32E398F9DA7EC8493CFB361E9329E7CE8DF3CF3C493A4159A2A6AAA4896C5B02C183A7428071E78204F3FF31C6BD7AF63DD8626F26AB32D07C27248A5B3A5EF49B5CD72DCD2F19EE790C97652AE73981B2C3C2F825997CBA52817B8E773215DED70DBCD8F9454620421C5B09D7F9D771249816E5E254CC7910D8439D9519A74A65DEF292CB1B120CC603B456C374B31ECA210B4EB7B9E582C42225E81EF5662CB61F30A18B6E596AE1B4B2449C6EB4AF6EDBA3EC5621E63C7C6CE0DD064D2455E7FE5730C4388FA21471EB92F15E5F0C5A733993D7BFE97CB563FF52BFFCB97FDBF3C8E3CE5B303C75BF4C71FF3D521D8669B3E6C327A20B96C81A68DDDAC5AB99E885F46AE1810DA0EB6E56980E2EA58925094A758D4EC0596E88B0FA1274730EF11E5D511ED1BD33A59B01A67448DFF206F82A8A2475A136ABE9B81C92A57F27DB734883A80A24A25113FA348B3B31CA3134706307FD6721E7FF47D95C70AF8D1248DAA8F16C510E21AF49C8C2B26CAEC390E2627DDD0D84867578A423EA0A3B993D52BD6951CB677FF41B4168BACCB67E956744E6B4934D4B37CED3A0E5024E9EA4EA90D1EF95C913E12724E3AF914D45975CB23ADC9FCE0938FA9D3FE613E47EF9A5A26C8687312B1260C1B46BEB30B0BE84A7572E135973172D2E6A4453D57AF5D4FCC8FA92C314A631A9291826AF619BBE568BE9EFA395DE96ED64A93B03C5FC69C27546E76D649E78822EFCA6F3FFECE5F3F4C2768ED62F4D0E124D5C7D6A61696AF5C438DC4BA4C183278F808962E5D4E464CE9BB69BFE2C6927CF7D34F3CFCE0A3D82AA5B4AE58CBA6834770DE49A771FB8D37B3D3F63BD021616DF1DC85AC58B084752A6DFDF2CD3406D6F7A1321A272927EA2F10DC74D4185AD6AFA7BAAA825E7D7A9229664AEF151565E4357E4D2D8DBCF6D69BAA577F415B5B1BEDCAE38DA1C71459C78D1BC711471C2186F01EED6D9DE4A4A61A7B0A434B0E942881754AAA7EA0501DD1356528C88034EF59226213E6FC79A542C5204F3E1710A8F2F1F927BFF1E3F77F60CE912CF738F78213E9D3AF5A39701765C9F2D2390B858044A29C889F28ED67A27F20F61304050C3014835CC929FD52D4D7786B2E32E9826CD9C794B65CD7C5726CCCFCE7B32E51BF4AC745D4FE1C083C4C7B2D22AC5CDEA8203795CA8A9E545445D971A7D1AA7EA060F312961B795D3BFFAFFFECFFED911B36DCD59DC5FA60C18255BCF0CCF728C029A73996A80674C3BA66EEBFEF29299119ADB60934118540EF4144631F03BD5B5AE73A1119B19C9B04B27A6DF3D01CE9B3ADE334387684408867E168808B42E434AE42AD19E830B4719DA81C36AB7D8B987CDA5594B29C2CBBEF3E99A38E3E50139CD36006BCFEEA07FCF2EB5C9DC32759568D2B2368E9EA24124950104ABA618473CEBF88889C6CB1C499D5E2EE4B2523364BE05AACBE1C75EA998CDE6E2716896EB75755B3D68FF2DBEAB56444593FFEF2737E9FF11B2F4955FEECB3CF98356FBEF2E18FB9FDB14779E89517F965C13CBAAD90F6EE0CCB2432153301F26DC64FD882EF7FFC8986CA5A5C8D459A3CEBBA9A255035D3AEB68DEE3D80EAAC83DB5AA0D815505153835D11A5FFF8417CF5F31734AE58C9AAD90B2877221433054525D3AF2437DC7E37471C7B82CA60CDD47871EAC560AAED085D52B573CA9BC78C9BC8C2E52B183A7C384B562E252B46D396E924E505D40EEA4B6FA9DB5FBCF309F9956D1C39792F86540E201030E73B339C72CA299C71C669DC75C7ADECBEFD760CEED38B21FD07525FDB80011E13551BAAABE927B63148E5AAB86666F5D2C58C1DB309B7DF731B479D742CDD769EF92B1661EEFEFAE2D34FF07D9768CCA7B3D3CC4704E3CC13264CE0D9679F95B37553A9F4A3BB2B2D3695C3D7BC15C310B338BE87613296856C2003E2597EC42ED947341227E2D92C5FDAC1BF1F7959DB1D14C41938B881099B0FC18B64D4B2222628140B8E1CD0A690F3647F0944144AC01917B0590A04F96280EDF8B2B5B86CD1D5E2E81A513CDF0139A9A3EBE425E21931CCB25C2CFCD23E45B10157012214A8D85A5BC8DA4CFB61168E5529904AB3F5E4899497C3D2852D2C98BD7C75C28ABFAB13FEAFFFECFFF5913A3067874F6572D6BA8F3EFC520E0323870FA6A2521D96372E5EB09AD52B5BF1DC388E46B128472E6A502C75D4B67D4245639D428E1BE8CD0639A66DBB849A28ADD0FAB0F4D920AD6539F8721EC78E502CB85A3CD2DDB6DE7D1CC7C75040DFB7154D5B89461C1D9B62F729931934B04EED4A69C20B3CF9F8AB6A4FB7E8938BEBC4650CAEE892851378C49C3206F51FC621871F8DA7C8B92C9BA2251AA1DF6613A85404BBF7C187F9FE975F690D0BBC39ED7B6E7FF929EE79F9597E5F34973BEEBA93138F3D89C71E7B825BE544FFBAE0126EBAE36EDEFDF40B1E79FA392EBAE67AAC44195BECB0A304A82E7EFEE34FDA14F5C78DDB144FC25DCC72193B647889BA4E9CB8A9DA15D0A81A7546395E7D434FFEF873162951C065CA75D302AA15ADAB086201DF4DFD96B9F3369D28800000100049444154E7D1D5D5C5FF8BBDFF80B3A2CEDA7DF16FA59DF7EEDC0DDDE49C44CC1173CE39078C204604014124A880822292941C145044510145450151822241726C72E8A6E3CEBBC27F55CFDCFB3FF79C733FE79EF7CCCC3BF38E65973B55FDEA17D6B3D6B39E557BA3A92A59125D9C8C22B42E4CAFE75F62D6F499D44AD49F316E02DF7CF239657B0F737CF7616A0E9DA424BB90AAF24ADC944431C4980EEEA1A8517DAA24FF2F94F116E6D7E7F476A75152509F0FC68D67FE575F70CF230FB171E736162F5DC2ABAF0DE068F971AEBFF906368BA3D2FD018C70803FE4F9C8616F7281085525F58AD8BD6BA7E4DED9341491AD41F3C6DCDDE57EAEBCF17AA2A27A1F3870806993A7F0BD08602EB3CACA0ED7ADA32A63692F51BD53A74E92372EA7ACAC0AD70654B10F17B801A923BB8E3C2E8E163956D70DDC4899319358758032058C2A3BB64519FCEADB545725C506D262973E7AF77D9A60582163D5100AF9D0755D9A50F189E82664094D917168212CB1314D0D48852285AA78C5360D1C59ABBF04159FCCB70F4551B085922B8A23CF1DF95C91F7BDF2DC90363D802ACF155C7B766DB7B6DAC2D58E74CD4B6E6E3677DE75139A0F167CB6488EF7BFF9C781099572D27FF84FFD0F9F29271EDD3765BFC7082DDDB9EB20AB7ED9425161902E0FDF29DECF245A63B1E4EB5F48C46DF17E3261326912787069863B3819218E501787947C9EC6764C6951E6CCFDBFEAE0C86B5BBC595240A5EB1EA2B51992A23E9AA91053277EC66B83C6A0AB1154C5F7D7854811F07B91866461750A0B7C3CD5FD1E22590E9AE6F0C786FD0C19F8BEE4BB1E0E1F4B909462FCF113551C927AEAF2EF7FE6A7252B456DACC5C82BA036E4677355399F2C5BCAA6ED5BA9ADAE16671023A9A62957A3941B09124153F2E66A34714C8E289D7B771F65BF887F2E435109A25A7E2ACA131C3C524655CAE4B8D0CAE28E1D70C2612A24B2EBC2342E3EF37CD6AF5CCBC5679ECD9A6F97629EACA1539BF6B8E2D9B1749423568213AACDEF074BF97DFB66C245B91CAB3A447E933C3EFCFA7356EFDA82BF20444DB492FCBC3CB48C8311B3489457734ABBF65C72D1C5346FD898B4D0543D66E28F39FCFEC50FFC38F34BE64DFF48CA63BB4447A8A179B3C6129112326F063B77EEA469EB9664372EE6FE179E2696ED25FB94E63CFBFA2BEC3C7988BC66253439B52DE75E7F192DCF3995E302FE16A7B44713A16ECFD143346BD942686A105B225549D386029810C7CA4E88BA6B519EA8E5A1271EE58A6BAEC6FDADEA3D7BF63062C408BE1247E13AA4050B16F0E8238FF0ED92AFB9FCB2CB707F0CF1AB2FBEAC7356C1A05FFA9816071E4311672F18C605B425F4395A9B2010F488CD58187A10431CFEFC8F7F60CB1F07C539085B9131DCF3C00D14958424925A28AA8D2B72B97B325D25E765F01801DCEFAA1F3D5255971ABAE9617656915CCB2F0CCAC0B2BC624761DCB5CDA41589E2D28E80D8A5DDAAB0444DF789E96958522B761D84A61912995501B3268EC566D90FEBEAA8755A748D9B6FBA820EA714B07BFB49167DF57D4DDA973593FFC34DFD3F3C9FAAA43954D74395F33FFB0645D8C6CDB774A6B87E96E4342156AF5C4FD9F138E9A482A6A9322864D26CD9DD4950EA5E6BBA8DAA6504CC71D993B89B2693A0AA3A9A3CFA7D6192427F55C2ACFB753B4306BDC9DC395FB065D37EBEF8EC072905499B7F8DF6AABBBAD2403A9340D3139C7666736EBCE5522140F25AF5F1EBEA1D0C1D3A9D8F677F2DD4FB492EBEEC6AAEBCF9161E79EA297AF5E9CDFCCF1708ED3BC40131FCC3C9344BD6FC46AD44B984D02F35904DC2F153AB8705C4799C90F79D402E692584A36613881493D1B308D76F8EE5CFA3CAD6F0E515D1EE8C7341C6E20F8650558DB6EDDB71B2B29C55AB57B36DDB36724321F6EDD845A3468DB8E8D24B58BDE6574E56571193FC7DF7DE525A356D81FBA5FFA2E2128E9F388AA33B54276B48FB550E971F46F51924A4C6BE79FB0E5E1B3A8CC7250D98316316CB84B6FFB66913A6A8F2679C7E16DF7EF783087A1FD0B35B2FEEBFED7EDAB73E4DDAAB94355AC38635EB58B36235B628F959A12C3EFD6C3E874E9EE0222953FDB27B139F2C5F4251BB16041A16618503E4B5684195AE5126396C8D5CFB8428D419A9F95BE248AB133176B93FEB13F1CB1CC5385E7992BC827CF68A4AEEFE6C51329EE07611B59AB56845229DE2801C3B7DFA7466CD9A51F7BBD41DC5D9DD77DF3DB851D2FD19A043070FB0F4FBEF457339404E760EBACCA14B633DBA2E00CBA06088B3881013FAAD6B7ED2090FDF7EFD0733A7CF47264B6C2A4DF396455C7DDD0558765CD640110B0145B5D0642EDD089F4A3A1C3F56C5D8F7A6F0F8A34FD3EDC91E3CFF5C5F162F5C2EB627C78AB3360C2FA062C97C221149D33459560D4543006CE1E6D98AA2CA31C83156DDAECABA2BF8EA1CC3DCD95F8893F113C936B8E892B348A5E0934F5C27650EDDBD7B4C4DDD89FF07FFFBCB95FF0F1A387A74FCB69A78E6B7EF97AEE5D75F4F10CC82BBEEB9112C93F2B25A26BD3F078580885E69D0D3984E0A978ED8128D15D591B971E4BD3846204E22532E51C123A7EAA4538A78C300C9B8FB1862C4F009BC396C0CFBF6EE65C49BC369D2B00D73662D1447114355FC38021C473CB5699AE8BA8AC7EB0880A3DC79F7D5B469D75026DA24250E65C9E2555202598AA664A3F9B32857D2D4062DAACD18196101898C49DAD1A948C802F90B700245D8FE62D29E124C5F1308B6C6C8EB4461738976A75D474EC33368DCA133C17AEDD0F29AE16BD09A7461094A83A6B4BAE822CE93E883308AEDEB365275E02029A9E9366E58CC86BD7F90343262385D68DCB831175C7339A535E578F3B341D7087B825C77F6C5A8074EC2DEE30C7FA91FC9CA1A998F1A148F1C12D421E8C52F2292EDD159BBFD0FBE58B9AC2E271FFBE12C7A0C1840AD08746522C49D148170F8F8F759BB65074DDB76E4F4B32FE2CE071F67EC84E98C1CFA1E8FDDFD04CD0A9BB377CB3EBE98F739EE3C5E74D9C5ACDAF41B55568C92764D890734FC92139F14634D65E7B25722FCA6C327299452D4D1B272E28E45498BE65C70E5E56C1670FE54BA9DDDE91A0EC5AA49DAB644E0932C5FBA9CCD6BD67368572905C5C53C2CA2603295E18F2D9BEBBE0CD1A44913BA757D12BFA4352A0EA160801ECF3DCBEFBFFDCAB21F7E241EAB459155F5C8FC58B24E86A6D7F5D5D51C0C358B54CCC3E10309DE786D0C19313755B369D4349B616FF5211852D14507488B7D38A898B67B80433AAEA3DA59BC35742C6B7ED9C88DD7DFC580FE4309780B19FDCE2496FFB81A45D1C99809143523574FCB6EE3C83CFC253DB4714536971DD816E22C32626B693C1E155BC69D49E86CFA7D5F1D161C2C5AB52FE69C0BB391CA1D5F2D5C964EEAFEB9FC0D36F56FD006295B996C7873ECC9533EC4309092CC2568BA2D144763FBD6831C3B1C9509576442DCABC9C005E44159A4B414F5DDC182523768AFD72B8FF2CAF1E1F7E661A6037CB7640D0FDEFF241B37FEC15D77DFCEE8F7DE125AD29AEBAEBB5A26CCE4938FBF94223C783D21A45A82572294ED2489A7A284237EB2441D7CB167775AB569240B6109101CAA2A3228A69FC6CD4EA1D51917106ED40A7F51132C5F2E69354C488C5A2F6C46F1A9E793CC2921A7DD69343DEB124EBFE216CEBDEA4EDA9D750505CD4FA7560B93C9162AEE8FA0943420D4BC255641014A4121052226353DE514224279FDD911AEB94AFA2B805AF5D30AF64969A78350DF7B45A1FDEEC71FA891BE6E3BB29F94D43303429F339A426D22C6DCB97399F8CE7B78D232CE991F1109F84540ACC6278FBE9C309A8C4F5114D2F2795E89F4B36109456D5A90DDA001B6EEC3F04AFF2C956315D5FCB07A351F7EF9056F8D7B9FB1D3673165F67CDE9D308D4552522A3B5145C7F6A78B6096C315575EC379E776E693CF3EE3C2CE17B373F71E54C9431B346E2291DFA12C96A03C9E61F3812354A66D5262D027AAAAB0055449A0568079B4B24A9C945AF7E309078F9C60F7DEFD0423B9E417D4A749C326941DABA046CA5F5E49331EEBDA0DD5D0051C0ED1588C135239A89654C6EBF360A692E8864ABFBE7D3928CE61C1E79FD7ADB947F78A977570A3A32AE3F7B8D1D2F2507EDCE4959747525D99C61FF0E2F199BCD0B38B30A61A543D23E951125D12534DF5607834091626B6E965DEC78BA43AB19DEEDDBBF1D4D38F726AA776BCF24A7F9ACB7A4E993C4B0280852EC12163C6F1FA8CBA5D555599F7349A44666F9DDDDAA0D8B8CF3DE25853E9048E3045AC30733E5C28D7F58A33F1F0529FEEA81A923E2C235A63F6DF7774CA7EFE069BFA376803C397FC329AB4D6ACDBB0833D7B5332017EA178F789D74A12935C79F1972BB052E00EDEBD9E3B58F7F77C75A1478E2C802EDED44A07C10E8144C39A9A18470FA6E8F7D22846BF3D0B5D0D3278484FEEB8EB520A8A0204C20E679FD78AF32EE8C8B2A52BD9B2711F8EE5C363044809AD7648939D954365558DF4C1A4A461AE0859579295A3606552E2851D8E1DAA012757225A3BF4AC53B0832DC96FD199920E97119428DBF0AC2B491636A6F0828B2838FF42B24EE9487EDB0E94B4E94043796C73FED934BFF06CCEB9F37A9A5D7E2E8D842E35BBEC1C1A9FD789D6E79C4EAB53DA929D9B2B65A238A6655125FDF208F82EBFF65A1AD66BC88EDF36F3FD17DF70E7FDF752D4AA29BB8F1F66FDAE1DACDAF83B27D3315C606F3EB897B892E6B4734F63C3B60DC4D3290E1F3A8EE09682064578431EAACB2A40EAC145228C5D7FFB2D34ECD09AB32EBF84EC9C02829E20A9EA24E79D7D3E8D9AB7C09B9F8BB7B8806C897C8EA8B2850D9B1015E3DB76A89471D3A752D8B0317A289B9F246AB66CDE81660D5B515E5A8E5D6313D6B30878B2D0F410191108F3F24AE451C308872817C1AD546AE015D5B56CDBB987ACAC3CA242693C725CB3064DA9A98E7352809BDBA0011F7EF2295B77ECA05DC78E1C3E729CE77BF6E6A1479F40D17D1C3C7A8C2724CD29153AAD09705C8007824102011F8F3FF2283F2D5BCEAEEDBB44E18EA1AA1E3445C7DD5249A89669787DD0FB620BA5F2BE26EB5E4BD7EE77D2B24D01BA27892929402010C18DD41294D1358F9CAA73F860154BBE5EC699679DC6E5579D25E71D47F39451DC30C8C5979E2BE268ACCE61B82CC5EB3588C56AA9A9A94217DBD5340D534A8ED80AA6D8951B851CCB165B44761B1583B9B31753559146516D29379D4BABB6D91C3C9C66FA8C8F5355197D0E7FA3ED6F02E4D2D2E9C9B4A2BD99CCA8E949933E2263C1638F5D41FDFAD9089BE0EBC53F70707F258A13441321229D4E628928A0A0615BB21852FE5195A0444B85745217016019CF3CDD935DBBF6D1B66D7BDC5B0C1389388A189DD70F19B396488EC60D375E8D4FA2CEA60DBB492614F95CAF9BE08C650A809262000174F1E8292BCAA5579C4E97C76E13233310674CD5C96A2A8EC54439CEA241416B9AB7380D5B0FE389D4A7A0596B0174271A9F71163912E1B29A35A2718736B43BAD03A79ED691D66D5BD0AC4D13DA766A4371EB86343BAD05AD4E6F4D5379AF51D3621A35A94F5141364143413593D42FCCC5ABA93410B09DDAAE238AA571EBB5B711AB4E3173F61C1A356D22603B8FD34FED44FB662DC9F38570BF5870ACB4548EA9C292B1ABE934453905224EA52572A54988672C6A544F8CAA9AFC50989A83470824D3DC280257B3C2420C49339AC2191EFA0000100049444154141593E70D728E0868D75D7A11B7098BB9FDA6EB38EFAC33E8D4F154A9A736A2458756EC3DB28FE62D9BE0600983DA4E8B162D25CDB118376122426EC8F564A1D59A34CD2E22470B9017C8222B10AA8B3E8EA2A1E91EE947946D7F6CA356F405430CD84838683150645DD6ADD9C0B48F3EAEBBCFFBF0C90A56ADDFC84F52BB764B75D512E1EF7FF051AEBDF916CAC5F1965755D3AB771F366FDD862D3DAA1527E1A80AB9E214070F7E8D8F3E9CC3EFBFFE8E822E114FC74C6B753AC9C001A3EBEE98F2183E4C999B5B6EBB82EB6EBC10AFDF241034D0344D84D714BAF4D5EB095059210E56CE1DFAC6DBB8C0EED6AD1B8647C1177050B4B40038CAA68D9B8519664BFBAA5CC74B326EA01291F7641DA2323602E018288AF4461C8FC7AB0B966D2C71DCC1400E27CBE22CFB618D38B2A45CDFE1CE7B6E414AD152275F28543B3AFED0A19987F91B6DEADFA81D8E94562C8C25CC5F172E5CC686DF6B50A4E5871EBC559622453A613363D297A46AFDE2D1927506E08A19B6ADC8003D58A6228BA2B07DDB3E7A3E3F8C4FE7FE40C78EED7973443FBA3F7D37E1B0269EED4B74352206538566A431AD048621A0548342512CBC468478D442D3BD0403616C1124D2E21DE349B99E4FC172AAB9EA9A33B8F6BAB3D094381E55A7F65815155BF77149DB4E5C75DE05DC72FDB5743ABD23CDDAB722AB5E0E058D8B68DEB63145F52314E50709682661C3242F08114F865C61067E3D466EC0A6C0E750287B8944C9028F234B9C22AC3BC4CA8F62550B18A5A4E44FC9225725A89F538F556B7E27AF5E31A79F79064BBFFD96E8A1724A576F2273B08C66DE2C3C47AAF11CAFA558F3B073F51AF2140FF1A3E5743EE752A933A7895A492C9F8D37E215679126B97337ABA6CC62528F3E7C3F791A67B4684AA6BA922C0957BF2EF89C2D8B1652FDC73A1489BE67352AE2BC76E2302206F3BE9A4D49CB4232F10A3295153C2565A6F66DDAE0FE98DF19E79D43C3468D58BD74058ED4A123B526051654EEDAC3C1EDDB89CAF1E2ABC8245398D1145ED129948C42C39C62DAE636E1C41FA52C5BF8037B771F241CC9A12A96222986D1A46D5B4259D944720B58B068093BF61FE2D99E7DB8E4AA6B04CC557591B957DF3E1C39711C5D28B6A6EBD802A1AC9C3CEEB9FF01660A987F5EB986DA6AB1035190278C9BCD8F3FFC5207A854A686F32FECC8A38FDD4126538D7BCB663C1E05B705A1C32EC884D8100E16F2CDD7CB3976B48C4B2FB99CFAF51A1193F159A68EA185F86DF566D6FFBA9354DCCB4B3D8673CFEDCFF3C0DDBDE972DF00FAF418CB5B6FCC62D117AB501D9F0428054DC6E588BD21B9B7A11AA4A53CFAEDA29502D86A82C22A2EBFAA33679D9DC7D1C348C96D6D34937426F337DCD4BF5D5BF3AC8CA50D4DA7F5E8DC399FE3F3C11D775C4928A4A1D88E50A293ECDF139332493169A1212EC01C591C572870C808F0D28C1B37863D7BF6D2B3670FFAF67B9E16AD8B69DEAA1E975D71A1807CB7E432926BA861A12D7EF18E2A2B57AC279D5268DAA8850815EBF879E56F2425124463693C1EE980A2A01B1AAA949F501378BC29BA3C72B3E4D7E7E1335454290BA5CAAA58F6F997348A6493EF0FD2AC5143591C531655C0978A53292595DAB22398B52749D59C407712E40435C21E135D8C26ACDBF805543EC973731431741D42C238FC9223E5F8544E11DAAC2B6952896AC9D5326CDAB6919A4C9CF32EB98863552789A66274EEDC99A64D9A70DB8DB7D2F9EC73D9F0CB1A167DF831D6B193B4CA2FA24D5E114D254A7B4F26D12455499C880AA52E23372B445080AC912257B3B958C079C3D9A7D3243B2873D78874BA8AF6F50AC81147621C3B407AEF3638B29709C306F24ADF6779EFBD37695C3F874652C33DBA79138D45754E1D3C48AB9C6C3A16D7A75383863C72CD35E2587C2C9FF62193070CE1C7399FF2CDEC8F39B67B2F65EE3FB016C8C6483BE4AB7E72C5A99EDAA6238539854C1A3581D5DFAFA2BAB2161C8D4AF76788F71E14472C91D0A18E6AEF3B7C840F3FFE8C37DE1A25FBDBB4EF781A679C7D1E69DB6657E93E5E1D34908C44B79A680CCDD0B144316E2F8CA6E78B7D18306090089F47983E6511B3677D89C7F04B14ADA643C726F4E8F9388E9294B577EA40A4281A628404821E1C612A9AA6934EEA5C72D1B5346E52CCC2459FD1BFDF2059235DD8520EB5558A682F5FA1281A575E75058F3FF1305DBB3D46E3C60D2510C5D824D580B56B57634979D4750C7FD91D99EF349AE81B9A66B0E58F0375CCB2B6264161512EFDFA3F85900B3EFBEC07492D0E0EDE7DECA3ADFC0D37F56FD896E49D1F2C5695D0D25F7E5EC7E64D4765E2E0F5D7FAE0F5E85495C1F0D726E20A2BEE35DDA8A9280A912C2F69AB06453579E6B9C798FDC918CEB9A0391E7F0A14D985EE3DF0C0FD74EAD491E9D33EE2BD773E62F68CE5BC31703AB3A62DE69CB32E119A54CBA8516398317D0EBB761C11F710242EC292ED986802E294E49C8A14EF4DAB967096C55D775F4DA7535A11F105B0A3710E6ED9CE97B366E34BA6F1891ADA24AF80E27016111B015121ADF3F228F27908EB8A00392D11A89A808036280EC8934C12306D0AC571144B7BB9724EAE38AE46E110AD4A8A685092475A9C48ABF3DAA015FBA90EA428536B58BCF63B0252033E527E9CFDE2A6DD52D1F7BFFCC4FABD3BA8DFBC093E8F97E2EC1CC26278798E4281448B7CC955D58335644B3DDD73527237A1A9D9410FF54BB229A9974522768280B083D2E3BBD851B68B8327F7D122E2A78506ED04F0B9E92A9C8A526EBAEA1C1CBD8696E22823E90C4756FECA9DA79F8B2DF9ED868F3F65C5C40FF871EC18D64D99C4AEB99F7086AA717191005BFA73EDE96772CF35D77344E66CCFBA4DFC30FF2BEAEB6142B536DB64DDE7CC9C2D4EF855316A9BA3C7CA382E79733C91819849EDA193E2FC548E1E3A812F122121E3AA9175726F90D9B3FF20DF2FFB4940ECE00F477083DB8A5F56D1E7E57EA8BA4E754D144D3730C4968A25D71EF0EA109E7CF239C68EFE10EC08B693A14DFB06BCD4F709BC810CBAAC950B4497ED99A6852D92722C5E8D0BB47DE2501E7AA83B3B77EC61E4A8817491E8EDFEE6799F5E6FB2F8CB5F796FD4471C3A789CE79EEF2A39FBCD9CD3B9982BAE6BC31B239EE2F385E3EBF609535FE1963B2E40F758722D0F9AFCE795FE79BC1A5555555202FB85B26309C211496DCEED445E3EECDB57C3D429B3CB15233489BFF1A6FE8DDB1366A176ADAA8AEF7DE2C917EA16E3A28BDBD3A65D13FC6298870F94F1D927DF602811A242B35015A2F15A7443911D3A9DD6167F2823204E0825AA06252D0BA720A78A97ED469BB6CD59B76E3D9FCF5F2C94A89A977AF51341AB9CC55F7FC1E9428943A100AF0D19CEDE3D47F179C368AA8138F1BA47CD08E0F5FA480BDD2A2E09F2DA1B2F71FA19CD31F42441518B776DD9C28A253F52DF9F4BB3EC42CE6ED69C0E8539B4CA09D022DB4F7DAF4A7DA1CDD97E0D8FD0A706225CB59732521B29C934C9CFA5715E364DF2F369515C4CC7D62D39B5654B1AE415D0AA65732291105B376FE6C891433490E38F0A702FBFFC5242D2460A87B4EC7EBF5C438EAF3A769C8F264EC0949A71D3AC3011DB245BE629A2EB5C7AC659240E1C27475848D5BEA368491BBFDF27799D17DB4E929317E148CD319CA04A557539BA38942B2565C832BCE48942DCA0610929D562F4FBA339F59476E4693AE69E833C72E1E59C57D880AB5BB4E5E6F6A7707E613DAE6AD29412C95F4F13C0B5177A756AD0CF2542B39BE92A6BE7CFE79C868D681ACA65DBC6AD4C9B36870FE77E414C68A696DF80FCD61D687B7667721BCAFC66E74B7FC2487685E20B10B71422852554271C94400E193D485AF371326EB2BFEC2487C43915356E82160808A86D3E5DF00577DD732FEE171C0C5D43CC054C0FEB576F2751ABE1F58424CA5A64E7787963D8CBD46F1092F9B07023B2232531F7AE31B7566CCB3C6A9A8AA6DBB891392CF3E1FEF4D0E245DF72D55557F1E147D3652E8DBA3BF47E5AB18A0B2FB8944B2FBD5CEC5241D5D242CC6BD03D7114BD12C3574B83C611D2963846C5C2B26D610B368AA24B1E6EB37BE71149977EC610969093AD8BEDDE239FC3471F7E4232AE0FD8BB77A218377FD34DFD9BB6268DED3B31FA78DC54A664EC6CC67DB008CD0383063D8F47ABC6AF597C3D7FA5446E1B1331224D9109F70B9EBD3209486D2F4620E4904C9F940977505505478E54B50CF9453A43DFEA29B5CFD799347514DDBA3FC8578B3EE68FEDAB79B4EB9D3CD7F31189E84F1010008F7D7732BB771CC2B1BDD89626D1DE4F3AE5C171FCB2181E515B6B310215F4E87B27175DD91EDB888AB863B2F58FDD7CFCC16C3C27D33490487846FD5CDAE76A34164ADE520CA5455E98902C5C839C2CD468351EC93FEB85FDD4CB0A902D35DD5C79CC12D07BBD0686A6A3AB3A7E4F98EBAFB8813DBFEE202BA6B17CCEC2BA08A644936862D4C72AAA24DA24A99428B5E5C795AC90FCAF50A2CF850D0A292641B6D4DE0D2323E4D9A4ACAA9C53A5E65CA8FBB1AA4D0C194F756D9203478ECA18753C5911D61EDC434ED346D815495A86EB0B55F450D0A8251129B16D3959CBB4E52B38F5EA6B39BA5B1C8144F7DBDB9E4D494D86D69A9F4632578D920E0D0575DEC32768EAF1D0482260EB5090B345406B2EECA899886E8F773E9FF0E183E48B12DCBBDF606EEBDE8BABBBF5E08C7B1F2574FA85149C7305B9EDCFA1E1E9E771CAC597D3A0D369949C791A8116CD09B56C436EAB53C96FD28994928B925D8C9D5588250CC8C8CBC70A04392045D6B4AE63A9461D98376DDEC6F3CFBDC8B1233524AB61E82BE3F86CD672B454887432C66967B560FCA46184736D5423855704AB94598DAD08F084E939C2CCDC32A7AA82A225C5E17979EFBDA1DC74D34D4C9FFC2523DF9C8866241835B6374F3F7F175E7F5A84AEED7CBDF02732291D431887637BC44635B1C7349613076C34CDC0161B3525DA6B1E958CA418FBF7D4F2F6F0A932EF3A7E8FC32B039F11DB851F96EE64C1FCA5BF79D3E159FC1D3619DADFBED5709EE7BDC365F14D0BBE588A38585AB5CAAEFB7A21C471D5E5179F1F22469E454A228AD713C0CCD812514CE9884D3C1EC7279E5B1510B8794D46CA36860789D0D13A4F1AC90AB17BF776264C982045F5630C1BF10A9D2FEB44384BA3759BA6BCD4BBA7D0F70A268C9B4A3A8580D7C1A5ED8AEA8857B4708BF82EFD7117CBF0C578F6C507B8E6860B8864F949C6E21CD97D8471C3DFA5B2F4284E6525857E830E4D1AD0AAB8901625F568D9B001595E0F0DA45E9CEDF35073FC1815C78F72E2D001A1637B3874783F87C5C80F1E3CC4DEBD073870E00437DD7037A95A879D9BF6480E7C214D4A1A5255594E8950EFFC9C7C0EEC2A252AC059F9F962C242413BE497E08F2608653218A98CA4F7197C8A46BD70362D0B0AF189B8D4A2A4319A6AD48DA74193E6E8A13065527BAE90C853BF69137C1995B6252DB00C2F46FD7A941B0E5FAC5E41C7B3CF205D558D7AF0049D82B9940878832E3BAA8D125620A26814C884E78B9116283AF9F2BA5028519E3C6F969527EC249F731B37E7F16B6EA2C85659F6E5223A9F772E1D4EED48303F87F6E79C4351D3A6F8855DB468773A6D3A9C45BB8EE750DCB42D8D5B75A44DA7B329286E424E6E31EDDA76A2A85E439A376F4FCB96A7D2BEFD59E4E635C4EFCFA15E61630A24728743F97804483F2E5DCB43F73CC54B6F208AE300001000494441543D078BC8F4A308A82A5EAF8F8E9D9AF3E24B8F8A566063784D6C01EDC99327C9CDCD43D30C34D91DA1F086CC83A26875F6150878108184471EBD4F44B187D82C6CA94F9F3EEC3FB08F4B2E3D9F8993C7905F1066CAD4898C7E773CA57B8FA320E7381A9AA6110E65615B86D897435A521357B83585FA39F8F876F13ACAA59EADA870F639A77061E7F61C3C9862E86BEF887D875FDD747C644C9EFCCDFFE4727FF336D9BA757C54F3FADF3870A8CCECD37728328FDC75DF7584F355519B2D12319B859F2F27A8E711ABA92514F4FEA5138E075DC9C54C05D094BF005CD56C74433E76BC986983255FAF60C8A0B7C53B57D3A861131A36CE9545B448A6AA9169A545CBC6A24C5FC31F9BB6B371C3260C8F89A354A3E8D5E89E34AE674EC44D01B5435676804030C5030F5DCF39E7B627120E609B36C70F57326ED40724AA2DA1A71E82DE20018F0F55226856C04FB386F5C911EA17F1CBFB7E3F5EAF57FAA849276D69DFC41430C5E2494E9C8C725C04AA3D872AB9E0B2EBA99048D74014DB433565F8EA05697B5A2B9AD6AFC72E29A7ACFC72314D04D4210156AA3A812E34D5A38451E23A7EA192A10458472B308F979338514671FD425CA395F040C6B4D07272D0F3652E8A8AD82FA5A823BB4AB9F8C28BC869D68095FBFFE09569EFD0FEC20ED4966E27F6EB1A1EECD09EF6883D5755891055C6A16347A84EC7499221929D4583C27A342F6C8812CD90E7CB263B94278ED721E0CF22A865D334BB31F78858D4B97109E95D1BE854E4A5A38CA951B646FB26F568DDA4318DEA35A071510B8A420DC9358A28F0D5235BCFA6414E11A74AFAD1AC41118D72F3290C6413514384C9A259412B5A96B4A3285242BB66A77245E71B642E72D0C817079990D46A07AA1140F729B4EFD494BEAF7625AF48C5E3B5EB409649DB6467D527560BA98486A606247858D2771B45C0A81224937188883693B1CBB8FA868EF4EAF33827A442F06ABF77D9B461174545F9F47BF5491EEC7223BFAFDB40EF5E03D9B3FB00A638C768AD8595F1490A1910BB2820E00D51256533F073607F350BBFF845AE1911C70AAFBCD1135D87654B56133B698EDE7968D2D7FC9D36F5EFD4AE4CFAA44F4CF41F36FCBE8B1F7F3C80A460428D5F41F33BD48AF7FF72FEF712C9D2E26DFDE2D5D2B8D1D7F57686EE9789B671B070374B3C5D22EEA0221E72D26CA64D9D219EAE1337DD7C35DB776CE1C30F674B9D2E8EA2A818BA572294CA85175C4C56245F3CE1512C3B53B7BB00B64441310C3FA1500445917E442B711D455E7E883E2F3FCD8D375D2400AFC1EF5339B8FF30BD9E7F856F16FE4CAA06A434894731F000098996BA0279913075065FDC906692FB366D508FA62505342AC9978892437E7618F15C640773B8E9BA5B69D3FA14A1582BA81581CDE3D1F97DF52A16CFFC08E34425AD23D914693A399A81CF41C069131521C872AF29C618965C3264EB046C8D8240165A46A1AABC46DACEA252E6B34A3359BB77271E612CEE6D8F59E16CCA2BAB58B46E151FFFF42DE75D73099565C70857D47267A7B32814BAD2401C979548E0462CF15118C1008AD7C0130EA27B3D98324791EC1C12A934DE4090E2E20614E79748BE9D834728B83F09379E7136BB962DC73C7C14BF30822CD52220CED727B968C8A7931B09D681FAE2B3CEE1AA0B2EE0CC96AD68515048AB7A4534CACAE1F496ADC952758A83D9946415D0A4A098D3DB9CCE35175FC71517DEC0591D2FE1B69B1EA649C35364E6FDC4858DA886CD9917B4A367BF6EE4E4EBE2385D279E221EAF41D73539CE161B4A1194B28FCBFAD6AFDBC9F12329EC4C08438BC81A5B54551FC74DE34211954EA7B765F4E851B8BFCDF5E69B6FB37AF55A4261833BEEBA9681835EA69138AB01035E119B3E4C241221290227D8A43349A9A0407E4EB1085B19FAF71B29EBE61147A3D3ABDFB3447261EFEE1453267D7C345A9B19211DFBBBFDFDDD80ECF6D8B495C76D27B0FBED77DEC7BD1BE9CCF39B73F3AD5709781CAACB4C06F71B25F3E1938949D7014BD32D92E9CA3AEFEADEE0AE1B8877CB42717218D0EF6D16494DF28AAB2EE0C5DE8FF0C8133770F1A5A7B3F8AB157CF9D9CF1249BD20C5796C3FEE4F8D9697D5D0B8610B54C587FB9EEAC8AC5A5975742821065777BB9D186B4672204C4DAE5FC3FD0F5ECACBAF3C806654A3293AA99887B75F9FC1B081530538E0D5401575D4AF67C8F64BBB02B490629063782912432F0AF9A89FE5913AAA87A6057E9A168569266AB24BCBB3349DBBAEBD9183DBF7707CEF613C199D558B7FA0B527C0B9F985B4F078A9EFD8E40A05D648E18A52C7A58415F7689C482548244D3401B24FC6571C69C089D22A5215164D1B3546F3691C4857F1ED1FABEB80A8292A250D1BB17EC776C6CC9F4DBD8EED293F56817622C61D1D2E24248FD527CBD97FFC088EA6A30ADB8827331C3B51CE9E4387382AB4BF424A6A15768A6AD5C49B974554A2752A95C21607E0C413D2170B2363D2305844A7FA6DA9EFC9A5497631114F1033992014D271D41A59CB28D9591922BE2825392AA7342EA43860A0D7D690874E524A6C610BFCE229AB0EED454BD4E2C4E2C4CB93D8312F5BD61D60C957AB0488D50240876096CEC5579DCE73BD1F22BB40C1E3973551C1214D30E441D5D364A40AE20BA605F427D9B7E7086F0D9DC4C07E13459B717035139F4FC7A5E1A61D239DB2088BE32A2AF63270C8F3D4AF5F24959637D9B26D3B897494662D0B25CF7D9641835FA641C34292C2FC8261155BA9123B49924A248955237D5C4FE509B17A7164F51A84B9E5CE7351C45E860E194D5585D367E7C99987E5D3BFDB9F4CC1DFAD6D5169A71D3C5E9518BC7DD7FECCD8719FD65DE8F127EEA77EBD1CE2B5298E89D8B270C10F6485EBC94AE8B851D32183A2665035BBEE757979255D9F7C96BD7BF6F1F8E35DB8F7FE9BF1873284B31D6EBF5368971AE6F34F7F64DEDC252C5EB85C94C14F59B46809175E78A1E45E2D492775AC745800982DDE33888A1F9F378C6118A8AA2A7D5231243AEA9E3439F91AE7776E43AF97BAD0B0513E9AA2A02B01BEFF6615CF751FC696F507C9C4553C6A406A8DB5F80C8F44DC8CEC69A1DD26BAD43C0DA1B91E5131C58EC90FEA34AD974D8E84D8B33AB6E1F20B2FA059FD46E479F3D8F9FB015A373E8DF26351492D72097AFC75D1DEEB3838120193C9387221DC9A735C4A67026D2AAA2B3879EC387E713246D4225F8FF0C79A8D4445578834AE4FA451FD3AC33A293962A5680B9FFEF00D675D7AB18C1B8215291EBFF4564AB410F5430575A0403C65341A236078C997C8EBEE7959D9047C7E716CAA002181FBC5FAC3656554C61254C4A21CA9A9C2F47B09D52FA0B04963AA1251B2F273F1883370F784087541AF873C6106419F8E4FCBE064AA50D355929B1F26537D8C5C8F43834890429F974271804DF28BC895E72D4B8AC90B4670621699182C5EB094EFBEF959D6C087D7EBC5A5C30F3E7C1BDD9FBF9F489E85AD56D769278AEAD4ADA5AB6C27E2195CE75D53959271E4090B3A95B7478EC7D0C2BCF8427F967E2734376AA2A95E74CD230EC01686544528A29027CEB767AF6728906AC5E449D3EA3E7723B36E587438A51D9AAEA0EB2A31296305646D5322767A8C30EB7FDB2DD598EF31532AF58A238C1EFF3A9A06DF7CBD8AF5EB772CDC78E0FD59FC9D37D792FFAE97387172DA87BA27B2F0D379DFB1737B8D0044E39D770612F01BA4E236733E5A2835E70398692F99B452B7609600425114013258A64320E8E1D9171F957CE67C720B3431AE2AD9A3B8C6AE695E22A1FACC9ABE8889133EE1E3B9F3717F63EAA9EE8F61590EEB7F3DC8EC99DFF1E18C2FA404B44FAEA14BCEE4505B9394C9D66471C48788E38826AB880B1BF0856D2EBCAC232FF67C90EC1C5BD8409268558CB52B77D2E78591ECDE528D9DD0F1E96169DF92F36D447E462C1F052F8EED13C315805B1A86022A7122111B831AF93449AFA75F60EF1F87252A9B14E69FC6A9D7DEC3A69A04E9DC426A1C15C754F1A93A1189D01EC5C191BE192115AFE49E7892E84692886AD33A924303CDCF897D87716BA5FB8E1CC314C7E45334A9A56FE3A75D1BA9DFA915B9395944A406FDD86957D02A1DC4155C8DAC2C1A366F2D94542122C2625E2844965C4FE04BB666101251275BD84DB6E3216204640C8630048D0A19A15D90C721CDE6D71347D820A03CA8C5D86F5550E3B33811AB44D15402BA8F68591559860F9F94C05CB6D2B14533716A790404D8F9110FF573FD04BD368DF2732011A751413D99579B78654AE62AC8A205DFB36FF7117C72FD686D35EEAD93CFF5E8C2EDF75C41309291CAC3490482181E593F717EC98485A68404F4B96412111235B9FCB0640B1BD7EF264BC63BE4B5FEE4C85C8C1E3585AFBFFA158D3CE2E2303C1E95B0F427998A114B54D0B845B6889F9D45A82CE5C8E19342D753F8FD7E52C2463401BF9826862EAF93167E5F36E56519DE1F379B74344D76C4CBCD774A0069E5E5C8BE386F0E1A6DA278DFE01FB0A9FF806B60AA9E178E1F8F95F67F79A8082B16EDDAD6E38EDBAEC7FDD180F21349264D984F32E6C5360504B68126EECCCCD81812358B25E71C3A7C00E79E7F0A8E12C511FAA92A3AAAE2C52DEC9B520279B26B17468E7C4B22F6A30C193284C18307B360C1E73CFDF4D30C7865205F7EB190F99F7D5C77C7D86B83DEE1C0BE6A7284062625DF921A06D164B92C76888008598E3002D703B7EBD48071EFBFC699E7B4225B8C2E2339E1D103511E7FB89794173E469827083D76D0C5A0C498540D4533A45F3A8AA2E24EAC8A0051F228CDB170AC143E4DA3439B767479F051AEBCE41A016900275280AF510B361C2DC7CACEC70A87211022A58011146317E34B9809CA2A8F114F4ADAA19998B51514191AE144861CCB4FF45094025F2EADA4CC74E8C041611C1E3A5F702E6D9A34A47AEB6E3A4AEE19DF758068E9E1BA7EA533168E38C8DC6098A0DF87CF67E031D4BA3D1291F7A40FC19C1C8285F5D1720B088A2AEE6DDA9AC3868FE19F7DCE136FBFC36251E5BFD8BD83693FAF60C2A2AFD87AE23055A938B69586780D4DF2B22809F8241FCEA5515E0EF9C1000DF3F339E7B48E9CDAA10D1129D5E564CB3805C4914098A3FBCBC41F06D9FEC77E167FB9549C6712459C806DD5D2E9F456BC31B437975E7E26AA1A2795A9C1F028B811D2B23268AA81D71B4402248998CA98D153E9F25077860F1BC5CB2FBFCCB3CF3DC9C6CD3F3370F04B5C71E5C54C993C935123670853CB12C7AEE282D4B155B1897C12A2191416E663E87ECA4E54A38B5A655926AAA2CBB10EAEB3509C208E38EC688DCDB4C9F339289509D7D1B46E538FFBEEBB4558208C787DAC4C83FED2A6D209ABF9076CEA3FE01AE2DDDE3BA0A8E157F7ED3E9618FBEE54BC1EE8F6F4CD34695680E284D8BEA99CB9B3BE134F9C0FB65F228C86AAEA98665240122318B6B09C4AFC0115D3D2B1AD2C392E8FE5CB7F43D513346B15A4EDA9595C7FF339948812FAFAEBC359B2E45BDAB469C1FB93873377FE7BCCF8E81D1E7FF27E89FEA54C1C3F8F9365C93A0330ED1A0211075344B1583C85AA7971141B4BA926B7BE22B5E687B8E1B6CE84A53EECE01143F131FBC3EFB9E3E63EFCBEF608B6A9A32A7E3447C7910557A4C7969992FE5942E774199F4A5AE89E2DE2544C1C47794519B7DE79BD78FD0B292CCE212D2A5376FD26041A37E5B71327D816AB65AF38A76AAF9784EC31DB12F6216D8851CDB70000100049444154E9626892CBD5CBCFA628E2C73C790245D28E0E91266457EAE4546934D4B339E7ACB3B9EBCE5B0946A354FEF21BE7784264BB4AB7883BBB8FED61D7DE6D1C3B584AE2589950D818A693A64C54F413D527C82816F20EFB6B2AD828FDFCAE742FDF8988B5269664F4B29FF8EAC051EA5D7B2BB70F7B1BCFC597A25F70098DAEBF836B9E7A818450E2989D2147728A06D9060D7C16A7D4CFA6A950EC888C21A440D0F05053594B5CB48594E370E8C431199B4D5CD28444D460F9D24DAC5BB34F8E7170E473C39BE6E22B3B3164E83352DE6A2000AE94F76D01994F0015F88B9D88434FA7FF023433E3F0C9C75FB0E49B1FB8F4B20B193D66188386BC4493E6F944845DE5D7B7E9FAF42DA2D35C21E9D23A860FF950D4EA14AA1A0622C4638630431FDF7FBB0A4DF5D1A85123F9CC41D5C0B2DCEB86C00C89EBCE2115F5F1E3B7EB58B2E827745DA5B0010C1DD983EC00FCB070133F7DBB75594429FC401AFE87FCA9FF90ABC845F61D7E7F96ED78662F9622FBF21F761188505703CE13CFED0895FBFCD3EF58B97C136646660D4568B5896E28382262D84E0A8F57C1124351641A3525C886DF774A89691B575FDB99AC3C078F2FC5FE03BB19346810BB76EDE2C9AE8F8848F1A25079F1AEDE0C11A1A637DC78254F3CF1181B366C66CB1FBBB14CF12802CE686D521C0468BA0F55D5B1843F693AA846862C1168EEBEEF1A5E1EF8342D5A15A189629A493B949727E8DEB51F7D5E1C49AC024913C049EB75E0F54B7DD3963632A90C1EA1E07E8996998C415C5209C31FA2361165C7816DEC2ADD4AE981FD1CAFA826AA1B64B5698D2222557530C4A1B4C521E9574208B9EECF46F3844848242DAFAAE244F971A18F518A24A2C6771FE6E4BA1DECFF7E0D3B972CE774A1A8BB7F5C0E12992F6AD494BC58827AD2B64F8C2D83E5CE268A50C584022724B7DE75FC384762511020EE95B256C21FE4B00DC70201961D3BC6E2D20354892ADFB9CB935CDAA51BF9A79E4BB937C23E11088F6A3EF64AA9AC569C184680A02F4861284CD3BC5C0ABC3281B595E8E9044E22C9C13D07D827FBF16395ACFF7D33BB77ED13B0F8F1FB72D8B1AB5452A2CFD9B17B1F1E8F07474F4BBEEA91D252775EE8F5101E7F1CD45ABC5E075B1C8F8A468DA43B7E4F1845D1E41C9FCC6D8A7DFB0ED6B1AFDB6EBB856EDD1FA179CB7A9C754E5B7ABED48D8B2E3E0F5DD7EAD6F691471EA35FBF57D8BE7D27AF0D7E8B653FAC219334C4E986F86CDE77FCBA76139D3B9F476E5E808CB021F7DB7A1E8F21913B412693C14CABE26C60E6B40584FC016CE23CF8D8CD1496E8ECDC16E78D01E3CD58ADF6D2AA43A312FC8336F51F749DBACB04F295A76AA2DE6F5E1D348A23C76B38FDDC088F75BD8544EA04B6AD326DCA279C947A9E6D2AB8404AA545C114CF8C2C9C6DDB288A220B61D6D19F6F97FC200BEBE5E24BCFC476E2F25E8A799F2CA0BCAC82EE4F3FCE0D375F845B3FD60CF1D632CA9428BFBAC7E2D22B4E13E66AB1F2A735D26A1E8A554824DC948C65087075D2124D2DC79436555252937414474094E6DC8B9AD167E0C3A298B643F3C7A811E377ACA078DE2D3C715F5F967EB54EC42E8857A5A995128F8E0F1C1F555526272B4DFCC16C745F3ED592CB21024FEBD33BD0F2D45614E68569D2B821E1E27AE8F58AA0B884DCF61DC96ED981A89EC5C9A84A20BB1181AC86240991D4C5E58722C4DDE8595349A7060D79E4A2CBB8AA494B5A261D568F7A9F331D3F97D46F448EE475463249B2A686786D9CB09C97535402797954E544709A37C7DBAC955CB729516F0E392D4FA34A9C8ED9A0395357FD4AF1D5D771EBC041E49FDB9984A40051C4B0A59EAF2921901CDA507CF8753F7EC547961EA45941094DF2EA93EB0DE3530DC2026C4D8069C9DAB9A2594D755C68A789627B28CA6DC4E60D7B64CD3FE6EBAF97A30BF0755F928C7A9C33CF6F44AF571EE4DC0B9B12CA4ACBFCC730ED5A1C84E9489AA2CACA057D59A4244FB56D13D736BC46849D3BF6A11B2A975D7E81ACB183A3D6A2E851B273FC549CAC65E3EFFBD9BCFE24BB779CA0DD29C5F4E9FF285E9FCE5B6FBECB73CFBE44F76E3D9939631E179CDF99BBEEBD46DC5E058A6A1308F880841C9BC11B4871F4F87E5E79F92D12B50EA619A54B979BB8F5DEABC576E09D61D365FD3D4FEC8D4FFD4D4EFA87FD8989FFC3AEC5BA7513334ED2BEEBE889F8BAF7C64E40AA0CDC73FF05DC71F75512096D8E1D2BA76F9FC1D4569BF87DD9287865D7D1C428E2F1A42C9825139B110F9860D31FBFD3BC45539A356F8CA669B8A2C68F4B5773ED755772E9E5E7C83131BC7E07457104FC167E8934AE377594346E992226910ADBCBEFBFED61CD2F3BC034B033B64C868D2ED1CBE3F1E1AA9AB6803A10D2489965D46FECE1A5971F61C43B2F4BDB199299180989B2074A2B19386024B7DDFC1CBBB697E1F766934878D8BBBB829D3B8FF1FB86BDAC5CBD9B1D7B8E612A41A21983EA944130A7016D4E399DD61D3AD2B2D399B438ED3C729BB4271D2C44CD6F805F72670490DFFDB183D5078EE2E4D7E3582AC3EEA327484974F6AA2AF1B263C40E1EA483E49F9D72F3B8B0A409A744F2C8B5343242633DAA878C187E2D3AC9483647548D9F0F1CE2A3D5AB99F1D3CFCCFB6D23CBF61FE380E62756D480D5C72B98BD722D67DF7A0FE156ED29570CB60B853F1C4D5029D12826BB69A5F1EB0AF5C419D40B8668EEDEBE995F4451281B9F005C1347AC38AA3847879A9A5AB20BF269D0A8096DDBB4A1439B6652573E8529E33FE673A934B8E0333C8AE8142704CCB512851F65C090C739E58CFAD85A25D1F8090C0F208E4BD3547C3E1F6E4EEBFE46962CB2ACED5FD657511DB2B3B3C5464CDC4D557C284E805442E5D0814A89BC23E9D9A31F83070D15ADA42733664EA6A338D2B7460CA5EFCBBDF0F9A50FF132BA3DF5302FBCD895A2FA11748F29C1C2A88BC271298BA5D349E2B11433A77F2201A39674CAA6759B263CD5BD8B7B49060E7A5FEC72EFC4AD5563A6D7BDF10FFC9FFA0FBC56DDA576944FAD8D67B4C756FCB461F78733BFC2F042EF971FA551D36CD2E9B84C7A05D3262DE0E4310BAF5A8823A282A61944222134DDC272A2B27ED13A99FF8C333B604B8EE946C6F91F2FA341715BEE7FF0767CC1942C761C4B041DC751C0D1E5B942C09F250B91A6B2B29A264D4B7055EFF91F2F6681D0299F9E8538777455936BCA75326939CF425555F1BA69D299289A9E266595D1FA943C667D32825BEFBE104F0862726C46A2EF8EDD953CF2D8ABBCD8630A9FCFFF9DEADA30272577ADA8B6D92962CED73FAC66FA478B98FBE90A96AED8CBFA2D15EC2F4B722CE6A0068A08E636A3B84927B2EAB5462B6C4C6D563EC9C68D089D7D2665A216FF5A51C9310164A85E83BA3B8ADC10904EC648C52BA93E7C006F324D9658BD2E20321326C5C5CDC8296C44418B0E54E7E6B3B0743FB3366E644D34C689482E27B30BA82828E6B7448629BF6FE0B5458BF8A5A69A7AE75E484484B32A51750F1D3C210A7F14A4569D20218CA20CCBAA21D76753E283629F437D8F428EEAE0334DDC3A734C5840CA5648CADCEB42D9A3291B59424A4B6B78EB8DB9A22F7463C3AA4398F1005EA1FD1E9FC98DB79E2F659B7E9C7F711374DF4989A4D5B802922FE02763DA28E2CC63F114B605814048D6451790F931C4800CC3C0ADEF366D568FFAF5EB337EEC0CBEFBFA7751BED73374D06CBA3FF13AAB7FDECAC5175FCC030FDFC415579FCB77DFAE60CAA4D9985682CE179FCA7BE3073275E630EEB8B733524090EBD9B2FEAA5C2F432C5A438E887FC81ACF960AC8DA5FF6109340D0B45903060FE94F561EA290EFE6DB6FD67D154D27FBF19FB0A9FF09D7E4F089A91B6B2BB41E1327CC3BB6FA975D1235E18349EFD2BA6D0334D5E0C7A5BF3167D6121251AF78551F3592875952963133E02E5A5864FE2E8FDECEED775E83E3389822246DDFBA8F73CE390F8FCF22962893A86BA00A0811D8CB21A84A809AAA0C5F2C582814338B33CE38833D7BF648BEB691F66DDB639919344DC11142E59E9392DCCE344DE99B225E1E71241131A824A18826D1382D29654A8493BB786FC2104E3D4300D8301F4D77706C8D1F96FECCA811131931F47DA18FFB3871244E4156092D1AB5C31061C54C6842776D0E1D2CA354A2EB3E119EF68B42BAFF5815A61A22AFB829B90D9BE22B2A86FC02B4468DD11B36239A5D48A9E4A6A5126D6BC2B9781B374529C8C50E05503D5EC2C12C01468863C7ABA8C5C3FE4486A3BA8F2552835FB46B0F7BD0B04B1A13CFCE2721E7DBF98554FB02D4868238C5F5B1EB15129752D4FEEA6A36EFDE4365752D05C202BC1E8FCC8323F3E6A77993FAB4695A9FE68511DC2F749464FB2892DDAF414C9C802D8293AE06F1FBB2C4990639B82FC6CEAD65BC31681A0FDDD74DEAFCF324C259A83257F9F5C3346B5348CFDE8FF0FC8B8FD0B4793EBA27836ED83842A163B1983C026E9457FD04FCD9022C8398947A54C52011CFC8DA3B72808DD7078D9B16F2F4B38F138D55F2D9679F3167F6C71C3E7494060D1AF0CEA83779E5D59EDC7DEF4D3CF5D413DC7F5F17562C5F2D6B9A20634531BCB65CDB12DF58294EBB5ADA34E5DA0EEEBF1E5190DF902307E37CFDD56AC9A19712AD4D51AF7E0EFD07F6A26DFB7CD6ADAD1087317A4BBCD67E69FBE17127E5E47FF89FFA0FBFE25F2FB8F7F8470B6B8F4706767BE4ADF4C71FFD446191CAB80FDE10BBCD219584AF16FC4CFFBE2365A10C22E17CAC8C0FDB0CA129D9024A0F2DDAD407A3468065E0FE86522A1D95C574C493267169524AA27B3A93A87B6E5A29DCB2C4CA15EBA548FF3D575D7D05CD9AB666C992EF2829C9E1A69B2F9505AB122067B0A5AEE4F36AF8C4787D1EAF001C794F917EA8780C3F555555720D5B8CCD127A5B4683C62A63C7F766F85B4F3368D0938403724D258E9649B263FD1F7C32E913668E9EC9949153D8B5763BCD728AE8D0A8014D4548B9E0F476346CDA80507E0E86884B86D0D48450D72A899829CBA665DB763492DCB7718B76E434684DC38E9D697BDD9D784E3B9F3518FC501B6355B49A5205F6C5D29C4C40C609A287EAB1AD26C1E27DA58CFD75156B31B1DBB4C42CAC4FC6172290934F5EC386185911A1F761425921749F4E7E611E3E9F979CBC6CFC92177ABD067EC3A09E50F616C5C5B46E509FC639D9646B16F95E85C2804E28AC48F44C913263121553E4E58451258F5EF1FD3E5EEC368247EF7A8547EFECC7977357A2DB4102611F19FD24F775BF92B7DE7F9E311FF4E4C28B5B08686A4948AE65A86111F2BCB2CE11BC46B6CCBF86224E291957A8AECC70F06025BFAEDD2AC2D67154CD87AAAA20CE3A9D89819AA05D87064C98F41AEE37E5468FEFC7D8892F33E6FD3E9C764EA1F4F138969D44D77D74BEF072616635949D2CC3E333049C095CA5DAEF0BE3465B8FE4EC9AA649FB1EAA2B1CA64CF88EF7DEFE5C028B9F068D0A98F1E1684E3B239F152B8EF3D413AF646ACBD27DF61D992A399A74E73FE14FFD4FB8E6FF7DC95D95E3263A56D6B84F677FC3F2659B296E1061FE8289346E524C3A6EB173CB41C68F9A466DA58D46105DF30BC86D593687605845D1E2C41395E4E486C8CEF54B7EB29E54CAC44C1B32E1017C9E1CC9B76D143BCCA2AF7E60DCD8899C75F6A9DC77DF5D54574559B9629580FA520C3D4D38E24393786CDB0286B42206E4C1CC182046E9F765118B2670D5ECECEC086EAE64D7E5CEAA78F228294A0440040000100049444154EBB0502F8773CF6BCBDC791379F4893BA857129008E648348F0BF5ADE5C8BE237CFBC5B74C7CE77D562D598175328E27E55022D1B14583C6341591AB382B876CAF9FFAD93904340F1E893AE16036E1701E858D5B1090687A42F391913CB8C9E5D7D2F49A9BF0773C9383DE303552FF88C9FB3B25626FAC49F1DBF16A764BFBFE36A7A0366A22E7362322E7470AEAA37882D88A97B444CF9405E85E748F0F4BAA0749A1B169D96DCB413A2FB9E0618212ED4AF24314453C14853D349239689C9D4BAE47C6A8485B51155D9C6CAC4265CECC9FB9FBB61744CD7F8D5F576DA1AA3251E70815DB213B27C8ADB75FC5EC791F70F33D17925FA290A15CAE9D2463C6894422E2504D3CD297542A23E05670440455A5BC77E460942103DFE599A77BF0DA6B6F8838F52223478C92FE55E16E7E7F50D6C7C41127AA7BD204420E85F5C2A85A06C3038AE248BB1E7C32576ED5E1D379F30909ED6F5CD288A8D8422010923E98C4240084C41945853A9BA6F806CBC7C2CF7F60E50F1BF0E8117C7E83DE7D9EA7414395DD7BABE9DDFB557102F6539B0F4F5CC47FE2A6FE275EBBEED23B4FBCFDE2C1D2B2E9AF0D1ACBB6AD55847360C8B01E685A12092FFCB4643DDF7EBE0A2B654B241694A98E2C58864C26258B64E317210A3D81FB5BDA5BB66C61DCE839C46BC238662E6632874CB41E6FBE3683B91F2EA0658BA652967A40DACEF0DD372B88840AB8F1E6AB241A59C424D7D43D2174358B64CC4765198C183685682508CBC6A37B44DC708D3285C7D08421485FC4386D2589E9C4F085040C7E154BAFE5E6FB2E63F898DE3CDDE76E728A3368FE5A3192280868D235163F7FFB1BF3A62C66CEB879EC59B589FA02D853B2F3682D86DCC8EFA355613DCE68D1968240160D24876DD2A405ED4E3F8D7AAD5B50D0BA351901BC192EC4CC29A6C1B957D1F1EE47A877F31DD89D2F63B3D0E5138D9B932565A226A77526AB48001C291630E688A3F293C683271001799527ECC06B44F07873641E0BF0F87328ACDF4C409027EF05C5810469DCA080C25C0F3E97FD78E3788911C0967C58255791F3A2596C5B7198FE4FBE4DCFC786F3D6C019946EABC64CA972094B805A892F27CEDD8F5DC9A8090378E0911B09852D427E87943861C39039736C145527237578CDE390B66AD10D0BCB4EC85A191C3D5CC3D02193D8BEA59C3BEEB8A38E263FF8E083AC5CB99A850BBF1687AB625B1A0A3A2E25CF48E5C1238CCA9494ABA2CC64E49BD3484643D8996CAA4E9ACC9DFD393FAD5C46C7F6ADF1983AD99E30F1782DAA4FA6C5AF10973ABEE10D62260DBEFEFC17E64C5D20F69492BEC41839EA552EBEACB9D077183EFC3DCAABA283B61DFA608A9CF99FFAA7FEA75EFDAF17F7E9C9674E5698DFB91E375A0B679C5E8F77DF7B8370964E55550D33A6CFE5B34FBE9585D7F079FCB80287A268022C93EAEA6A745DE5C69BAEE2E65BAE63E9F72BE8FA440F06BDFA26BD5E1C4097879F60FDFAF55C79F585BC3AA827F9056162F11AD6ACFD99D3CFE8281452C3C1C4270B77E2582DC998A7EE5FA470CFDDB1BD94891FCCE2E53E83A8AC88C931E2B5255A9B1908F82375C2994BC774DD4B2C111515BB56B09AC0566244F2142EBABC23EE17DE070C798EABAE3D5B0CD8160754834FD7119585E3A54759B66029237A0D61E2EBEFB275D96FD827A2F8A236A18C87C602409F189327A9619806055945B46CD69AB33A9DCBD9B29F7ECA05346D7506F55B9C4EB8D92938458DB1EB3783A2A66417B7A6B07E2B142784E684F12A59843CD96405F3C9120796EBCF27DB9B4BFD9C120AC24514E534A224BF39C5F94D282E684A132941B569DA864EED3AD246D84049961CE72B24D7A84FAA1C7E14E73AB4EF681EBAE529C60C9BC4FE1D47283F5C41C0E32514F40A08E39C7E662B9EEBF93053668EE491276FC21B8AA37B63787C1992C96AC2929B9B12FD3352E6F37ABDC2A6C4295A49340D01B625EB6C60666C66CE982DF35FCB4B2FF5E4A187EF15FADC94DBEEB89EF7DF1FCBA38F3C0E8E812A0CC31146E10258D31C7443565500FDC7E64D7CFFDD0F3CF4E0133CFBF44B747FAA075F7DF515250DB3459D9673155BFA237D0EFB70053353522255D589D52AC228F6307DCA026AAA5312D56DBA76BD9F8B2F6984A4EE625BEFF0F32F1BDFCFAB1F1ACA3FC1A6FE13F4814DC767C562B6E7EE2D7F1CF8F1A9475FC749C3391734E5F1676E2350A892561C264FFA8C5F7EDC8999D4C9A44CC9A7201CAC474E5603B0751435CD435D6EC7FD964ABD7A05ACFF7D23878FECA7D3198D98317B388F3F752312F4844EC6D8B37707A507B670E6D9EDD074904080A68650EC2C268C9DC39BC3C65022F9E0F0E1AF53BAEF30870E54E0587E7124BA3C86D1942C115AD26288F9D29F08865A200AAA9740D0900557A52F16B693403332B837159C77417B7AF5BB9711A39FE7EEFB2F231049124D1C1240195222CA609E5039B9B38A65F3563071E81446F619C52763E77262F351F6AFDEC9EACF7F64D1E44FF865FE1276FEF81B353B0EA289D3C9CD18D4F71690ADE6E04DF8A93E1CA3E2401507B71FE1A0006BCF964398518D7845862A896AD11329A8D5F0DB11F2BC4514FA8AF0677C18522AD3A33E32653615FB6A481C8D9325B976A39C86E8E2D82AF6A658F1D556DE7A790E8FDC3C80C7EF7C8309C3BF64F5F7BBA991FCD1B2206D56939D67E2099CE4B4B38B9833EF3DC9537B71F575E75158DF47227D549CDC49746F828C1915279814902AE89A1FBF3F8CA22832771A1E89A4E9741A474443B74E9C4C66D8B6FD0FCE3AAFB9D4959B63C8F9EEBF55EC3ED62B8EF097637571EAB6B4676349677401713C29B9AF3FCEA5579CCAB499A3A9573F0FF7DF9B724B9037DF7A0D23DFED43202F49C69BA42A5D5B07E28057C163A7091160E7FA32DE78752215550A81AC3CEE7FF80EBA3D739D3862183E7432AB56FEF185E60BBFBC6EDDC40CFF049BFA1FEBC3DFFEAC030726545A96F6D0964DFB7FEDF9FC24BC01B8F7E16B78F2E907495AD5787C21DE7B6F2A9FCEF906CDCE16AA98474CD4CB687512DD8D704A4616D9E4DC0B3AF2FAD0FECCF9783A333FFC80BEFDBB0BA062A87A02E4184DF5B2F2A7D5B46DD742F2E5D3B04C954C5A67D1C26FE9DBB75FDDAF453CFEF8E3BCD4EB65DC6F51559CACE2D9677A928C1B3CD6A527DF2F592DC753774D4B161D54928934969512034D600A2D734426370C8F1C67E13206576031BC199A348FF0E45377307DD648DE7CBB17D7DD78261DDA1693E5B351AD189A9540492440CA2C87B7EF67EA3B1359FAD9F76CFD652BC7B61EE1D0C6FDFCFACD2FAC9072D98AF9DFF3EBE29FD9B76E177B7FDFC5BE4D7BD9BB7E37C7761FE3E8AEA31CDC7194BD9BF77160DB216A8ED462C7543C691F8E8846990A136A558C94173DE941911C578929680903A7CAE2F08EC37CF7E9B7BC3BF85D7A3CDA931E8FBFC4E8D7C7F3DBF28D24AA4C3CC20E744BC7ABEA127D0D611ABA44C8ABA48CD88DB1EF0F61D0EB2F10C9818C5585D76F53537B521C5B4A8EF3614B8DCFF068A229C8013277998C45226E9216075D5BE570687F353595AA38C81C74A510BF371B777D4D3389C7AB53531303DB278EC066AF8CF5BB25BFE0DE48F4FDB7B22E529B4FA7146A6BE384427E5053D8920AB8B9F2DBA35E67CAB4714C9A3C96C79F78008FCF41354C6CD9B580822391594A06E8A9084BBFFA9577DE9C8CAE66891D1ADC70CBD5B83FD017974B0F7B632E5F2FFAE9375B09F5282D9D5EC53FC9A6FE93F4A3AE1BBB0F4F3EA4E2BD73C5CFEB370C7DED13E25178B4EBCDDC70DB2568BE34E5159592DFFC2891798F289BBA2CB42E51D0433A2333ACA425674E914C9FC08D78911C5316AA064FC014A30A08D02C2C5397E85AC5D2EF5671DDB537A16B3EAA4EDACCFD6811E3C74D2492EDE1CD917DB8E1E64B704B43733EFA4204ACB3E9D8B1238BBEF885AA7283B5ABB7D49DA78901A432E518BEDABAEB28AA8925A1DDA5F92E5D742C1F1E3D87ECAC0289367A1DA86D2783AD54E20B5771BAA8A88F76BB8C374777A5FF1BF771C1A50DC92D4A915FE848FB311C117F54A9C5666AE51C015AB2CCA2A23446E5BE5A4EEEA962DBEA5D2CFD7C195F4E5FC092B98BF9EDBB351CDA7650C0EAA128584483DC86757BF3E256E478F2706A1D01AA46B69285DFF4537BB4961DBFEF66EF1F07D92E8E60DDF25FF9E5BBE56CF8791DFBB7EC13301FA5F48F43242B32646A9238E9383AB5E8CA49197319258D6C89BC853CDFEBCE3AC6F364F73BC489761026932FEB9041D34DBC3E55E87202BF2F88D7932D4C4AD64AD28454D226998ACB7CA5F0787489A40A2B7ED8469F1705640FBF4AD747DEA0CFF353D9BA3E2136E070DBAD77B0EAE74D7C31FF278E1DB458B7FA28C306CDE185EEA318FDF6877CFAF1F7F2F811FD7ABF234E00F265EC0971AE19A90078BD5EE98B8566C4F18752E4D7D3706F32B12D45EC46935A779A8499405575A93444D8BCF624E3467C4695E4D6AA660B0B68C90BBD6E27B70066CCFC96059FFDB4DF4C051FD8B17FEC3EFE89B67F2A20BBF3B2EDE8B8FDD15AF3EE0F677DB569CCE8F988ED8BA8D08B5BEEBC86488E8FDA9A14A3DF99C2D75FFC88F0229212BD3C42C76CDBC694A8E8D691152D462A5381FBDC05794D4D153E6F48E89A2E35EAD5346FDA91F6ED3AB166F56FF4EF3790952B7FE6C59ECFF1DAEBAF929D1324958E49BD730E458525DC7FFFBDD4D456F1FDF73F904C58B2677081EA465EC3A34A2E9841D33489340860550CC3A87B9D4ED9B8D1269D89CBFB36BAB006555551B4146EBF7C010BDD9722946B72E685CD7979605726CF788BB746F5A3FB73F770E32D9D69D63C9B60D896F3A3D2661ABF17023E4D84361758697C8E4AA62A4AEA642DB5C72A4894D7901295B8B6BC9663FB8F7070F741766FD9C191D2C31C97D70776EEE38F759B582FE3DEB37537270E1DA35C6AD8662A85D7401C480A85288A1505119A5492C27E9204BC0E0D1A84B8E8B2F662D4F749D41DC0E8F75F61E0EBDDE4BD760423E26C942AFC4113D3AE9139896393C01486E1F57A04B016A964A60E2C7E519735D5E02FACC54B8DD4F63F98309351A3461108F8A4A2701F575D750D2E657619D2AC999F7251E72BB9EEBAEB24271E2F6A752F5EEEFB6ADDAF78346DD6906EDD1F61D8F0C13CFF7C0F2A2BA2BC3372429D38A61214471A96689F42551574C342F7A48425D4E03A5DF73D43D6CAA31B758EC44E8559F3CB1E1138674A0AE593E3E1BC8B4EE5AD912F91930BEF8EFC9CF7C7CF3E1ECF1837ED38326107FF649BFA4FD69FBAEEEC2D9FB4133572C3E7F396AD99F6FE0FA4A3F0529FFBB8F1F6CE60A44866D24CFD602E8B3F5F8E4BA574CD43464428557141A4C842591802B24C268DBB586E6921164F629A6ADD779273B34B58F2F54ADC7254BD7A850C1CD497F32F381D4D1767204AE7D2EF7E62FB8ECD3CF1E443521209F1D9679F88112439EB9CB6A4452D0F0482288A2680D249277CFCBC620B2B96FD2ED1C316F533891B95BD0238C36393CA540A6D8B22F652373657284BA72CE9AF8A4BEBE3E9248A442E5BF2E90415346A93CD55B79CC1E3CFDFC4A8492F317E6A5F5EEC773B37DE712A679C5F8F769DF2292CD1F04B9E8D52834F95B15A19C15D4C0068A2E3E0F3E8024C8DA028E0AA038A63A3CA6E88417B55558E01E93DAA9DC1EB07D54892B28FA1782A292A81F69D7238FFA2A65C7DC3A93CFDE25D0C1FD593F15306D37BC023E1DFE25D00001000494441545C7C5D07EA35F7E2CB4DA1879328465CCE8FE10F5A245265384A549EDB32FF724DCD94C85B83430A7F4043512C62F16A796DE1158027130EEBD61C62F90FEBB9F8F20EBCF6E6633CF8E895C2C2AE66D8A82E5C76752BDC9FAB9D3269360F3C7C0B7DFA3FC64DB75ECAC38FDECAE8092FF1DE072F884D9CC259E79770C5359D84DE5F2B958F3DC46A143C5A21C9B88EEB382C999F74268978275C0761781401742D0A49D48C4A502D60E5D23DA28CCFA0B20A1272EC15D79DCEA831DD8884E1B3793FF1F9A74BCB1271F5B21DFB466F9286FEE9FED47FBA1EFDB5437B8E8C3F585B9D7860F2079F6C983D7305AE41F6EED39527BBDD4FC68C624A2E3475E2C77CF2E1621231430C37474A10AEA757EA16CB2D4378DC486D81658951A91A6565656CDDB699DDBB77F2FDD2C5D2D6C3F41BF03C4D9BD713F03B38B64A79592DB3677FCC39E775C4FD0EF48E9DDBF9F1C71FB9FCCA0BA9579C859BE3D55447D154BF18824FFA11E05351D4BF921AB1C710804B79C7CC68B8343E935609F8DD7E6924937F3124B74F1E4F004D3370E95C201090CFE2205454F34A3FF58400238AAD9EC01F8E52AF81C215D79EC2333DEEA4D7CB0FF3FAF0E79830E975A64E1BC1A8775F61F0E0E7E8D3EB311EEE7223D7DF702E679FDF82566D0BA9DF3828E7FAC82BD2C82FD2EBF69246415AB52BA83BE6861B2FE0AEFBAEA0EB3377F3F2ABDD7877CC20264F7FABAEEDD786F6E0C53E0FD2E3A507B94A0CBA6DC76249576C4C2586A2A724CD71708C14493B8A26FD4E094D36451BF0480EEB3AAC9ADA0A54A1A5A6782DAF780A059FAC912ED4DA87A1E6A24AB44C4B8DDBB634BE14D5BE5E51237ABCF80CA12C8744AA4222BC833F94E0A967EEE5A69BAF61F9F2E5FCF4D3722EB8F07C19E703A25CDF4DAB3625285A421C6C06576853D434CD5B344155354AA566EFDE5414F06793C998D88E89A6A9B26BF2B95AB7BBAF1D53A9130317CE5BC6A8B7A6086B90CF3C26B7DC7D15AF0EEA865419F9ECD39F78FDB5317B0E5744AFDD7D6CDAD6BF9AE73FDD83FA4FD7A3FFA6437BCAA6ECAE89FAAE19FFDEAC6F264DF806DD8127BADEC853DDEF964544801764C1A7AB18F7CE7CAC6448A24C50C0ACC9FB8A80CC230768288A2EEFA9758B27218BA2E21CC9ED5AF0D6BB7DE97C795B746FADD0C1A8004F1550FA9939ED33395FE3AE7BAF113055B074E9527CBE10575F7DB9445587B45065AFE45DA6446EEC00A57B2A652FE7EEBBDCFAB407C70AB1615DA9F46B19DF2CFC9575AB8F60A573F0FBC2B84E405134DCA8E048CEE04628276321010245F239BF189B6325B1CD5A743525FDAFC1F0C450B56A502A090413787C51A1DB710AEB29B43F259773244A5F715D0B1E7CAC334FF7BC89FE6F74E18D77BBF1DEE43EBC3F730053E70E66CA4702D20F07326E4A6F468E7B8E2112F9BABF74230F76BD8C1B6FEBC4B99734A76DC77A141607096583EE4F484EA8E2A827F185FE0294B40055D5BD021A1DD392AE495F35438E5154143C08F941717CF28107AF2728A0C8A02A8644458DD53FEF64C6E4EFA49EFF311F8C5DC48FDF6E452522B4D722168BD5FD2493DF27AF6360E801793F8DCBA4748F2542D30594348C48645E4A2A6EA06B7E2CC96FB1BD60FB71CC109A9225CCCCE18F4D9B4926139434284255653D4D01B1F455530D14C5C105B421E84C492AE1E6C889A8C2828F96316FFAB7723E98228CDD78C7990C187237AA86807835EFBC3DE758753CEBB63D0766ACE39F7853FF89FB56D7B57D27461FCF98DE07C6BF37F3F34913BE12BA08DD44F97DE685A748494E9C4E2A7CB76495D47A87D6FDFA884A58163B8CE328A452192CD3C18D7A0951831B34ACC79871C379A1E7A375868A5A83ABAABA00F348345DF0F922366CD84097471EA0B8B848009760EDDA5F38FBEC33C9CF2F44D70D3299A4184B125D0D8A912A4C183F95A64DDA72CED917537932C9D03746F04ABFC14C9D3A934913A7F3DAA0510C7B7D0C478F5482E3957CCCC1E70DA22A62F4B681635938828C80D727EDC5D115158FE611E354C07230D3E93A36E215D0B8D45F7112D862708A2694D69BC4F089F57B6A24424AFB9E2A347F2D46388E2718430BD40A28A37825BAF9C249349FD04939066F15F82A51BCD5589C44D36A059CD578BD96F4CBC4633854D794A36A0EA9640C55B5F108BB31051886EE91E701CC9429F323BBCCB1AAEA84C4032412EE7CAB58A62E63CC9128ACF2F9678B1932689800F11BD6AEF99515CB7F61EC9889CC9C3EEF2FC007FC7E838A8A2A71983E0C4393F5F263C9BCB8CF0B8BB278FCC9073972F8385F2C582C47C3279F7CC2A7F3BE221135B03311AA2BE0D7359BF9F4D3CF68D7BE0579F911194F4C809B96317965CD3275BBAA2A75A98F2A8C20E86BC88753163167E6429231134DC4CA071FBE95FE031EC51780A5DFAFE59557DE3A5E56E55CB9EFD0E47F4A3A5D37197FFD9FFAD7C77FEA87ED87C79D74020D1F1EF3DE4763FAF79C84AC355D9EBC88D746BC8C3FA2E00271CB1FFB19356206FB77D562A7FD689A018A89ED9898124D82C100AA66617853B8C6EB0B26EB00515B5B8B2151E064592D5F7FFD35CD5BD6170A77260A7EDE1E318140D02B54EE5EC2A1001E3D8CBBB946ED583ED6ACDAC4D1A387B9E38E3B382E2AF02BFD86B17DDB6E610D5D1834A44F5DEE7DE38D37B2EEB7CD4C7AFF13A292BB197A48C081002128000EE231C46A6C47006B9115CA2393D2E5B917C5CE1600E708688A30AD20F1842263D151751F280AA6939671A4494959C6268D23F9A7AD5A12553298761A5BC66E91115661CA9E96F793649C949C9392D7192C51F94D2789A63A72AD8CF443917E45850D98725D1DBF1142733CD24715BF3704E2101549510CB9B69D4E49B90C429E50DD672EE8DC3CB42E8A6A4179AF808A130A2B7EDCC447B33E95DCF57ADE19F33233E70E65E888E73957EAEA0B3E5FCCDAD57FC8F83C75F57E9F5F1C809D249E3C29AA72799D23363308C8BD346BD68C16CDDBD4095CE9741C77CDA64DF9847E7DDE92BCF603060F788FA1AF8FA651C366922E3D42568E8EA2C5F1FA6C99BB34EEE60F7871532C43D6BAFCB8C98BCFBCCB179FFF4E2AED809EA447AF47E8D7EF0E990B7867F81C5E1F3C76B7A3E75DBAE7E0FB9BDDF3FFD977F59FBD83FF57FF76EC78ABB69E51DC67E1D72B870F787516B11442BBDAF3CE7B83C92B100F2E86F6F34F1BE8DF77041B7E2B259550252A84C4407DB82AB36DDBE8BA82E135B124B773DBD53403AFE4ABF211A3DF1B25424C155D9FEA424E6E16BBB61F61DDAF5BB9E4D20BA95F9C2D40CA486E9E96C728382ED83C7CF9C577F25901CD5B3464E207D32522C7852D3CCEB5D75DC2F91776A475BB121EEA722777DD7517BFACFC9D3D3B8F0A5055C68C9E48CF1EAFB2E0F3A56CFDE300A99457A2BC47FAE94351437FDD034263055C924B7AA57CE30F8430254227446CD30C0F86CF2FE3B0F1FA7D689A8625629625514C2A56A8860EAA2A809407B1533B23634E0B2AB051751D45E6010DB98E2A7322CEC14158808ADF63E05872ACF0649FC74F5C04C2402020A94186742641282873292900A20178942CE2551A870FC4387A28414D952D6333EAE6DD36BDE8C2587EFC61254D9A34E1D6DB6EA2A87E88DC7C0F8D9A64D3AB7777FABFD2938B2F398F366D9BB0AF7437EE0F4278BD7E0201BF8C07D96C3C9273FF451C4B4BA46DC391238748656A244FBE8BA79F799C54BA865D7B3673A2FC20B7DF791DAFBDD18F060DF3306D71E6C25C52027A5555C4198448C41061D25BD7DF9152235EF3CB3614C74741490E2F0FE82102DA1575F47ACAD4EF983BF7DB3F1C2770F3AEFD93B74947FE25FED47F895EFEB593AB0E8D4A6C299DD96FDEA75F3FD7EDC941E299E1CC731B327DD63B14D6CBAA8BAC95272DDE1A3699F973BF2715D349255574CD87250A6D325553B7F81EA1895821898A2159CC003B77EE64C3A69FE9F2D89D7586572D259C9F56FC463090CBB5D75E4D65CD1102E134A12C0B37BFB5843A6EDDBC9F03A5C7C5A8EE11857B3D1B37AEE7C187EEE7AAAB2F45F7A4716BCCA12C1BCD534BE78BCF2037A790BDBB8F8BB1EB12B54BD9BA650FD3A67CCACB2F8FE1F9E74632F48DE9A28EAF201A5305A4216AC5F2348F069A493C55257B2D8E300A5DFAEE288A801C3158558E4FE28A462E5D77771D431889839D915DC41C8FEE1706E3C3A37B05A87E7445C38D74AE73531443E607FCDE08B522E0990260C3A7E148644F65E204237ED25692B41DC3272528D30586A310F2E5F1B3D47D5F1F3091BE2F4CE095DE93E9FEF830A6BCFF955C374032614ADF12949D3CC4D9E79C4E5E5E0E017F44A22C75EB60DAD5743AB321BE702D77DE732DE25B983C710EA9B89778CCC275AC1EAF4632554D24CB4B38E2C1F088A330A33852D6F24BDE7ED9D5ED1931FA39D9BB3376520FBA3C7105DE600DE12C0D9F50755D52119721205BB4362DE32EE4D75507A456FD2E1BD6ED95F6540A4BBC8C7CEF556EB8FD2C9212B8070F9ECBB8319F2DACAA0DDEB87EF7075BE5D47F99BF7F2920FF75569D5D87E68CD9B06EE7832F3EFB467AFBE6C334681064FA8CF7B8E2AAF3F08A173F2CF5D1F9F396306BFA57941DCB0858C3684A084DF3E22EB0A22862C00E861692DCC9A14D9B564C9E328E8B2E3E478CCDC2FD5DE89F7EFA91DBEFB885FC825C61B20EAEF7F778DDF3329C2CAF62D2A42922D234A763C74E7CB36411058511CE38B39D942F8E13087A4824A3D84E520CBA06BFD45751531251D3549C8CE2FE939D0307BEC24BBD9FE79CF3CEA7B0A83E478F1F63C6AC99BCD0E3190E1EDC87A65BA064242AA9E862E99A6A08D5F54AD4D00474D29F848147C9C6AB67815060118E894BAE6765543402126143B20748D566B0A4CCE3981A8E44525B1E8557A32A3217321FAA62C81C28029802018921BB0753EAD3BA44FC9A682DA66D8A63D29046C5992451751FDF7DBB8CA95366515D9590F177A075EB963287ED24AF5C2175F9C19C387E52FA69A3280A3E9F47E6D4916B9824052DB9B9B9323607CB8982922018D2456DBF8ED5ABD6E3322ABF371B4DF5E14805C17D3C595E2B6B655376A292ECEC5CDCCD14E712086A08491135DE4B6EBE17974ABB6CCB5112926F9F40D3342C2937DAA64F1C849FAF3EFF85D7074DA0AA228DD7EBE5FCCE1D1838A407679CDD803D7BAB19D07F120B162C999E36428FED3B3A6EBF7B9D7FA5FD5F11C875F3BBE3C09C0FD72EDF7BC9130F0E2EFB7EC93E9AB782E16F3F4AB7676FA55E71B62C58868F3F5C46DF9EA3D9F8DB3174259F74D25D5C053722ABBA463A9DA68E3A5A1931E420EECD20E94C8C4953DEA37E438FD42C2FC23433844339F26861E85E0195970D1B36B0FFC04EEEB9F74E8E1FAB62EF9E839C7B611B1A360D8991E812912C5C1556421B86D7223B4F67D69C515C7BC30522824D253B3B9BB3CF6BCBA55776A44FBF87C5A0BAF2F6BBBD1939AA37175DD281BC7C1DBFDF116334B1E5FAC9584672523FBA9DCDB6758719FBD66C06F71ECF8477E75153619111C14F570275A0D69C208E69600B13B124AF0E1A5904F4089AE545B441F94C138007EB9C42229E4133746A62716AE3B638AB0055D508C82254D59A18812C34317A4B5149A46CBCFE2C8E9F38C9D809E3F1850C86BDDD87675EBA8E8143EF9312561786BCD19BFDFBF7F3C6EB2331D31ABAD0EBEAEA988C43935D4555C1BDDF5955F4BF466845C6E9E5CA2BAE222FA798516F4F60C75CD287210000100049444154F65274C9B313C2A674259780B744C42C8D653FACA520BF01F50A9B61657CD2BE81A145643CA1BAD7EE9D632E70DD35759D6F26ED904979387E08BA3E32981143670AF328C4714CAEB9FE7C468FEBC9051735E1907CFED823BDC439FD32DCF486BBEDD933F204FF829B4CEDBF60AFFFDAE5ED27A6AE4AA4C217BEFCD2F0EFA74CFE1E117F4568BA82A1C3FB4B94685E17A92A4F98F4EFFD3693277C2A162ADE5EC9A2A2322E80F3A268101755D6CD2D83212F69A193EEAD970F3C742BB7DD7995186E1A55CB9048D6120A85B02C47A25E9279F3E7D1B04911A7746A45226E515519AD8BE669B31A5D289DAB98BB39B9A23AA4A4A0190EFB49A6AA244227D8B66D1BAD5BB5C39648675A31A1746502F614120069D2B484071EBC1337F23B76869428EDA9649282BC22F6ED392EF9FF3006F61FC2CE1DBB4844132C5FBA82C71F7E9A05F3BE21935605A061366F3CC48733163165D25C517617316DFA277C386BBE3CFF8A1FBE5F55E7744C299D790D9FCCA24A2C9AA267CF971931620CA5A5E574E9F28280E65734DD8F6D21FDCFA0691E503D75D7D82D797EB4D61601F01E898836BA374ACA3A8A4D95D4E30B79EEF96E75605EB1E26722E13C766C3B50779E3BC71EA1CBAE425D777386A39196FC7FFDEF9BD9B76F3F435E1B44E34625F4EED587F7C74D65C36FBBF87DED2EE67FBC84A7BB3D4FBD7AD93CF3EC63C413B5C226743C4610F7564F5DD88A2A1E229D32F1489F752528CE2D2D695380258BD748DA32888A0A5304B05C0C8F832B420E1FFE18A261F2D9BC1FB9F1BA7B33E595D68B5B4AA7BFBC7BF79814FFA2DBBF3490DD39DF7EF89D9D7FECAFBCE69D91B3060F1BFA01951251AEB8A635E3DE7F830EA73646B115ACA48FCFE6ACE0B9AE6F70F48049D057444D3C2ED146C523028BA3A8644444F2FA543192046DDB34E2FC733BA1A969344D8E9347B77C15F087C5601D2AAACB4420791E45CF886A7D549C4280860D1B61E85EE26EBB9A82A29A98664ADAF38BC12AD28E26C71E26994CD1AA65BBBA88625B06BA3003575DC731702C0F8EAD031AF1441AAF2F88AA69949557F1D69B93D8BAF5108F3EF92093678EE49D712F3376E2709AB568C3DC8F17F1FD77CB89D540AC2A2C2595157CF3CD6A3E1731EEAB452BF8E893457C34E72B264E9A25203B2ED7F4904C45A5BF6A5DF4CBC92EE6E4891A42FE6C22FE22B66EDC2799B68AA1802A345B4470FC9E006652E3C09E04B619A649F306D86A144551B02D5580EF883352B8F0A2B368DFA10D9F48892814CC67FFDE4A11C36A711CA1D3B69C4B0245E646513470BC02A6C57C38730E454501060DEAC1A91DDA4B9D79256F0F1D4FFF5EC398316536B9D9419E7BE14E1A37F7D4390E943496ADA0191E2CA7461E6332D7B5E2C80CD2519D58859F316FCF63FC984F65EEE2B8397FC3E66166CC7E9B7BEE6B475CE6E983518B183E70D2E69A9872D9EED269A3F817DFFEE581FC97F99F676D2D9D39E8ABAF97DDF34897E793EBD61EA461239519D306D3B5FB7DB8B70D3A8E2579560DCF3F3390D9B3BEC1507224E2294283330244AF44638BB880D017F4E1085CBD2EC0C5F84C33899B77BB800B8503F299C9B9E79D21F43722569EA2A6A6824824842E91C192281A0E07B1C4F2BD5EAF744D15B004706C0397F6EDDD7B40A865050B162C64C8E0379935E3537E5DFB8728BE169A1A12D07B25528347042DBF80D8B691F7FDACFC698DF4BD92A79E7A8A8B2E3D0FC39B46F5C4C8AFE7973CBB07858585929FFE88A21894EE3B4A7656018307BFC63BA346F2C6F0D7183B7E74DDE38041FDEA40664A394E9528E6824B51349A356D21634FCA38B2712487AEAEAC95FE9A02340BBFD7236350251F3E89DFEF1775B98660205B9E7B51140724B27ABD3E7403DC7BAB5D9671C6991D314D93766D4F91F9B5C4C9AC94B1F9F11821716A36A160B6CC9BEB48FC184608436AD33649DC7C79C8EB03C4690DA5CB230FF2428FEE0C7DE355DE1B3B8CB6ED1BE22835D84E02A4D4E62AD2C83AE932EFD1DA14919038E71A85DF7F2DA5973880EF97ACC6961C391236B8F7DEEB9936ED4D9A3451D9B635499F97DEE1830FE6CDAD8DEB971F38326725FF05B6FF2240FECB4A6CDB39F7E3037BA2CDBB3E3678F1FCD99B70A9E1D33D2EE0FD197D68796A5028608580C6E1A3A94BEB72CCC3BB62B8007250F1074328AA2E86A2921103A8AC4AA26A41F1F64192A2E6C6E2D5227C8539F7FC53B9F2CACE627CA060915710A2365ACEE1C307E4DCA450F5939856BCCE801DCBCFAE9DA544457032D31EB66D29A5A4B8619D48E6E670F3E77DCD9001EFF374D7414C99F8312E5554159D6432296D99D286896DFAEA287158945BF79F4C29AA972BED27C4A8E3A0D65250CFE0C69B2F13E57CAB8864FBA53F5EDC9B443CBE2445F5833492BCBDA844A759AB089DCE684261BD809C97429348AF48E4771D55A3C6C5423F2BEA1C48BDFA051C3B7604970A5BA21D587FADEDE6E6F9499B551448E4747F5EA9A2A246E6208423404EC453D2E784CC9789E181533BB5C5CD55F3F2F244F5BF86059F7FC1BAB5DBA8ADD230B41C71A0AAA8E04162B118C78F9F1041CD91F302D26F0FAAC7A2A449846B6F3E83CBAF6DCFA967156369B56822340602214CD32214F6811A93F54AA33859184A31EBD71D61F2075FF2CAABE328DD578921CEA559B302860CEACA4B3DEE26E8810D6B4FF0E4A32F3BDFFFB8B5DFC68333EEDD737CD609FE8B6CFFA580ECAEC9FA1D538FACDFD9F0C637DF1ADBF3C59E6F3A878FA638AF732B264F1FC9635DEFC111CFAF0A2DDBF2EB6EFAF67883B7874FA6BA5AAB134612220E59968EC7E7271409934825B1A43EAB280A59D9213A9CD292E75F7892F3CE3F1D4513235233B46CD508C3A33373860031EEC3BD97D8EFA98F95CAE6A3998BE8F17C5F2937ED12C3CD66ED9A7575FFF6D06B6FF41583EBC1CC5993247AF42237279F9F7F598169A5EA006C18BA442E93ACAC5CA2350EFB4B8F88227F81D0CA24C9542D124CD17447FA162795A9E6F433DBE3C898366FDE4A55CD71692326D1CD8B6E803FE03AA7A4BCD649A56B04004939DFFE2B506DDCBBB7F2F2B34926E3288A42E7CE1750535B892D74D9D08332A51A9A6AC8E74914294B35695624E3B50580C771EF9CD32522AAD221F7D16521EE31D93961344DA15AD8CA6D775C4B38E263FCB8C944AB6DCC5480785417812A202C6225878F1EE69CF3CF903EA7C42DA6C98813B4F5147E2923295E135B4FE38A90AE738B892E60E87E6AAAE3189A47DA52A54D9D8F3FFA81616F7CC0E79F7F8FCB1022B256575D75A1309E51DC70CD05846418E346CD12FDE1A9D2E395F11B771F9D324C06F62FF4F7BFEEAAFABF3EE45FF18841F6BA9D93DE59F1D3E6D39E7C74C0BE6F166F25288BD9FDE99B9932FD0DDA75281043B5A434E3E5971F4BE9FDECBBAC58B6035DCF17B26690115AE8DE29A54809C872D220066CDA2951762B055C5E31EA7254352EC69A2410D2B8ECD22B59BE742BC3067FC4375FEEE4C76FF6F3F6B0F992ABFEC079E75CC6E9A79FC91601994B692FBFEA4C346F053945092279712EBEA22D6FBDD35772FAD7D08C0481A08E7BE752389C457565929DDB0F515B9394DCF334016EA51C630AE01C59145BFAAB4A5EAA4A5FC0D003C4A269DC28E72AF14849CA9472532C6AE2DE0EEA0A5CA04B9F35716616B6F076555550355BE6C68B29634E2462124DDB09CD8ED689628A28E066CA4FC057208E4543557589F21192E94A517B4B310C43C09C40736F304191E7A9BADDEB3504EC2A2849610C5E060C7A1E17E88F3EF234EF8C98CA375FAD937AEE3B226ACDA6E3A9EDC4499D872EE982ADC89C7A1C89FC696139AE53F31095FE830FAF2F8425CECA4CA9043C7998493FEBD79632B0DF5849A116D7FD5CAD829766CDF3E8FFCAE38C78EB3151C261E58FFBB8FB96C14C9FFEDDC448A8E4EC5DFBFF737F248FBFD3A6FE9DDAFDA76876E7E10F372E5E36A259BFBE237ABFDC671C660611B19AF1D1ACE1DC73EFCDE8865567B47B761FE0F581EFF24AEF111C3B90C44C073033069AEA4593C89211103B6424AAC96BDD112064F088F12653356445BCDCFFE01D74E9F2105BB66C63CC98D18C1CF9163FFEF80337DF7C332FF6EC210050EBA24F6E4E3D1A3468403A13C5B46A518D18A9CC49DC1B47FC219370962AFDA9AD0348526AAE1E8F8F9D3BF64A1F0CDCA8849AC4CDF55DDAEB464C5BD88323F9B7FB5C7088AEF9D05483FDFB0FD2E3855E3CFEE833F47B7930AF0F19C9D0D747E14676774C6ECAE1388E804D93F64C19975F1C9B2235EE5A42A130BAEE11C7B6864C5A15C083695A02F6A044F10CF58BF3A9573F9F6FBEFE11C13D5E4FB0EE9AA9A42350F6E1F76551555523E388929B1794F195E3FE5EF9F0B706D2AE7D4BD6AE5DCDB4E953C4111CE0FEFBEFA14FDF17282C0A0B4893B8B9AFA23878035E7C412FA638D1ACAC2C12C99444700F3E71B4AA93CBA1BD51DE19369DA183C6B169C31E107A1F126DE3969BAE64C1676F73EB4DA7A32830E1FD85F47CE9F5F2F55B0E76DB797C56D7F5BBC794F15F7453FF8B8EEBFF31ACCDBBA68F58B86487EFF61BFA977EB368B71808BCFCFA6D4C9BFB9AD414DB1308A4F06961D6AF39C48BDD4733FDFD1FD9B9B982745CC3356ADB494A948E8B5167C4A84D54551743D1F08AA06513C3BDEBEBCE7B2FE183A9AF3068D803F47AE54666CC1DCCA35DAF45D1E2D4D6D6F2C7C6BD12219A928C1B684A08AF2784BB6565FBA88D1D2395AEAEBB068A8D47C4AEBAB6EBA2A68ACFE7730F455574E903F2E84397FE624B944AFBD9BEF5208A44DBA64D9B49443409F823D4AFDF90602042F98918870E4804953D1153716C0F6E5EEB02C6CD8F357148E150163E6F0E5515293C4688268D5BB269E376394EC1E7D731ED5AA2B132744F465E6B3CFAC8931C3F9CE1F3792BA8AD11EF28D15F57C3A884A9A93225A7FF59C6A053AF380797B1185E7182118BD787BDC807535EE7FDC98345791FCC3D0F5E4A286C898388C97C78640CAACCAF4D2A1E231A2F93731D89CE55D88E1C93F172EC5086999396889A3D8E55CBF7505DA1C8BCA87577CE8D78A70743863C80DF036B7E2AE5DEDB063A133FF8724C7975BAE3AEA3533E9003FF4BFFA9FFA547F7DF0C6EF7EE31A96F7F19DAB477BF372F1F30709AB36F6F5228763D468D7E913E7DBAD1A86101118946278E56B1E0D3EF18D077240B17ACE6706912C5CC2550472F1554C523BB4E2C6E4A24106049A4D67413D588935BA072F679ADB8E0A2F614157BF1071D317C4594EA6312FD6CB66EDBC8638F3D56F74F7FBAF5DEB2A31627CB32A84E16017FAE444024BA79EBA2A34B7315D524BF302CE08C0BB575C4D0BDB2EB0230F52FAF1D5F5DA4DABA6517D9D911DAB56B2D75ED14050545F4EBD79B916F0F63D2A4098C1F3F96B7DE7A8B0E1D3AC8352CDCCDEB3370300538695CE7A1699A085E55188622ACA1B82E07767FC1D2A5E08E63E39728A988937155E9F3CE3F83ABAEBA4E98CD677CFBF52A0EEDAF2593F4D79599DCFBD3172FFE86566D1AE3E6D30E696AA327E57C158FCF12312E40FD922C799471528DA3C4E5FA19E94752C6AE62D745FF3041D129DC5AB965EA5495A758FEFDEF3CDBAD3F73672DE2F0A172EC8C492BD127DCEFA78F1DF7B4A437AD890B0D9F3EF56B9E7FBEFFD62D9B0FDEB571DFA4E7F6977F78947F83ED5F17C8FFC1C5D9B267F20F23C73FAA3EF9E4A02F860D9B8B5462B8E79E8B0FD52089000010004944415498377F24BD7B3F40A3461E6CA1BDC95A98346E213DBA8D63CC886F28DD99C6500BD0B4A0444E45C0E44751FDF2A861DBA644691B55934E393A9A1A90361489340E0E96E495617AF77F90871EBB92DC7C8319D3E7D0B7D7285E7C662CFD7A4E65DE476BA938EE95F6EB0930A55DC5C015AA1435CD9967B7C5175058F6E32AD2495DDA5571C52543F78BF1C381FDC7F979E56A4E3DAD0D86E4999694BE34A1FFBEA0893F9C42F30A55F7BBACC192BEC4A5CF16BAAE934EA7501407DD70FB98262CAAF8E1A3BBEBC0D6E9F43632C694D0DF23A453B6382E19A7ADC9F56C34D10D50E33CF2D81DDC70E3B54C9DB480977BBD57A7BCF7EBF31623478CA655EB66B8B73FFA026999838C44E780CC13B22B2818F2A88A73CAE0F5FA65AEC0CC24F0182AAE31EAAA4122962215D348457DCC99F11D3D9F7D9391C36792881A288A424E9E87A79EBB85D9F386F1E28B57A2CB89F3E62EE7AE3BBBA7DE7E7BC60BBFEECE74DC726CDAA7B21AFF367F3205FF3663FD7F0CF4FB5FDEBCE59BAFD6E6DD7843F79AEF966C1203817B1FBC80858B3F90A879178D1AD74775546A2B4C962C5CCB335D073262D854B66D394C3A690815CD92E806AA804E5575540D315A934CC64241C310E519C514C02409040D5AB42EE4CE7B2E1751EB4D3EFE6416CF3FD753EAB7AD51E5FC8FE7CEC792FAAD2360511405AFD7357653286D54406C8B4A7E06F33EFE923DBB4EC8F141A1E78EF441955DE1CB2F179216205C7CE9D9727C4CC066A2280AEE4D1319B3061774FFFF3D25EF5B20911891F5E489382107BFD4877541C3C98A63756DF8FCAA5C47E7C4B11A19491E278E64D8B1F5041BD7EFE1FBEF97493E9B92BC1EBA3C761BC3DF1C583757C52545346E524CF7A79FE08DA1AF8A4348CBB513787D1AAEE3B12C5344C218EE3C05023E01B3F397BEDA0E1ECD871408643CBAD06A3FE547143E9BBB822EF7F7E4A3195F72FC68158668151EAFC37D0FDD264E7732DD9EB945D80E6CF8FD000FDDDFCB1E3060C40715159953361FFA7834CC7307E90EEFDF6657FF6D46FA3F19E8AA2DA32ABE5B3521EBB917DEBCA5CB2303D9BC398EC70F2FF5BB9D49D30671DF8397A0E9B5A862F47632C4CA1F76F2D20B6FF1C6E0096CDCB80BDBD170C52629330B10C5203D5E01A157229F4946A2BAFBA5005DD7C4F03364CCA8B4522B40A9C2CDA92FB9A203AF0EE9CAE0A14FF2FE948144724C2CA71A454D52517954DA4E4994F48913D0B8EDF69B716BD1AF0F7E976F16ADA0BAD216601DA76FEF21AC5CB90CF79F6139E5D4E6D2575344A6B84439431C8981C72BCBABB8E075F7046E7F5C80A3FC5F76AECAB17E61017A5DBFABAB2B49A793346CD818BF2F9B195317F0D0BDBD2522BE47DF172730A8FF07CCF9F02B52A9948CA50A5FB89216ED75FA0FB997FE831FA067DFFBB8FAFAB3640E93787C192C2746345A2BCE2D85216AB4C767CBDC2449A6AAB1AC945CD3C055D453091DC3C9A7EA989F51433FE39947DFE693196BA829F34AE6EFC3E7B5B9F2DA4E7CB1F87D5E19782B258DE0E85178A5DF78BA3EF6EA6F1BD71F3D6FCFF145DD36EC9DBE8B7FD34D56FADF74E4FFCDB0771C9CFDC5A78B87285D1EED39BACFCB6359F36B29258D757AF7BD9F2F16CEE49147EFA04894D57432412A61B3EEB7ADBCD277187D7A0DE3FB25BF517512C9D9B2A9A95430D31E147C126D32022C4500E511DAE843D30C144593D79A00CC919C3A0A5A15BE508236EDEB09C06B258F9463549BACEC30B6442AB794943113141466F1D6886144B202A2C48EE5F1C71FE5E57EBD45208B73C7DDD772DF03B7E02AF08AE4D4A9540237C2BA51B0A626CA5F361B24BFADDB054AFC379B699A72BD10E12C1F955527C4919812E914E9BBC989B243141616D0A06131975C7C293D7BF694F4A32F5959115C47A56871DC9B4FB2F310E026A50D0D376AC6E335D27F5BC6ED9563C3181E05D34AA3691AEE665B3A861E241ED5243548B0F1B7230CEC3F8EC7BABCC48FDFFD2673E991E89CA1699306DC72EBB5CCFAE87DDE7CFB79720B55368808397CC47C6EBFEBA99A45DFFEF6C4AF3B9B9EB3F5D0ECB56EBBFFCEFB9F40FE6F567FDDE6F75F7877C2B3CA934F0C5CD3F3C5B1A43250DC1089D0D7F1E997C379BED76D64E5405A3E88557BF9E3B77246BDF531F7DFD957F2E92564624564E2B9C46B75518C73259F45C4A70C75651C53F244332411DC0539D84E02CD1317EA6C71BCEC00866148A4932866829951EA2295AEF9E57D4DC061D3B643FDBA1FC69B34ED4DBA3F7717FD0776E5EDD17D79F8915B49A4CAF1F93C12E52C142D2D0E41435575B2228230C7C0BD8F1B479747D951A06E57713787A428C395743ABD25679CD506CD4889C0E6A3EF80479933FF6D860C7F8CA123BBF162DF3BE87C692B29259560D90989A63AB66DA36B5EA2B549DC94222302543A2D8EC01BC1B1649C52C78E46A3D217A56E2E2C491FCCB417DB0C714284BE2FE7AFE5F9EEEFD1BFCF7496FFB85BCEF1E3F36BF882712EBDBA25733E7D93D7863D44C7337288C660E6CCE592F6F48F4E787F5197BD47D4929DFBA74D8641B63B8E7FF7FD2FABF9EF3E0BFFDDF8FFD835F3DC77C63FAB5C79E57D2B277D309F8A328992F9D0ADFBCD7CF9E56C894C4FD1B041319A6A08243CF21864C1FC1FB8FF9E67E9DFF76D56FFBC9D93273212BDBDE86A049500D87E54C52FC7EB7580B3AC0C86A1E34869251008A0281A6E7DD72B6A724A12464551505555A8AE89BB295AB2EE468C7AF573B8EAEA8B39FBDC0E75A28F5B1AF2070C01D25F1840BF579EE7B91E5D48A56BE4B4FFCBC66599250DA06E779FBBBB269F2B84C34154CD16FA7E235D1EB91FDD40CEAD15C036C4174C4A1454C4E154E3A895A4AD93D84E1A572C334D1BF9449C9A2D0C20845784AB50481C95E3C8383402BE7A24635E197F16B6E91390864946FDFCB2629B44DF77E9F1EC6B8C7BEF23295FA585A63BF8833AE11C0F37DF7E19F33E9BC27BE37A9357247D49C1E489DF71F34DDD6B870F9BF0C291F254B303C7A6CD282B1B1FE5CFEDFF9E01F5FF7EF6E793FF6106D66C9AD3F999BE7728D75FF5E4EB435FF988B2C348A455E8DEFD5A167EF3266FBDFD22CD5AE6D4514ADB317173E5CD9B4A19FEFA24BA3D3698D7074EE2F75FF78A58131583B7049469DCFC3410F00888BD2413196CCB10C0233454A2AF472316AF2014D1045C262EED35743F6E6456151D17D85E4F48DA42CED7248227E4984CDDFB998C83D7AB61F86A292A51C9C95788254EC8F504098A09A8B2EBB2BB8FEE2ECFA5FE1BAD95CF255AEB9A4F1C8C8323829BCF17C0FDBA21228A45632705D8515CDAEE52764DF5A2E0C394688B447BB73FEECF039B661AD34AE13E2AD2D7DA2A05AFD680F2E316EB7F3DCCB8510B78E4FE41BCF9FA87F2FA08278E5832E600E1DC346D3AF9E837F85E167D3F8681AF3D4803496B0E1F80A9137EE6AA4B9E3BFED6B0398FA62BF406A5473F1E7DECD8B43219C49F7FFFDD0CA8FFDDEB3F5FFE4F6660CDAE2903FA8F7840B9ED8E4706F7EA35980DEB8FE235E0FA1BDA31F793114C9F3946A2F5039434CCC2ADB32A92875696D7B26EED165E1FF42ECF3FFD0AFD5E7A93AF3E5BC1B1830992710F562A80A6E4E0986E34CB2129B9772A698AA3C892E712A56CD0340D09702492C22B058C1E8F8E9B371B42C31D47A9EBA9A2FCE5D17DCF96E8AE196952992ADC6F07B9F780FF252FAE3BF47FFA3FBFCF05654A1C4A02210838524AB32C0BC771642C69710E5EDC1B525CCAEC3206100792B625EFF56399BA38219DA0BF1E9A132693F0E06482D48866F0FDD7EBE8FBD25B3CD77D106F0C19C7774BD670F8D04971021E14611A59B961EEBBFF4EC68D7B9B391F8DE6CE3B2F2112814347E292FF8FE5EE7BBB96BEF3DEF4670ED6986D771D99366DCDEE312EC5F89F8EE1CF37E14F20FF6F58C1CA0DD3077D306B90F2C07DBDBB76B96F547AFEDC2D1C3E18A7555B0F2FF4BC92F95FBCCD8C0F8772DDF5A7D3AC593E5EA9D76604A055276C766F89317DC2529E7C60184F75798BF7DFFD82D52BF6B0677705478E46C9647414252820F6A22A3975CF4DCB114A9B41F7DAD84A1ACB91E71E15DD6360D9368EA2A26A1EA1BB0A96505ED34EA1A8BABCE793F3FD209153C123EDC97B2AF29EB4E7B820B5EA9E6BAA4D2615C56BD8783CE23CAC6A7411CC048D026C0B5522AE29F9BA1B7D753D240DF848673268727D473170BF6412ABF2B07D5305AB9795F2E1E4A5F47AE61DBA88D2FDC17B9FB041D848F549A8AD34D1A5BCD5A65D03CEBDA8156F8EEEC5B72BC6D0BBDF8D9CD5319B9A43F0DBB2329E7B7CAC73C5C55DBEFFEAAB5517FFBC7E62D32DFB268F3B706042257F6EFFCB1990E5FD5F1EF3E701FFDD0C6C3DF0E1C4595FBDE87D73D8F896F7DFDF7567AF1747B17B5735393970CE59CD4461EECDA7F326F0F1C7D3B9EAAA8B2828080B406B71F34ADBD224325548AEFD034306BE438F6786D0FDB15778B5FF3B7CBD700DC70E9824AAC3A4A321DC3BCAAC944F70E597DD2B6AAE4E2AEEC82E60340D3C5A08F71E67CB5250551D4D33005D402879B8E93E1A64D28A5C176C5B95CF04F8AA47406CC86B841E8326005504F096A94A84D5B0E5B9A68404D05975BBE664632503D21F3F6A261BDDCEE558698C6F16AC62CC3B1FD2F5F13EBCDC7B18321752EB5E24B5EE4324A2693266129F4741534C2EB8F04CDE7D7798D4E8DFE6BDF75EE4EA2B5B13094155150C7B7D3EF7DFFF5C6D972ECFBFF5EDD2B5ED771D9977E5B67DB357F0E7F6BF3503EEEAFE6F9DF0E7C1FFFF19F87DCFF8DDEBB67CD8FADDF12F2A77DDD2EBF19BAE7DB576ECBBDFB2F58F5A898C48A4F6F2CEB8C7F976F9183E5D3892675EBA89B33B371501C9100499A0F8D0323924CA436CFAA58C09233E97883D98076FEF4B8FAEEF30B4FF2C3E9BFD1B8B3EFB5DA2F75EF6EFAE255E2D204CFB05D45EAC9481DF938D4FCFC650C22896BF0EF0983E744275EF7BB52CA1BD4141AD0F5B4A634EC68B6A07EA3ED7F52CD2E90819AB10DBA92F202E1210863972C862D3BAA3FCBC7C27DF7EF11B0BE6FCC27B4367F3ECC343B8E7DA1778F2AE018C7DED53562EDE4EF99194446687683C412C59434EBEC6D91736A3DBD337307EE2CBAC5AFB2153A7F7E0D22B8BC4012163883243C4AB87EE1C90BEEECA07E64C9BFDF169CBB78E89EC2A9FD367D7D159DBF873FB0FCD80FA1F3AEBCF93FE8719D8B46FF294853FBE167961C0D5CA1DF73EF9E2C5973DCCA4A94BD9579AC2FD21BBD6EDEA8948760B93A6BCC277DF4D64FAF4B192175E4751618EECB98443026A45964372D374CAE2C0BEA3FCB4622D33267FCCFBE33F62F86B6379BA5B7FEEB9AD1B77DED695A79E18C08097DF65FCBBB3993979010B25FF5EBD622BDB361E66EFF6724A7756B06FC7490EEFAB95281FE7B8E4E6C70EC4EBDEDFF45B293F2DDDC8375FAEE1CBCF7E66D2C42F78B5DF7B3CDEA52FF7DDF32C8F3DDC8B3E2FBDC150B9E6E851539931ED13967EF70BFBF61EA98BE21EC32F74DC27B9B35774813C1A37CDE7E65BAF94B1BDC78F3FCD60C6AC213CD1ED2E2EBCB4356E2A5F76023E9AB18CDB6F7B2273D7ED8F7CFBDEBB536F98BB704760C3AE8FEEDB7578DE86FF6132FF7CE37F7B06C472FEB7CFF9F384FFC50CEC3E3877D4AF7FCC549E7CF60AE5D65B5E7CEFD96EEF30F0E54F983B7393802B8326E79F776E114306DFC3A2EF86F3F197C3183FB537AFBCFE200F3E7E19E75CDC94A2862AAA2FAAE534FC000005AC494441540A464AC0604BC43450956C39334FEAD411F6EFB1D8F06B194BBEFC834F3EFC8909A317F0FAAB53E8D3E35D7A3CFD16CF751BC6334FBE41D74706F1F8430378ECC15778E2E157EBDE1FD0673C23877EC48477E63371CC7C16CCFE9175AB760BD893246B0C11ADBC123D3D920E38D8AA86E2014F96426E231F6DCEAAC775F79DC38B43EE67D4E45E4C9B3B84B99F8E60E4DB4F70C9658D452483830761C937DB79F5E5793CF4C010AEBCA2DB476F0C9C79C6F7AB267B361FF8F4EACDFBE72E8279960CE6BFD6DF7FE268D4FFC46BFF5B5C7AE38EF1CF7FB6A48FF2E6B8BB95E1C3DEEF72D79D4F1E7FE0BEBE4CF9E04B562CDB48E98172118F143A9DD9903BEEB9985E7D1FE2FD0FFAF3C5A2C92CFFE90B860CEDC3135DEFE3922BCEE3D4535B726AA736743AB51D4D9AD4271CF193B1D29896856DDB42E7557411D8145185DDD7A9741A77735FBBEFEBA2766B9A862B946544B44AA61392075B181E9B48C8A0A030449366F5E8D8A9359D2F3E93ABAFBD8887BBDCC5AB437A33E793697CFDED6466CE798D57063EC61DF75EC2F99D5B919F934D455925AB57ED63CAE4253CF1F8EBDC72CB23B5BDFB0E7F77CEECAF0B177C3750D9B8FB8307B61D9DF6BBDB973FF7BFCF0CFC09E4BFCFBCFE4F5BDD543A61C6FA3DD3EB7DF2F59BCABBA3BF6AD7EDA9B7DFBDEFDEFE950FDEF732CF3C3586D1A316B3627929272B24024A148C64C11D779EC98B2FDDC8B8F7BBF3E19CBECC9CDD9B69B35E92C7FECCFEE4353EFC6C04133F7A8391E3FB306078375E7CE5419EE973374FF5BC83A77ADD4197EED7D3E569D9E5F1B1E76EA27BAF3BE93DF8115E7BFB3939E725397700333E1EC4EC0543F9F4AB117CB26018D367F767FCE4E77977DC53BCF4F22DDC764B27DAB4F4E2D3A0F2186C5855C6CC0F96D2FBD949DC7F7B7FEEBFF3D5D8538F0F5BF0DEDBF32E9CF5E900E5F76DD323BB0ECEE8B1FBCF9AEFFFD40EFE1E6FFE09E4BFC7ACFE7F6873F3FEC9DBB61D9CD563DDB689B9DF2C1FAE4C9CF59C3271CAA74F74EBFAF2B28B2FBA3B7DD38D2FD2FBA5D18C183E97E953BEE59B85BFB376D54E51858F908AA529C8D169DA22C829A7E473F6390DB9FCAAF6DC7ADBB9DCFFD0653CF1E4B53CF5CC4D3CF3ECADBCD0F32E5E94FD859E77D6BD7EECC9EBB8F7BE4BB8E9D6B3B8F6FA4E9C7B4E4B4EEBD448CA65D96465E9225CA5D9B7EF30BFAEDDC68F4BFF60DE9CE58C1FFB25BD7B7DC0EDB7F6E5CACB1E32BB3CF4DCC6F7DE9D3EE2EBAF57E62F5C395459B5656C6863E9A45BB71C98F2F3FF87A1FF79C8DF6106FE04F2DF6152FFA34DEEDC376DF2EE43732FDD51FA89F79B65A39431135F507ABF7AAF32ECB5CF3AF57EEE8371DD1F7FFBE8C3770E8EDE70C5B35C71610FAEEBDC8747EF7D9B179E9AC06BFD3F65CCC86F993CF61751857FE5E3195B58F0F10E167FB69F2F3ED9C5FC8F7630EFC3CDCC9EBA8129E357326AD8125E1F309F979E799FC7EF7F939BAFEACDA5E73CC6359D9FE0BE5BFAC59E7E74C4F1979E193B6DC8C0D94F4CFDE0C79C91EF7753BEF8E14D65C3DE59C6F623733B6D3DF461EFED87679EFC8F8EF5CFF3FEB633F07707F2DFB6BBFF9EADED3CFCC1C63F0E4D7C66C3FE89C5EBF64F0CAFDD375159B6E55D65EF5E22BFACDD76C3D26FD774FD74DE37FD264F9EB77CECE86907478E9878E4B5C1EF1CEDDFEFCD63BD7B0D3ED6EFE5E147060F1C79F8F5D7C61C1CF9E6F8FDEF8D9EBE7BDAE48F27CEFEF0ABEE8BBF5973FFAA9F7776FE6D6775F0972D53950DA53395CD076786FE3830ADDEC6FD131FDD7668E2E40DA5EF56FD7BCEFCBFCEA8FF04F2BFCE5AFD0F3DDD51FE56EDAEC353166D3F3C63E2D60353866D2D9D7CC9E603931B6D299D5CB2F5E0D4E2ED07A7D5DF7648F603534B84CA37D8BC6F62A34DA5939A6CDD3FA5E5D643D3BAEE383C63C2F643D3676F3D3275E5912313E3FFC305FE7CE35F6606FE04F2BFCC52FDD9D13F67E0FF7D06FE04F2FFFBDCFCF9C99F33F02F33037F02F9FF60A9FE3CF5CF19F8679981FF1F000000FFFF01BDF09D0000000649444154030036BC0548AA16F6800000000049454E44AE426082, 'Barangay Logo', 1),
(2, 0x89504E470D0A1A0A0000000D49484452000000F2000000EE0806000000037C5A4400001000494441547801ECFD05A01C55DAB60B5FA5EDDB3D3BEE09F11092E0EEEE6E21103440824342707777771F186470F7E01024EEB2B5BDABEABFAB99F9FEF79CEF9CF3CDEB33EF4CA5D7AEEAEAAA556B3DEBB9EFC77AEF98FC73FBA704FE2981BF7B09FC13C87FF74BF8CF09FC5302F04F20FF530BFE2981FF0112F82790FF072CE23FA7F04F09FC4F06F23F57F79F12F88791C03F81FC0FB3D4FF9CE8FF6409FC13C87FDFAB6B0C187042A45FBFA995835AA6D68DEC7142ABF64386344F1937B8E5C80D87B44C3D63BD5ED3AE1FD272D4F5839BA75C33A4E5C8E387351D357C70E394BE039A0EAFEF573DB57252EBC9B1714C75F8E7F6772D817F02F9EF63F98C61FD0EEE35BCF7A1C78DE87DF8D3237B4F796D4C9F296BC7F43BD2AFB1F3B91E55D1F641831B57AF37BED7E2CDB718FDC3F63B6FF4D91E7B6DFDDEDEFB6D73C99EFB6C7DC23EFB6F17B6E97BECBDCD0D3BECBED9B75B6C3BE1B7091B0C5B357A5C6B7BB4CACFC4063A85F5FB1C158CED794430AED7D44563FA4C7D6454CF29770FEF71C4E67F1FE2F9E728CD7F8AE06F4702C35B8FAC19D063FF49835BF7B962A3D1477CBCDBD6D3971D77F8C5C1C567DFE5CF3C65EF85575F35EDC6471E9DB3FBF37FB862AB575EBBB1E6FD4FEEE4832F6EE3F5F7AFE39997E770FF1333B8E9EE695C79D3A15C78D5BECCBE6C4F665DBA3BE75DB207E75FBEA7DEEFC3E5371CA06B8EE2DE4767F0E8F3E7F2C617D7F2F69737F2E6A7B7F1F27B37F2D4AB97F7BCE791F3F6BBF4DAE30E9F79EE816FCC39F3C1E0A4A937057B6C776E3071E4316B86F539F8F5C13D0FBC7560AF23FAB5B6EE1DFBDB91DE3FF648FE09E4FFC6F51FD0B06FFF71838E3C7FE3D127FCB2CBA667051B6F3C6AEDE9A71CFDC1D34FDE3BE34FAFDD35E19967AE69BEE1FA3339F39C2338ECD09DD97AEB0D18BE5E2B2D2D55D8AE45676781254BB22C5C98E1979F3BF9EEDB557CF1F962DE7FEF67DE7CF31BFEF4A7B9FCE10F1FF3F2CB9FF2A7D7BEE19DB7BFE3AD377FE0A30FE7F3DD77AB58B0A09D5F7E5BC592956BE8CEA7B1A236D50D950C19D1836D761ACDA1876FC1B9B30FE4CAAB8EE589A7E6F0CEBBB7D43EF3ECFD5B9C7EFA71476FB5F9985F37183634B3E5B853820903A72D5CAFF58899437A1C32683366DBFC73FB2F9780F95FFEC47FD0078671ECC01E078C5E7FD0A1A76E3FE9E86F4F9D724570F125537EB9F39EB3CE7BF299CBFB3FF5FC45DC78EB091C317553868D8A61090E6BD7C0575FE679EDA565DC7EEBC79C7BCE131C35F5660E3CF8120E38E83CF6DFFB0CF6DDE5740ED8E5B4723B78F7B3397CEF739976F0459C74C4559C3AF53ACE3AE1564E9B7623D3A75CC92953AFE6A423AFE2A8FD2FE0B03DCF65F7ED66B0D72EE7B15BB99DCD9EBB9FC341FBCEE2E829D770D6E90F72C565CFF3FC73DFF1E5DCB5AC5A055E000307C3E1532771F32DC7F3F0E3E7F3D0139770F783E7F59A75E16197EFB6C7063FC5366B2B0EEBB3DFB77D9AF69935A0D7613BF7EC7944CB3FE892FF974EFB9F40FECF13B7316CC071C3D71B30E5A02D27CFF87EA3B1FDDA0E3B74C72F2FBFEA9C2B9F7CFAD6E157DE3083DD77DF8AD163FA61BB0EF37E5EC17BEFFFC4138F7FC49CF31FE5A0032F60FB1D8EE6A083A771C2496773ED75B7F3CCF3AFF2CE3B9FF2C5DC1FF8F5D7A52C59BE967477866CA640315FA454F4C00F97D4C4326C0CC3C2084C2CCBC1361D0CC3C2D335C54249D719F8BE413E075D1D25D6ACCAB27C593B3FFFB4940FDEFB92679E7C897BEE7E94D366CCE2E0038E64A71D0FE080FD6670F6E9B771F7ADAFF1C6EB3F31EFA73524532E038734B1DB1E1B73F1A5C7F2D493D772DFBDD70F3FE9C443676FB3D5FACFF76FA9583462E0E1DFF5EF75F0653D1B0FD875D0A0A975FF7922FFC7ED395CF57FDCD9FF07CFBC6FF371BD470E3875AFFE4D875F367AD0118B37DDA4FFB7575E7BDC03F73E74CED07B1F3EDD38FDBC03D874EB01C4ABE0D79FE1B9177EE198A9B771E0BEE7B1DFDE6731EDE84B9833FB0E1EB8EF8F7CFEF9AF74759528C90C96FC221E594A74E0196D98D14E6A1A03FA0C8A337C5C2DE3366C66F36D87B0DB7E133878CA161C79EC0E1C7DE28E1C337D67A69FBE17C79DBA1BC79CB40B471DBF13D34EDA8D23F4F9EEBA76FB5D46B1C9E603183DBA89D6569778348B61766318792CD3C0365C1CB312D3AB22BDCEE5A7AFDB79E1C92FB8FAE2A738F9981B39EC800BD86AF31338E1D89B79E4E1CF9937CFC3B161FC847A8ED533AEBBF6585E78E11AEBC61B660CDB77EF89A7F5EC613C5BEC5AF2EBE05E7BBF31B075DFCB06F63C6013D8DBE2FFBAFDF3DDBF4102FF04F2BF4168FFF296918D07277AD7EFBBFDA0A6836E1AD4B7EECB9DB69DF4C4F5D79C7FDA9F5EBDABC7CD379FCCB6DB8C564C5BC9CF3F2EE5B1475FE69C73EE60C71D4F63A79D0EE19CB32F53DCFAA5ACEB4AB2D9806229A050CA1389426BEF5AD61BD987ED769CCC01076ECFF1271DC2AC59A772DD0D9772F75D3771C75D3773EB6D3772D1A5B3983DE774669C7902C71C7B28071CB2277BEEBD033BECBA25DBEFB8199B6F33992DB79ECCF63B6FC14EBB6CC9AE7B6DC73EFBEDCCBE07EDC649271FC18C994772D91533B8EF812B79FAD9DB79F4F19BB8F1A60B38F3EC63397ADAC1ECBEE736ECB4DBD66C306934B57515F884A452C2A3402693A17D5D9ED75FFF88F3CEBB4CAEF921ECBEDBA99C79FAAD3CF7F4BB7C3D772171A5C336D97818175D782C2FBFF42077DF796DC57EFB6CBFF9A0FE0DA7B976F18DA13DA3BFF5ADDFEFCE41BD0EDD72F0E02352FF52B6FF3CFEEB25F04F20FFF5B2FA5F57860AD7BBEE90CD47F49B72A355E32DD878F3812F5D78E5F1C73EF3E2ECEA0B2EDD938D37EF4975352CF90DEEB9F93DF6D97916BB6D3B834BCF7B9C171EFF98DF7E5A8DE1DB148B6982204DA52CF4A0217502DE18669EB91F37DD3E839BEE98CE45971FCE31276CCD51D3B6D367E31830B0919ACA24313B899775E95E1790E936E9EA0CE8E828D2D6F67B6B6F2FD0D9E197CFB7B79558BB26CFCA955D7CF5D5CFBCFAEA7B3CF7DC6BBCF7EE5CD272C9DD680927D689E1AC037B8DBC856EFA0C8E3279F3FE6CB7DB7A1C7ECC56B2E05B72E6850772DF93B379F0D9399C71E15E6CBA630FFA0CB348551749C41DE2D118BE67F1CB4FAB78EEA90FB860D69D1C76E0396CBFD5A9DC7CDD1BFCFC03B2F23079F240665F74384F3E7F3D375C7781B5E5A40D7A35C5AB8EB4D2DE9F82B6E282012D87BE3AB0DF913BF2CFED5F2501F35F75F53FF8C57D5B0F9930B8F781F7FBDDE9AF870D6E7AFDD8630E3CEEC69BAFA8BBE3CE0BD86DF70D64ADE0BB1FD772F7DD4F72C41173D8659703B9E6AA3BF8F1BB257253ABA5E80EA55289AAEA381B6D3A8A134F3E843917CDE0CA6BCEE38AABCF64FA8C83D97AFB31F4E99F225959C08D6548A47C72D9B5BCFFEEDB5C76D1151C7DE48902C8348E38F858A61C7A3CC71E753AC71F7B16271F3F9B1927CF61C649E773E271E7316DEAE91C75E4294C3BFA340E39F0788E3CEC644E9F7111D75C7917B7DCF810D75F733F77DEFEA8C8A448C9CBE0071902238369E771A345C5ED590CAB0BCF5C47349557CBE20BE889AA3C1B6E3698934F3B98EB6E3A8FABAE3F97F32F3C99638E3B80CDB7DC80FAE60A308A14354F4FF1FAF2E56DDC74D37DECB3D7E14C9D7209575CF904AFBFF61BB61CEACDD4CFF5371CC7FD0FDCC265979FC3FAE307D404A5B55B3BE4FED0AFD7818B5B5B0FB9B4F7D0A9CDFC73FB3F4AE09F40FE3F88A84F9FC3AAFAB51C7CC6E09EFB7F5F5FC5FBA346B51C7CC1C5D3FA3CF6FC65C651276EC6D8B12DAC5A895CC91F38FEE81B38709FD3B9E9FA17F8ECD3C57475990288811BB768ED9B62EB1DC773F69CA9DC78C7D99C7EDE41ECBCE7FA4C98DC97DEFD524452DDE0B4C93266E4B6E6297A4A4819369EE7829114393CCDB7DF2EC72F5453C826B58FD2BECE63C5A20C9D6B5C7EFB711D8B7FCBB0E8E7ACCE95685F6DA8F9AC5B59C2A6162F5745295B49211DC328D590EB4EF1C6AB5FF3C30F4BF0FD48B979BE8D69B8140B81E26403D334B10C934063F14B4574A41858E7CCDFADABED16E9D937C6C8F5EBD9718FD1CC38671F6EBC7326175E35955DF75D9F01C32B4954199A4F916C0E3EF9641EF7DDF512A79C701987EC7F2577DDFD29BF2C87D611B0C33E83B9E3C1F3B8EEE6D39934B117CDD56E6B3C084EB73BAC1F7B379D787763E3310DFCFD6FFF6933D092FCA7F5FD77DDF1B061C72607341F7E72DCE7EBB85DBA64D71D371B7AEB2DD7D8F7DC7539FBECB329A90AF8F8A3859C72CAB5ECBDD714669D7721EFBFFF11B96CA10C023F283272D4104E3CF528AEBD6136975F7706538FDB854DB71E46630F0BDF5A8BE974CB8A7710985D18566801A5ED4609CBB2B04C47E03229140A98325F071D7410B535F5E4F31EA611C12B09744114DB4A91E92CCAB5AD26EEA664F52D8292A17B7D303C1CF18065FB94BC1CF17814CFF388C75202AB29B73CE0AD37DFD3333CB9F8E0D8110C1C6CDBD67B8362B1A83EC27EFE45D388F95FAD44408EC0E8D499701E6D54D6048C9BD88FA9C7EFCD95D79DCB8597CC64E619D3D864B309186689643246A198E3E38F3FE6BA1BAEE7F029C7280177097F7CED73342C76DC65236EBEF1626EBDF11A0E3B684F926EA9A232EE1F9E72BC79CD4D07DED2ABD711FDF8E7F6BF49C0FCDFCEFC839FE839E084FE7D5BA7CD8C9AF6873BEDB2F1D5B32F38BEE7BD0F5EC925574CA55FFF1A5E7EE55B4E3AFE5E0EDBEF4E8E3CE412FEF4F2A764D3392CBBC4D8F5FB31EDC43D38E7FCC3B85196E5D22B8E679BED86D3DCC39765EAA2B236472958296BDB26D01852E80CB613E85E0FDB36310C0BAF6496C1689A2E8661943F8B8A4D36DA7464D985DD63AF6D88C60C722A3745634942AB595282CC936B9CCEAE21122F72D8917B70C6394771FAD94770CAE9FB73EA19FB31E38C03D948AE6C634B8C8EAEE5249276B9EFF9F37F259148E8F92178031145BE4C0286A1678B50F87FDD4C7D62EA5A59672B82EB46B14C478451205F48E3F9190C2BADD2541D9B6D359C99671EC45DF7CF61DA493B3165DAF66CB5FD7A446279962E59C507EFFC282B7D253B6E7516A71E77074F3CFA111515959C79EEAE3CF9CCF55C78D191ECB7FFE4CAFE7D2A8F31C87DD9ABD751D757F69A56AD01FCF3F5670984ABF1E7C37FEC5D7DEB61039B9B0FBCD5CAAD796FABAD465D7EE7ED57AC77E59587B3F7DEE31830A0853BEF7885ADB63E9059B32EE34FAFBDCB471F7F59065A2A1567A79DB7E5DEFB6E97C2CD62EBAD3767FD09E3709C089F7F3697B7DFFA50FB6F98F7E342D56AD3147396ACB641A9E0904AD4135A48CF2BCA02061858A0BAAFEF6BA7F8927053BC592876108D97586F542FB6DA6612E9EC3AA2D1A86AC85942202764E54CCBC7300BC4123EBBECBE119B6D3952C01DC296DBACCF469B8C668BAD2770CACCA3D48E2051E1C9DD6D275F6C17E0F2CA3E7797C7113ECED410C23E7DBF541E5378EEFFD47C0D386CE1758EE3108944705C03CBF6F0824EEC48062BD2A510A292CDB618CFFE07EECA8CD38EE3AE7B6E66EAD147D0D2D844349264FEFCE5BCF2EAFB5C7DF51DECB9D7A15C76E1E3343646D971A7D19C7DF6613CF6C84DECB9CB1615112B7F429D697DD7DA3CF5923E7D8E6DE29F1BFFF040EED77AFC88DECD873CDC5A657EB4DF9E938EBEE38E339BAEBEFA68468F7559BCD0E3BAAB5E65BF3DCFE6FA6B9F26CD8685E40000100049444154DB95249B2961BB79C64EACE5D8E9DB71FBBDB338E4D09D658D3C3EFEE0731E7DE025CE3CF95AA61D7911575EFC34575EF40CE79FF528A71D7F07D38EB8960BCE79984FDE594EBEAB92EE7693C0770902035FA5277C03CB72B02C4B96CED7798F68CCC5F3731856866C7E0D95D536D535710CD3C3755D59D02CA1FB1DF856D975AE6F8C5155EBE3992B04FE82801EF0F9E773F9F18779EAAFC498F1FD39E1E4FD319D0E5D67B2D9E61B02221103FCA0547E761004656087E3D087BFBF02A94AD8CA2AA3E3F21E81D6D133A0542A94C7512C78F8BEAF6705EAD52B8F334CA645A226D95C27966DD0DEDE816355E03A31F6DA773BAEB9E11CA69DB03713371C463215A3A33D4BE73A9B679FFA94EDB69CCE25739EE1971FBB686981CB2F3992471FBA9C03F7DDA0B9BE327F462C9FF962449F69A70F1BB6B7FBFB40FF317F862BF2DF3CF3FF9EC7F76D3EB5F7A0A613EE71FCEE37470CE9B9FF85E79D5A73E1ACE3D86AB3118A31E1CEDB9E63DF7D0FE0B65BEF61FEC26598864D34EA3079C331E54CF3B9E71FCB0E3B4DA2B222C6A2454BB8EACA1B9933FB1A29DF1BFCF4BDDCE75C9CCE36C874D944AC46F2E924EB96C3979F2EE1BCB36EE0B4532EE39B2F1753CC4770ED4A1C3B8EEF4BF90329BF1110C6B78661C85A66300C4320C9E148554DCB239EB0E9EA6E2F0325168B9541532A7AA4D3791450922F74ABAF82C018F0E5E73F71E94537A9B67B8192653FE89E1C9B6C3E9A9B6EBB80F32F98C90E3B6E2D373BA6BE2DDD534270D67D9EF694DDEDF2C1FFC78F5C2E831F14CAD7962DB13C11530933021B047CD3B4CBE32B16F34422313EFAF073669F7B05D34F388F87EF7F962FE5B5A07CC236DB6ECAACF36772DEEC53D96EA7CDA9A94FD1D6B98EB56B3A79EA899738E2D06339FFECBB58BB3A60F89046669D7D1077DC7A09438737374723A54B4BEDF1EF06F59A7208204AE21F6E33FFD1663CA4C799B5AD7547DF6E19ED737BF4B20EBBF0A2A36AEFBD7B0E3BEC3C8C7C06EEB9ED3DF6D8793AD75DF9381D1D2645BF48B22A60B36D8770DE454770FA398731724C2B559551328A8DEFB9F329CE10283FFBE0372246BDFA70A549AEAC9429C059E556F2D384AEAAEF1918A52809B781DF7E5AC345B36EE2A5E73F62D17C815296194C01AD841FE4F1FDD09A42105ADA5825C96415D96C114764E21B9EAC724AD71405BA9248204244892EDB8A118B54839FD0BE512412E10FCF7E2A73D9A84C7705AFBEFC3E21F093298BD65E150C1BD12A0007EA374B5189ADD0A50E5DE3305E0F6495434B1F82B1DCFE5F14C5B4C0304085718DC5533F1E4A70E37B260691F2F81D3B816546E9EA2870EF5D4F08BCF3F95959F6C71F7E9359675DC31933E6A8A67C33CB972D2ACBF6A419FB70E58DA7B0CFC19B2A3118574CDF4E366DF0C423AF73F0BE2770DB8D4FB34E801E37A999479EBB98E34FDB935EBD6B069432C5FB86B69CFCDD80A6E99BF10FB699FF48F3EDDB78DC149F8E2FEBAAADA376DD6D93AA1B6FB9983DF79E4C4585C99F5EFC91638F399FABAFBC9DE54B3BF16451E28A3DB7DB6913665F7812A79C76302304E054A5856106AC5CD6C69DB73EC6D38FBE8197AF94154F90CF423C9EC0300C4A5E81DFAD9527F737B44611812821D014A5E4168E5CCBEECE801BAFBB9F0FDEFD96F0D824562600F005688F104C11372EC228D2DD952711AF20AC4387EE7647C75A81D090A52E68098DF2F91040BFCC5BC6179FFEC6DC4F97F2E5274BF9FCE3F9527A5FCFAB62E9E2357476A6C9E6D244623EA69D25B4F09188A33E7C11832F20E6CBCF0D416D1886CEFF7FBFFE725D38D6F04A4B6141D84CD3523F94FBD44FED4B8472ABACACC6B6A394942330494129C6F2451DBCFAE207CC3C7516F7DFF758D90B69684A71E431FB70D11533D9E7A01D14D73B446251162D59C9CD37DFCF21071DCF538FBC2FCFC45368B32D0F3C743553A6EE4F326E0C0D4AD9D787F43CFEB9FE2D87F70CC7F48FD0FE2180DCBBE59831435A8F995B11CBDDD1D2839E77DD3B878B2E3F84018363CA9AC251532EE1F4D32EE3BBEF16E21B0ED952B712456354D39CCD7127EFCBC8F1CD3A2FAB19965A6455BBD605DC7CCD63BCFAFC5714333598410D816AB0F184AC74B60D3FC89248C408C2D8D7B3082D65A9E4972D96E35865A017F22559D224AE51CD5DB73EC11F9E7B8B42DEA29447D75B84C9AC3011E6FB26862C9B2DAB562C816585A0035BE02BFA5EF9BA62B1806507BACE64D5F21C575C723FE79C7E0B975C702FDD9D90885511A89F35AB7F8F4D2D53634384A27106E1BE9CD8F2B02CE37FE9BC61FCFF8F7F3F696A1736EDFEC52B047010FCFF4FFCFE3E3C1160982207B9DD61D20B334B2C6E72EC714752539B94FB9F4192C0B5E2908F534C57D2BE22C6630F7CA07AFC057CF4D1B722D3023DFB2739E4A82DB9F1EEB3D969AF49981130EC4AE6FFE62994798403F73E934F3E5843753D9C72E6B6DCF3C8856CB8E900D32F75EEA2477F35B065CA4CFE01B6FF7D65FE074DBA4F9FC3A2BD9BA6DE6095726FA612A551071FBA030F3E783DC3D6AB553C09B7DEF22C7BEC79389F7EF23D1DE92C25ADFCF0517DB9E092D338EDEC2369EEE91289A7297A6DB290391C65648B799377DFF89C0FDFFD1ED3AF2499A8A5ABAB4B96AD280FB44304309CED779E407DB345A222289F0FDD6A4B002C160281D5C7B65C49D9209F2BC958C5B0CD4A65645F62C1AFABE5225790EE2E90CDE465B95C81D3D2B5BF37C33031A4FEA6A9BD8E912B9ECDE670DD08F97C9E708B4412AC5ED92957D4D4A77142D086D7E555AECA66F3EA3FA673B62CB8C68B17DEF2EF6B818926FEFFD2874F24A2677979915B5EC02ED0D85CCDD06103E4B9B81A4349B9038507058BFAAA5E643A2D4A99046D6B0CAEB8F4169E7DFA15729A574CA5B27885CF6147EDC945579CC5A65B6C4024E91212DBC2F96B39EAC853B9E28A4758BABC40BF4131AEB87A0633661E468F16B7DAF4BA2F1FD272D487837A9EB4FEFFCB20FF479CD62AFC8F98C7FF3689A1434F5CCFCAF35D32963BBEB125A8BCE5EED94C3B790F9A7B59FCF0FD2AB6DBE2306EBDFE49BABB90059682B55473CE9CE95C7CE5294CDEA23F46740DBEBD06C3CA0AC4456C2B42774751CAE671D71D8FCA7246085DD9B0769BAAF2A8AC2B70FE45C730EBD22338F1F4DDB8FE8E199C31EB502AEA3434274F6058EA2B8A632705469788123F966509AC110A39839CC671D9853790EE32281522545536C8CDF57473F8F2F5236C60180686C06CE04060117113B2F4018984DC54103872C493163E690AA54E014161829FD7E731847F32D96E01A040484A8661E88EBFF6153E3F6C7FB9FE2FC7A10AA985802E7FA4F3865AF9188DCD2324B230EE36CC401E84435D5D0DE1B1611844227102DDBB7AF56A2A52550A3B4CCDDF917C93DC75FB33BCFCE227A4D336B144A5A65B60F4843E9C74DADE5C7CF551F4E86760987932DD018FDEF7367BEC781CCF3DF5193592F941476CC6B32F5FC3E8F55B755F7A623E9BFDA077CBF42B5A5B4F8EF13F7033FF07CE89BECDC71C955DDDFE7A22E2F7DB73F72D78F8D1DB1937A107DDE94019D33B38FC901349B77B52204B0A9FE5C8A3F7E1D2ABCE668B6DC65232DAC915D6603939012687271038962DE50A709D38F7DEFD08F2640598404A18232CAB14BD765A7BD632625C3F7C43D6DB5A4D654D89B1137A73CEACE3E9DBBF9162292D51FB526A5F7BC80A509665AA9F9200694B81232C5BD2A1F8F6271AEB7BB16AD56A81DC264C22A1E4962E226CBF03C0D2B13E531CEF7901816F90EECE51766B8D0CEB4F1CC4CEBB6DC8C021F5A42A1D4AB288618BC55DDC885C5EF5E7799EE6E7F0EFDFFEAC422178C34638BFB0853D87F3F344201AABFC83F04C5149B54C264341A185695A8431BFABBA732C96A0A8CC7BA070C4F0033C95B302AFC4A2458B88D80E5EA148A190D3F96E62150161BE62CEC5D339E6F8834855444032F08B3673CEBB4C1581AB58BB661DC9AA1857DF7429A79E7E8C3CA4845DF2BA6744ECD2A77DFB1EBD493896FF49EDCFABF03F634A03069C10E95577E40371C7BFA57FDF9A86ABAE3E87F32F3E94961E2EEFBEBD98FDF63E89C71E7E977C264EA8C82347F7E3C1C7AE608F7D37D04243577A298E5DC00DF5CE83A89390ED73F18B161137CECA956BF8ECB3CFA45005A22AFB144A59C2D24B51816DDF01B2E2BADAB66D0C2B90ABBE1C279667E8C816E65C3C835EFDEA2906694CD7A7E087F7E508C8631881002B40F9114C23C1D75FFD44674756E75C01C0074ABAC603A384B4155F77854D6FCA2F473177369B55C2AE0AC7B5E9D5B786B3CF3B86134ED94B21C209D43746B11D4FE3CC114F587841376E34005973023D57D6B0DCD15FFD231CD35FDABFBC497D86AEBA48028DB2FC89FAB61503DB568C5CD683C0C5C0A5BBABA063874019F9C030C8978A60DA65B926921102B39BEA3A1831BA915D779F84EDA4711D43EB1117AF4558B7AA83EECE2EEAEA536CB7E364EEBAEF72860EAFC12FB5E12863FFD2B39F71E09E67F1E13B8B48283979C0E11B73ED6DE74936298AB9F470AFDB7B6968EBB4D3CB63FC1FF2C3FC1F320FFAF69DD298748357A3F1EC412346F7B4AEBFF112B6D86A20EB56C345B3EF66E6F439CCFF650521E35756C5A5E84772C6D95365390362C922353521700A58A62F4019B2C01EB94C4920B6A5440932E9129DED39BA65F9C0C60F7539083F8BEBF3A44A276BF14A069E2C432E5750B92841E8DE7A410715D5306BCE4902554CD6BE9D1094959595FFCB02599623057728167C3EF9F88BF218C3EF450702312130C2A6DE428BEBEBC1FE9F9353E85C516452599528C7E961961CA388256F02AB934445911D77DE94C0E8C6760B6C3069A49E9D2797EB269C43B1A01D66F8E3DFD0C25B422184FBB0E9F82F16B9BC0FCF199A4B8090A9BD8165DA98A6A9CC793BB608083916BEE660DA862C73012762D2D5BD8644D2E49A6BE670E9A567D1B7772D81D745A0C45E575B974A502F30FBAC2B38F5C4395C76C18D7C33F727E2D108975F7101A79F7122D5F59522E3983C9A1CC74C3D9359E7DEACF9C2E89155DC75D795ECB4C3864AFEF909C32F5C3ABCCFD14FD70F3B36C9FF80EDDFB38A7F33D31FD078C244339F79275F5AB9C9BE876CCEF5779EC3C09151BEF921C369336EE60959E1749B4F653CC9461B0EE6922B4F608B1D0651DDEC1389FAE4B269BA3ADBC5E89ED45ADAE559D86694B89BC29535C9741649442A58B3B28D5CDE90A2D549E14AD84E25B99C2BC5F459B674ADC0AEFB8D08A96415250F4A52BE44852D57B040555D89030ED98A482CA7FB0256AFED2616A92B03B8B3BD0BDB76709C88FACB6118814A44DD22853C81B2CA48D9C1240472E849842DF404308B84E5A342314D2C6E633B26B63C02D775CB59E14814860CEF41249EA55264326EFD21382EEAC7C090654C266A40FDEA875EE6FFADE9EDFFD32B04E95FDAFFF6B90F65CF41E00DAFD1E8C3B17A7E9148C4C6304B924B9674A64DD7E5F4E822861388AE8A6015C8173BCBDE426BAF7A1A1AAB05E082C8318F6B5BA2CE80C69A4695D47EE4B71F3B58F063890FDF58C64567DDC999A75EC1975F7CABF8792457DE349BF537192A9947451C715E7BFE0B76DE7C1A5F7FBC92BE3D4CAEBEE6088E3D610FA21505916AE7EEF174E6FDFF097F572C5C3DFE9EB7013D8EDD2BE6161FAF489983CE9F7D1A279F32858A0A78EBED051C73CC74DE7AEB3D29AF8D657EA3AF75000010004944415417D977FF6D9879C651727393A4AA4D01AD0B3F2812967A1C3B22658B518E390383D07284F15B089E3031149EEFEACC96AD66777786EAEA5AC5B9524601A1B2B29695CBDB79E7AD4FC9676D118341A072942D507576AD054340AA31D878B3510C1CDC837CA193542A49182F0AB33A4EC90328EAD91E61FC8869E1683C1896A020E01980A93E0D1DCBE2CB28AB7F118E5CD740D786630BB3D6863A0BF761163D954A292ECFE979CDDC76E765DC70CB058C1E3B4809B0BC5C6C3DAFE80B5059F5AF67182289B0EF32F87C3D2C6CDAFD8B973E467E2D7A041AC59FF73A2C938CAE2FDF1BBEFF8B4AFD7ECE756D7C0D389467180387C7E15541E06BFE591CCD2BF410424047930E8659D07A41C43515CFDB84F7852DFCEAE7DA351DECB0ED6E9255043F9FC0F4AA2964A37CFFF5422EBDE86695A3AE08BBE69499C773C249876358394AC53C5D6D194E3EE10CEEBBEB153D0F8E9CB223F73F741BF54D31F5D13DD2324BEF0C1870F4A4F2CD7FA73FFE22F5BFCBE10FEB31ED4CDB68BF67BDB1CD3DEF79E07A76DF753C6D2BE192D9CF307DDA45B4ADCE134BF98C185FC7EC2B8EE4A0A95B12ABCC6308D4A1424A970882005F4D39235940037D48081A5F76229095309C12E8FA6290A7E01588BA6E39F952907BEA460C4CAB24852C12FE11BB07EE7B861FBE5D2A65A995C58B11280634AD40D77884D628917439F3EC53E4625748FD4522CA2C9B3AF294C8092DA565FB98A65DBECF37626024C87BDAE9435F40311D5B96BAC86AD583218AA1CF7D3F8AA54C784900B79C086D1D1D84F5655FB5195B618213CDD2A3779C9A4693C0EA928BED90CE8B344C70A2AE6669945BD87FD802337CA04FB899F27D0D9145D84C09CB909C4CC5C186C6ACDE08F784163874FD751D0A3582B2EDB4C2DBCBCDD37DA665512A05A0983CEE56B27CC96A793AF2404C47E702A29A9F1126B80A79027920C9948B617922DA126E3422C2C96B8E11013CA1F97B0486AD79581A4589B07FDBAEA07D8DCD8F5FADE5F863CEE28B4F3E67CBAD4772D36DA72BBC1A4C185674B495B84EB5FF534FB99FDF7E29326040ACFC2592EDB6194DD2C9F6378BFEF32D8D87EF5A1EF4DFE10FF3EF70CCE5210F6B9A32DB32BACFD872AB31C97B1E388FC183ABF9F6EB2C07EF7F22CF3CF10A99EE349640B8EFFE3B70CEF927A9BE3B8AF6EE2552E62C329472871543C692528A727704DAC910F37B0B15D9D7B12FAB9B16D04B849624954A505262A6542A60185263EDF3427048061137A918BAC86D373F4CBAD3A49877087F2531168BD39DEEA0B36B0DB6DCC8BAFA0A36DC687D020A388E81E71589441C72F98C923D391A1AEA74CEC31430420B167E532C97CB137EE531ADFAF2A2F9CBF14B269669CAFAE7749D455EC08CB831ED3D3A14C7BFFDE61764BB1D224E8DC68D5A01AF94A1A4ECB5A6896BD9186649EF33EA2720FC1E888541D88C5010A07710CE8B7013898827C2233CC3D4D84DED8DF2BE7CB2FC235425B5308986F6E5739261E095FB31D43B027A51B574DFD3BDE1573835C77CCE93EB1CD33506A167117E85B4AAAA8AEEEE6EC2E3AECE1CF158ADE696E0ABAF1672FD0D77611A2E8119500CB4964AE465B26D1822204B13E96C6BE7F9679F82204DAF5E159C79CED1CCBE603A894A17DB7678F9A5B754779ECEBC9F3A696DA9E4BAEBCF66CFBD77C02157571571EEEED970C8B1C0DFDDF61789FFDD0CBC4F9FC3A2FD7B1C72AB53B1F6B42927EE5471D9D5335045833F3CF70B271E773E4B16AFA650EC66C0900AE65C7C1C071CB42B5A3F3A3BD3A492B5E579FA4189783C2EE52896DF97FD4429AB565F87815A783A148D29654A10488B43F7BBB6B656EF2304A16512902CD3211E8911B12214F23E5EC9E6D79F9773F185D792EB366569AA40F17642A5956432218B12E0382663C78E22F03CC2F8D1D6FB6229A73E7D8D2FCE9041FD88C8AD34E562BA52CEBCDCF8845341A62DE00F4FBDC10D57DD866B4450F6954AC5DF9ECA5AB188A5FE8A58CA0A27DD161EBAFB656EB8FA295E7BE95B8C42152615D85612CB70741CC2D5C3220B7E178E9F512B60693C96DC12CBB7B07C13E184DFAD6D8940B2910828991625C3A2603A6A2E051142200B4C08DE3F3723D06D6AFC790BF0085BF836945B369B13B140E8AD84E187652530CD3861E22DE2C645C01EA611A5AAAA96F06BA9211975B7BBDC7AC3739C76F235187E25A5A2A135CECA73CA10386D0C1A51CD8E7B8EA1477F9BAA0693C99BAC4F39132E60178D3646ACDFC455D79F424D8347E8F5B4ADCDB3FF5EA770E76DEF91F7E1CC598795C19E8C7B3575B1AAEB06361E770E7F679BF9F734DE01034EA84892B8BFA1367AE8A9674C8D1D7FF23E144AF0D493EF71FACCF394B0CA96933E03073773DEF927967F7FD78DFA14A5259E5C3BDB8A48818C328042A5F2640D094D7059085A51439D850D1D873649162490524B63A47C3E55D51502A3552686A2D823EC236C1DA13BABF7213938569477DFF98CE79E799DCE36936CDA013F26A07BE5F8D70F0AAA7B2688B8510CC39255F1A44C399C2864729D0C1F3508C3CAE9FA4E2CCB1319B86455AE79E0DE2778E0CE27E9585720DB51A4229ED27C3B89466C4C5D5792B50DC722078195AB32BC29AB7CD5D5B7D1A17B43CB8E6112689EA56280A7F8183FC0D2EA07CA11E07B207222442B3AA9563ED4F5A178C2FBC2F7BFEFC37E4C5D6A96FBD325FFB757787F78EACF7B595DD4C2B91A1A43262320FFF971E839811E10FE324898780B4B548108A1AEB6995C064AF9284B167473EE59D7F0CA4B1FEB6A253F244BCBB2B4CE26613560FC0603B8EEA6594C3B714FAEBDF11CEEB9FF5A59D89D94F788E0FBBEA655224C68D63638DC7CDBC56CBCE9183C3F473EE773DB2DF773F9E58FD1DE06DBED30962BAE9C4555D2B1ED52F1DC412D275DB9D9667F3FFF6BC69FA5CDDFFCD6B7EF498D763A78226A17F6BEF8E233A3FBEDBF1DEDED70F105B7CB02DE801B3129786BD87ABB719C37E7787AF4AA249E34C8E63AA8AA4ECA92C6085D504356C9903D0ACB366EC4A2BC4999C0D761492DDC6B17BEA454D94C514A1127FC32425D5D357D07F4C2373C648C9079C0B21C92C924551551259732228D3C3137C5C3F7BDC88D573F4AB63D25C3568763A68847135846A032D8CF65252BFA01BE6560275C7CB988A9FA2863260CC237BB30AC0C86DC5F5FCA68FA0EAB1677621613D87E2571B7162F1F2119AD249DED1619E4B0221AB75BC254DC1E4B4429E163BA862AD5190A4616DF288069A84F17D38A63D9092C2BA6673978968567AA857BC3C4530B64697F6FFCAFCD407D063E965A18335B41F851090CEFCF4D63D03520B5127811111A8603F214344BED6DC2AF9EFEE573C33070B56E9E08352B8047DC84ACADCF6FBF2E66F9D2349F7F329FB3CEBC866FBF59463E87C82F4158DACBE5D3242A7CA61CBD17B32F3A19279EC18EE635DF2C9184666E76E31B798DC910E02B955C0CA8A84AE9F302279D7228474EDD55F717C9E53B79EAB13F72F6193720D13069839EDC7AFB05F4E8299FA8D475EAA2EF575CC7DFC966FE3D8CB377EF839AE95EF7687D9DB9CD8D37CE5109A90F6B57C2ECB3AFE3B9A7DF1440AA31AC3C7BEFB739A79C7628F54D11422B955559C98D58747777D29DEED4547D2CB98566E8165BA6D85A0AA8B3E5970046B9E99C21850C1511B30CE252D1C3D2F51555D132DB97FC2E2CBB846906A4CBFD52B6B6D9EE2CAE1BC734E2727593BCFDC657DC78DDA37CF8EE3C329D713AD65A7CFAD18FBCFCC737C986DF7B566C6C989E14AD1BA478871EBE0F0D8D95985689F0CB1D218803DF92B58E70C45187326CF42052750E9EDB45D15A43DE58851BEB2EB75832AB7D460496A277FF5A36D96C1C272B7B5B5D1B271A3308935881E255537337B064954B1472458DD5C1904C7480610480AFF697972991D86AA6C04BB9D902B1AD4B1C4FE7B437CA72327443D8B4C3D48FF083DF5BD867A004963A01793B612EC0D0730CC90ED14D26D385EDF8C4131111619E78AC924F3FFE96A38E38958BE6DCC4D2C51D1044701C87EECC5AEC488EADB6599F0B2E9A29D29E4826BF4AE3CF11261E0D119F1BD1D34ADD8AFFB39223A4BB4B9AAB8B65C6145E68EF14D87DAF2D9972CC1E84563AABD0E5DDD73FE68843CE63D94A8F81C3635C71CD990C1BDE40CCCD1FDBDA70F86DE3C6FDEDFFB7B3A1D4F9ABB6FFA68BFAB71CDB3352329FEE3730BED9038F5FCA7AE39B58DB06D3A75DCA3B2FFF86E95597ADDB59E71ECB41876F0BD63A30BBE53E178946E3845F9248A622C41302805F28CFC230A4C88A0943573454C4DF1B185252CA8A1CA04ECACD9295CA1772520A297EB18BF1EB0F2F7FB1A264A4A59EDD24928E94A680A9B82E1EADA6903635A6B8F6EAC14BF0CE6B5F71D5C50F32E5C0F339F2C0595C76D1FDFC3A6F75796C5E314350CC12770C36DC60243B6EB319785902C50B61FC58C81904B28CA66BD07B482D675F7634D73D702AB73F753A773C7F16D73F7022F73C7C0EB72A3B7BFF431772DF831771D955D3B9F2DAD3CB499E891307E33A9AB332EEE1B37CB994A8997AEF88ACA2AE8B5F32D40202BF04410943B33204304B38B41456D89E232FC0C6F6D474CEF5206C9112382547B1750C43F3C48F812CAF662DB9852F5D20720ACB4981A179922124AB7CA15BC05327A64F482E6E44FD443C3ABB974AC6458A0553C9428BA2BC8F921753E8502192EC16D9B5D3D0ECB2F31E6339F1D4BD1830B841FDE4485544306D837685371806E97497FAF104EC407A512216ADD0BAA658B2B09BF675455DEB809D63C7DD37E0B4338EA05AEB173323B2FEBF32E5A899FCB2B88BD11B3573C39DE792A8ECA42AE24DED5C6ADCCEDFF866FE2D8F6F68EFE9CD4ED0FD68FFBEB5132FBCF4146A9A23AC6EEB62E68CF3F8FECBDFA4F3010D8DD5CC38FD18266D3812C314E06C294349D94CDBFC7D216311D2990EB17D9A68D4C697B286492647250FB034FD5004613374FCBFBF32990CC964B4AC1C9E1243A1521E75F40144624529455EFD169046128944451EE0D811B987084071F023DA57B26E7581B63501F974427133D86625BE2C5A8087E3141939B20F871DB137E1DFD0725D8B2008B0CC2811B7429F4795A8EBC616D843CB5A5B179782D984BF17DDAF7F0F6AEB2AE9D1DC2CAB1328A6F459BD720DF37EFC998F3EF8942F3EFF9EF7DEFC9A0FDFFE89CF3E5CC0DC4F96F0DD974B99F7DD6A96CECFB276B9943D5B8997D378F22911480C4A5101D305594143E3270467796F63AA365E96902C2B61338BE5B7FFD71FBEDEAA892820DC97341F4F84A4A679954A02B8AE085FE13C3D114820F2B01D4B3834243B9F9492927EC911394A96A5126E34A0DFC03A0E397C07A61EBB07A96A4F221760559528A87250F28A22D498D63FD03A0592158A83F38463CCE5B2AC5AB586638F3985A38E3C99AB2EBF8D1FBE5B803A60DC98E15C74C199F4EED520393B2C5CB49C934E3E9BAFBE5E49B23ACED3CF3EC0E0410DD4248CC3FA551D7527EC6DF137BA997FA3E36278EBC9354129FD484B8FC4E43089B1C14683E8CE153865FA657CFCD17C1C01B55EB5D139174D5169698016B12470D862DF38A135F30558CBF6B5A039C2BD69063A2E48A1F2529840D7186A5A17C57184AD2C887F290E5F677C6C01AB50CAEBDE1C8EE2D010C8ADBDAAB8EC8A73147F81218B8994BEF4679D0E9359A6E50BD41E8114D75392CD12E3078AC34B25AF7CBD8180E247B12D97DE1F636AF6000010004944415483EA38E9CCC368EC9920AA983E1F5A64D322CC8287D7E533812C7615D98E808E9579167EBF8EEF3F5CC29F9EFA82DBAE788AB3A6DFC4C17B9FC3C17B9D2D8B3F87538FBD92734FBD910BCFBD8BF3CFBC874BCE7B8A0BCF7A860BCE08DBD39C7DF203CC987607D30EBB8123F6BD8CFD773F8719C75DCF75973EC3938F7CC4076FCFE7E71FDA443C1E5D6994FDB5413175B660C895B7299826394364E966F09C6E892E2DB8760119C93F836507650FC5F77D2CCB21972D89CC925AAF3845F51126DB02850B81ACBDEF497AB64DA0F7882C4C2386CC3F0511268ABB0D35F123A1BCA7CFD89F3DF7DB44BE4207B6D6012BA7E76431351EC776F1BCBC483A8FE59822D712252D88A5F5B7E49164B21D64D205325D36AFFFF13B2E9E752F4F3CF43659794F2347F6E3F433A7D0BB5FA5EEB5F8F9E74EF6DDFF747EFDAD93FA9618B7DE71298D2D26B6913F72786BFF6BF91BDDCCBFC57135361E9CF0E9BABBA13EB6E995D7CEA6DF901ABEFC7C21474F9949F8BF36840AD0AB5F3DE7CC39969E2AEC1B76278E6BC872569695C25055D054F62297EF86B265E05F6C01BF9F0BA71E3683F2568EF5C2A3F05CB80F9B8F2F8BE1852EB9FA0915C371437017193CAC07E1DF6BAE6DB0A458190C4BCD2C50924285A4117E6532A040784FA198261235314C5F445290E5ED209E842DB6DD4089B9197219ABF4795464E190CF4531A9A5ABDDE6B53F7ECEDDB73CCD1517DDC619D32F61FA31E773CAB1739873F675DC75D3E33CFFD4BB7CF3F55256ADF595F0AA917DAFA6E025C89522640A16B94254EFABF4BC6A1D872D45AE5841A69424AB7DD8BABA23FCF0FD6AFEF8D2E7DC73D71F9975DE4D1C3BED3CA64E3D83D3665EC4AC73AFE18ACBEFE483F7E6B17C495E71630F79E092B397C42BC94A9B9604151089B8580A4372B91C9595954454D7CEAAD4944A5509CC45595A48242AE8ECC8502CFA384E4CA416CED71769057A1FD5DA19EAC3A4AB7B8DE413500ADAD952F1F00D375FC8D0F57A29CFB19ACAAA386192CA76201275D4874DF84DBB30860EFF2E58489EB1588C8818A010FE8695615391AAD4751A9F91D4D853AC5B65F0D07DAF72E1F937D2D19E5602B307E7CE9ACED061FD44468E4A7B31669C7C313F7CDB455DB3C565D7CC61D4D8FE1A77FBB4DE0D275FC9DFE066FEAD8D699C120BD5B6756745B5B7EB39738E63D898067EF92DA3D8F25E7EFDBE93CE75DD8C58AF3FA79E7938FD8757114B16C1CC96E3A84C3AA7E918D86279CFCFE3BAB2263A23B3A19F969AA116BE02FDF8DDE22268A177083E284B8D96BCDC04DC10F04EB9A60B5E50A2E41709E44EE64B5D9876960993FB71F98DC7B2C166F514AD65E06488C62C813943A1D4015617A5A08D784AF719DD74A59711AB2C32627C33071DB51927CDD897DAFA38F9ACC7BAD5253EFD60112F3DF73DA79F723B07EF771E575DF624CF3CF529AFBF3AAFAC54EB563A143215047283ED2049249AA2E044294423C8B8D02112C9B945FC946650096655809F504B06780901261E908B17D44A64E21EB98847296282EBE2C995C7AE00AB46A06A60ED5A8F9F7F5CCDA71FFDC6076FFDC225E7DECBD1075DCCD1075CCC93F77CCAC7AF2CA3D85647AE2B045394F0CB2AA61121E226CAE0289504563B261017300C8B82128625D5A94BAA63590271B1E063E999D1683D6EA49A8CBCADC0F2644DB3242B2CAAEB7D25EBF6E3E8E376A7AED12594BDADFB4AA5122158432B9E93DC02DF2111AFA6A0BC82653938B688A0B35DE4E0934CD492CF80638858EC14AE9DC008A2F8A51841AE9A2F3E592C577A360B162DA3B56F1DB3CE3F91B12AFF45B059F8731B871F3A93CFBE5CCE9051B59C7BC9745AFBC52DC7CA9ED2AFE5A4F3F81BDBCCBFB1F1D0B1A474793412EC79FD8D17B1F9D68358AA38EE94E9B399FBF90272699FB1630772D6B9C7C915EA41C1F3E94EA729168BC4625129B6453AD3A929F9442211426522749B438096F7B63E33D4F40A812AA790F25EEF432087ED7F59E6F05C50B6C8E1916DEBDE3F7FE6BA36252F8B6165696E8D73EAE98771FD4DE7B3EB9E1B93A8C813586D4413390CBB03CBD578AC4EDC584E899A2DB9E2AAF3396FD64C76DB7D5B59966EDE7FF323CE3AF5024E3E6136975D7C07375CFB20EFBFFF1385628A74DE212717BC2805F4DC244581246745C83B11482588D45551D7AF99DE52BE511B8F65C3ED3729B7919347D24F2E63FF517D19BDF17A8CDA6404A3371DC9884D87B3DEC6BFB7E11B0D63B0DA90C9C318B6F118066C309CEA01AD949231D2CA40754B99F37614222916AD58876F45359F043FFFBC9CFBEF7D96CB2EBD8763A69CCB69A75CC61F9EFD506B1327F0529260858012C1202A8E94CC7426127104569BB084572CE524D3828EF3026DA1BC766175C1760291634132CD307C64CFF2EF716FBBE3FA84B5E2B6F6654422367E5012404BC46349426B1F716378D281B0596684881B259FCF0BC055B84E82B6B505CCA0867BEF7E9AAECE82BC8174B8948449D06CC6C7322A58B13CCDA93367B3764DA7EE379939F32806281E8F6ACCE19F3E9E3963365FCE5D4DFF21155C73E36C6AEB4C2362E54E1FDAF39869E5CEFE467EFC4D017968EFA9E7565670DCD9E71CE70C1DDECCEA5570CE19D7B2E0A72EBC8245DF5E8D9C78CADEA4AA0A3CF7DCEB9C7FDE2D3C70EF8B5AB07C599CA10B1B4FD858365AB40C8E1D973259FA2C9CE69F5B0868A9993E00C3D351A9DC286F7FB926DC974F4851BCB205B04345366CF2395D6F1852BA00C3F2CBF63C12B7E933B086438FDA9E1BEF3A936B6E399599671DC0B413F662C6194770CDF5E771F703D772F28CA3686CAAE4CBAFBEE6D65B1EE198C3CFE2BA4BEE67DEDC15AC5E9021DB6E1075AB450215740752F298412E5E229F2A51AAB749289EEE2F508EDD7563466CBF21FD371CC1D8ADC73368FDBEB40E6D2CB75EC37AD163704F5A06F4A075700F9A754FAFA1F5F41C5E4BCF6175F418564FF3F07A7A8CA8A769543D83B61A4EC3A4565A37EECBF83D27B3D5113BB2C97EDB3274CB890C9C3C8EAA41228AB1BD715A02D2CE4A8A896E0A91223939F2ABD696F8E9FB2CD75FF62C274DBB8A5967DECE8BCF7E4A7787ADF81342F99BA64946B56EDBF131ED22C552378191255165134900569ACA6A1727A27916D7880C2773C63947D27F502D9819DA3A57124D98E57B2D4B7D3A51C258DBD45AE8022CC3C493ABEEDA1172AAF987C46DE8B342D6A62AD193D75FF94AED4BA256B5C28298C0EA635B594CB380EFFBE4157E747746A467578B885C5A7AD89C75F6810C1D5EADCF33AC5C96E7D4532E66D1920C43D64B31FBC213A8A90BE241B178D1809EC76FAB19FC4DBCCCBF8951681043FB1F7D48B1B4EE94D3CF39DED9739FF5310D38FBF40BF9E2A3AFB14D8B96C60AAEBDFE62FAF6EBCD634F3CCB2DB73CC057CA5C3FFEE88B8A13E71132B42B17B128EBECFB01B168125F9961F87F9862F02FCFF9FC6E95B527DCC2CFC2161E5376D30325AA8A72050D1C2DAE4968E97D2981AFF83908021CC7C48D96087FFFB7BEC9A6EF806A369485DC7B9FDDD872CB2D193060B02C90CF6DB7DEC921871ECD25175DCF8B2FBCCBF29539DAD21666AC9EBC15216D18AC29A4E934F2E40562A3268E559FA276600BBD46F7A74520ADE8554545AF5A7A8D1CC8984DC6336A83610C1EDE9BE6BE1554D41A44156A54569B8ABBA3D4355A3A97A6A2214D55439ECAFA12C95A8B54ADA373116A1A63F8914E223579AA7BF8442ADB89547551DFD365D8C8BE8C9D349C6D76DC80DDF6DD90D3CFDB979BEE9EC15E078CC7B796C8D55D27506608BF3516712B58BC700D5F7CF62337DDF000C71C751657CA62CFFFA503AF90C20C2A29E42C8A85809ADA2A62718B8EAE1572A7570BA0693ABA17128967E5691DA3ACF45ED4D49B64F3EB70DC808ACA18D95C37E94C1BB60381ACB2E779D8B62B99160448AD8AE45F28E608B7682441BACBC3523C3CEFC725E56F6F8525AD204CA869DD33996EC29650DD3AFC73BFBEB2E3C57C84F06F7FCD3AEF4202E5351A9AA3E5DF1F6F684AE21561E5924EA61E75A2C21FD876FB2172C14FC53073D54131775D6BBFA30786CFFDEF6EE67FF700C2E70F683A621F8B8EAB0F3C6CA7AABDF61F437B17CC3AE3013E7DF7171C3F4775658ED3CE3C887885C15B6FCCE389473EA39073C9658BD4D735D0BB577F2C33865712CB3B55E04705B6B0E7707ABE0EC256D23E6CDAA1F381837C60BD09D43C0CED0C2DF45F9A4E965FBE6E3545240501D93422C463292272712D99075BEE76D1CF510AB2F86A6179CA0F724422110C2BCEF2E559DE5792E8F24B1FE08C53AFE5B9A73EA2ABCD2511ED4136E328031BC7ABA8629532BD5D952E76AF6A227D6B490E68A66A602F92BD5A18307E1C35BD7A63554404B208D5CD5554D625B1A4BCD95C9AB6D5CBA1D84EC2CD118F76529DCA31B07F9C51C32B18D037A06F9F2CFDD4FAF4F5E8D9C31421C6D46AE8D9DC4CBFD60686F44832B41906356569A95CC9B09E453618966282ACF6B09E71C60CAE60C2C818E3469668AC9BC71EBBB75099F885FE3D7D9A450CADAD26BEB99A68A228B075934F1B74AE3579F78D5F38FDE49BB878F6C38AFD97D3B62A9C773383068C60C8904144A2BE720725DD9767C2A4019C7FF1316CBCC590F27BCC2C55D5718AC50261F22CFCEA6B321923FCE588F0CB38D1B8964EE41A89C40854BA2A14BB096BD4A98A187965C9237605DF7DBD908B2EBC5A402CE297F25A9F927442CF73532462152AE9754A5E316CC3C109A25A8F12BFFEB298EF7F982F727149561A5C72E9190C965763F8CA612CCD32F3A40B58B716266D3488B32E984E75A333D82E951EEFD76F6A25FFCD9BF9DFFC7C06B54CDD286A79176FBDCDC4DA73CF3B94F64E38F3CC9BF8D3AB1F61FA0EAD3D6BB9EEBA39AC37B23F3FFE388FABAFBA837C26826BA564A91DB6DB7E5BFA0FE88D6D45087C5B0B52248C9962D184F6C5FFDBF4FEE574C3E3B019BA266CE1B10EFFF212A8C190329508FBB24C47FD79656508E3B090CD317C5CD7C43002824057FB31E47BD2B6D2E3E947FFC4C1FB1E47F8EDA43FBDF6293FCF5F45490A5692C558532C51AC4850D1BF17A97E3DE821EBDA7FC248AAC2BAB0E2D48641AD54F5AAA7A6673DD1EA08D1CA8894DEC1B48A8AF5564B99966A5C5D5409DC3D5547EFDD5CCDB07E4D6C3072009B4F1ECA48B9F94B7EFD9C9BAE3D9F21FDEA18D2BF9A217DE30CE81565404B15039BAA18D29262786B84F55A8B8CE8D1CDA4E11E5B8E8BB1D5844A268F48B1F1E816B69E3C90ED3719C6D8F56AA8AF5EA7D8731989F872CD773993371CCAF4930E63CB2D47515DE771ED8D6772E8941DA8ACB7B013929BE4B77A6D8E37DFFA9A8B2EB89D03F63D9EEBAEBE0FD7A9E482D91771E51517B0FFFEDB2BEC38970B2E3B591E404FAC488EA2970133209DEEC6B22CCC50B6F27CF2B98CD6C1950C7C813B8BE35884B1B5617AB2DCBAC584F0EBB4A582CB92855D9C75C6A52C5ED04E316F1215E04D7D6E5A60E8209BCF1189B97A564E44902374EF2331AFFCCDB1652B962AB1E9E389A07BF6AEE18A2BCEA357CF7A2C6CE67EF10307ED7F2CD92CECBDEF78F6D96F7B5C333FBA942FDDC17FF3A6E9FDF78D60488FE306057EE1D6711B0CEF3FEBFC93CA71D5D5173FC3076FFF40AE50225A6173CA99C750599760C5F26EE6CCBE8A52C12374BB73D9BC40643374781F2CB7443E74AD0C87484474AD29E5E5A25AB274104ED186F0ADD3E82700001000494441548B0DE5F8387CAF0BC297DE07B85A4C3543970898C19F5BF83152C6881BD3C2E5B1749BAD1F9ED8DD52192922373E74AB0BF2BD3C25D38252051DAB6C1EBFF77DCE9F7917775CF307CC429D2C429482FA2944D4635D84C6F103E92DE5EFB9D518DC610D34ACD742AAB512431639D6504DA44EC74997EA966A9AFBD4D0BB6F2D8D4D317AB6D43072585F36183B9431C3FB3158E77B35C4E8AFEB46F46E65CC80FE8CE8D34ABF8628D591225FBEF716C5759D7CF8CA47F4AC6AA2310183C27E9216E3FBD4335AAEF4A8D62EFA57FD46DFAA9F69B0BF22E97D4265F00D35F67C5AE21DD447F344837554458BE2ACD5024F9A5822E0A8E30EE7FD8FDFE38147EFE1D9E71F66E49826FA0D353878DA242EBCFE288E99B93BFD556D08921E45C3C027414621C4EBAF7CC259332E5642EF36CDA79E7D0584D67E3122C99C1CDA0C9E611258512C79339812B8D622625B94043C4B75670B073C5B1FE99C2A08965CEF824A7B8E6BC93BF3B08C0A81B89B0B67DF8259AA21C8A7742E45A968A94F8B20286258057CB3282FCAC789C31E076EC679974CE5F853F6E1F8930F64FC8461446336E177074C2720AAFCC4E9E74CA341045854D8B668C11AF57F035E098E99BA33071EB823AE91D97B70CFFFDEDF9832F96FDA86D51F9BB4FCD28DFD07360EBFF8F299445C78EAF1B778E90FAF92CB64894B094E51A2A8556501DFF478E4B167E9EA08F03D07C78E924854D2DDADC5F78A8A95728A996CC298552B2D8B01862949E3E920DCCB3FE62FDBBF3836FE721CEEC3EBFED2C2F7BF5F1FBA76B66DE20505914B17D535298A5A45AF14502AD872CB2AC877BABCF5DA5C8E39FA1CEEB8F36959DF35E28D0AB28649CE4640ADA6CFC87E340F6926D118235AE752DBB38ABE435B69EC5941B35A4BCF1A7AF5AE67409F16860FEAC5E8C1BD182FE0F66BAA6054FF46D61FD69B713A3FA26F0B23FA3533A8B59A9E22B8EAB82917D127E922852A92E9584DD7EA95AC59BA0E2BEFF2F2B32FE37567892AEE26BF92F5FA57521B5F4BCAFD85F4BA77B04ABF524AFF86EDAF22E174E01716D2DD36578AFA1D4E741181BF884CF772B5A21246F5AC5D1BF0C0FDCFB1A962FF85CB16E2266DD6752C03B38364459621C32AD97CEBC19C35EB7001633FC66D38122F0289BA7ADA3305162C5EC3DB6F7FCEF4E9E7F0F8A32FD0B12E4F3E0BB695A018862F96AD045787ACAC8B6959B2BE05A20A65226E12AF606009CC8E1DD1FAFA046640241A2FDF1F756BF9F1FB255C7EC96DFCFCD3723ADB3CF599A254B4D5C053E92B5030D39D6B57BF79AAE4391C73FCFEF2227661D22643D97ABBF515FF6EA8185EF778592211DDE7A505F875F41D50CBF4538ED4DA2741E4FFDA2BEF71FDD54F129460DAB1FBB1C184A1F8D9EC99035B4EDE8AFFA6CDFC6F7A2E39BBF3CA544D61EBF32F3A9EBA460833D437DD702F9D5D6BB1A31D4C3D7E3B868FA9C655D9C61358DF7DE723022FAE85AC16D02DB9981992C90ADADBD23A6F68D13413812D10B71B561E8C82165B92368A3A0E5B417B35D907CA9BAF9F250CF218A1929B79089B32D908E00AC1085B2295A4E417350E538A53A4AD631DD1788C4231C00A2A58F85D8ED3A75DC55517DF477B878F178B914B1AAC8D7692ADF7A81D55479F89BD19BED11025A606316EDC40268D1CC44672A7375C6F0013554E9B3076001346F566FDE12DAC3FA89171BDEB18D95CC1B0DA0413E5D66D32B0171B0BC463E56E0F6FA964688F2A063755D15A17A7B9A582BAFA84C62E391819119ACB534FBC449F96514C397C0645D55A9F79FA09508DB932E5631A0B15CB4A96E6C7607DAFD97712495591CE39E4946328496E457B39EB8AEF317FF95374F9DFB3AA6389C0D49F375F5BC3D9331E55D2A79257FFF41E39297CCE2FB070F9727EFB6D9148C12012748B28320C1960B2C5167D38FAC43D38EFD2990C99381C2F19A1144FD0E545F9757E8EC71EFA8899D36EE6CD177E96E86B4414D5940A45E94325D962B708B3200235B104F292AC6A46252353245E149176673B715D5704A37530AA59B934C3B557DCC5B285ED827A9254B28640F18EE338026504D3763164DD9329878A6A38F7FCA96CB3E32811464606618DC0ED93D0F872F96E72B96E9C888761E5B4D7186863F8A81E9C78F261D8B2D2BEE794BF50F2F107ABA84EC14D379D47636B45DCB44BD7D4D49C50C17FC366FE373C931ECD079FDCD25271E81153F661D4985656AF2E72C461D315FBA5254C9BED779AC496DB8CA3B6DED122062C58F81B25B9B48851B3D934B168421639416815172E582E0B2D450EC1271007524D233C0EFC3F4F2DDCABFD19A0BF9FD4FB10D0BAEEF7F7FA29F75748D5C15F5EA1684C2DB214AAE8E91951226E52E390F27499B4AD33B8FACAFB38F1987359BE5826C58893F7D46F34A0DF7A3D38F0983D9876FAA1EC72C0E66CB3D34436DA743D369C3894C9A307B2FED05E8CEC51CBA0FA2463FBF660BC401A827AF3B183D94AF5DCAD270C67CB7143D874745F06F7686080E2E01E5511AA220129A744CAF549450D923153249615D164298A6C428F64D5EA653CF3EC532C5CB0980FDEFD801E4DCD7C3BF773C9AA934C7A21ED5D5F280CF99ED5AB7EC0B66D7E99D7CECD37BCA632DEA7DC73D77B7CFF7D07EDDD064203D14ACA80729C04538E385709A42E7AB54E62FFFD8E65EB6DB6A1B6A99AC99B6FCE3EFB1FC21BAF7DC29C732E5638E109CC5D38ACA4B62E8B9BE8C2AE28B0E761BB32FD7CC5C292815919A1E446280671962DC971C7CD4F11FE26DBCF3FACA0244249779670F54C4C97782245A7E2E540963A5525A07BC82BB3A94AD6232C13779BCB7F8CEFCC9957F1CB4F6B44040E608B6833787E967CA18B80A212659D94BC1C6ED463CA31FB31724C2FB0DA05F0ACC2051DDA255D9B16A035FEA889E715CACD973B1EF663CA388C16E9EEB1D7F668281A83C905B32EE5BB6F96515905E7CD9989E5E4D713B0AFD200FECB5FE67FF5139B1B0EDE3665DB73C68E1D143D62CA765A15B8F8821B59F0DB6A5C27266BE771E4D4BDE45A5B74747488552D5A5B5BD962EBF589263354D75972983BC9E5BBB438DDFC3C6F81AC4C4442F7B4083E08B08619C8CD3640F69BC0D63E9CA6012158098F75EACF200EA4724110D167FFB2B932CA76B9C5A229E2B12A3AA45CF97C0CDB6AE1C3F71731F5C88B78EDE56FA52209D6A63B51784EA3B2CEB32F3C99F32F3A811D761CC7B65B0F63B7ED27B0ED6623D86283FE6C36A6379387F5645CDF7AC6F4AE6562DF2686D75530BCB682A13511FA55DAF448800EE50A6B2E2290EA5484A86B611A250CB308A6A7C197D47C79129AA714CD3002915B05061AB759A0A2D6E69C592772DA19C73172D410FAF46ED1B8BBC05A21607E45602C231169A2D8D58F734F7F9147EE5FC683F72CA6909EC40FDF54F2FCD30B59B9BC12C3E8A7A45325D19894DEA8E3C5973EE0C30FBF64E9B2657245B7A0DFC0DE0C1EB61EDF7DBF889F7F5C4B3193E0D3773F27C8E571CD0C097953F58AD9935506F11A68E89B60DBFD36E6909376A3CFE806DABD3578B6413663F0C17BDF72D2B1B379F3956F300B3502A98DE1B9BFC7AA2E1A773739E5416C2B463E6DE2E52AB0BC4696FEE671CECC1B58BD0452911E029821D9947022450C2B8B2BF2332D4F608B6B1E01A7CC9CC636DB4F96B5D79AD945F5DF414046B49E15F8BB40DE99E31A18806DBA782513CB8C615A06B6EB71C861BBB3D32E1BEB38CFBAB65522AF4B59BB1CB6D8AA85438FDC59E141DB94FEBD8E3B51B7FF97BECCFFCAA7F569DAAF4F632A717B535D2279EAC927A210885B6F7A8557FEF80115A96AFAF5EFCD2DB75E2BAB1C2D33AB6BD7801F2799A8E2D8E30FE391C76FE1A24B4F9710B312BE143655C5E285ABE868CFE1FB3E86145A374008589597022902DA13583A6703FF72BA81DE87CDD75EE743C0975B78ADDE8740570B3C08BF15640735AC5EEA71E9F9B771C9F9B7906E17887C13CBF51831B63F975F378B871EBE8E4D371949EFD60443FA56D3B336425DCCA3CACC93F04BC4A52E29B344A5ED53EDAA893B2A34930A8D20A6F1872DAA07468C02AE55C296027AB2B4A55201CF2B629A26AE63696F8BE00C9D0B702C13BFE491575E214CC654542455DE19C0FDF7DFCB35D75CC37D773FCCC40D3606C921DD95D193346EB986AB974739E9B81BC97635B0EFBE3338EDB4EB58B5D2E1F9E7BE52AC99E782390F72FB6DAF30FFD71C871D7EAAE2F7416CBCC9866CB7E316A42A1DADC31CBEFA6A2EF37FFB999E3D7BB2DBAE7B3376CC646EB8FE66962C5DA4B5C8E2D879EA6B62F4E955A7B1A6711350DF43EFD76BE0C8530FE140C5A8D522B4A2C0E6C45398468AAB2FBB83B3675EC96F3FADD5BCE27822D968427BC9CD13992D98BF88DB6E7A8039675DCF65B36E5789EB42D6ACCC28DC82CE8E3CD148A59EEDD0D59596C7610A9C594A469A4C6E2553A6EDCBA65B8C95C43302704ED705C4152685BA1371632464FD7D5F3E5D3E8F2A4ED229D45F85D6214256A9EA785CC00EBAD967FF1D68688E83C2B685BFADE5969B1E9261812953776287ED36C4CF779C3172C0F4B1FC176EE67FE1B390B01E8AB8995E575F358BA606838FDE6BE70995694AF96859E0FBEEB70B8994A34509F85035E4E38FBE84DB6F7E92EEAE3C31294134919515A8A1A92589657B643219325D2516FDB6025B355E2330095BE01998824DE0BB20452008F7B68EFFDCF4290215528C40202B370302433F10B875DE30B218E4D5C0F0A27CFDD9728E397CB632EA3F119422C4E4DAA62A0A6CBBCB18EE7F7C0E1337EC4D55A547A3B8A726EAD318810A01B016A85497B17C112B9BC3F14A384640E01708EBC0863226869F27F07352F66E3C3F8D1F84C454C217B83DCF530F6018A1CB68EA3A0B7C0BBF68C82AF94AEA74A39B48245DE20907D78D72C0FE87F3D5D7BFB0666D91AAAA9EBCF5FAD7C49DBE34D48C53C2A8B7DA409E7DF2377EFDD9D6B8B762EBEDB76055DB127E5D348F54450D6FBF35979FBEEBE28567BEE2D4E957F1A35CDEE7FFF0349F7FF586C28745EC7FD0B65C77ED651C71F8A1FCF4C3A77C3DF73D59EB6799F7CB4FD8C928BF2E594077B69D4CF73A1CCDB3A9224573A5282BDB45226553D918C769B0E83DB62787CF3C884DF7D818B3C2A44B592FD3ACE0DB2F1673D139B7F0DEEBDF6B7EBEC29BA23C1E8340EBF2F9E75FF2E273AFF3F5874BF8E4AD79AC5DB14E4033E535B9B8B67427EB4B079244EC7A1CAB023B624A773C76DE7D32BBEFBD09E15F91F1CD0C914804D390DEE50D72692829314849E014F99B4154F2B6B1CC08E9EE02A1FE58A64B98F87444C0A1FE5D7CD969B4283CCAE51C9E78FC4DEEBDFB65C4A11C7DF49ED4D7FACD998EB61BE1DFF16B8FFCEB36F35F77F9BFFDEA7E7D8E3E5C1666F2AEBB6FC1987175AC59A184C35917B27AC55A2A2A938420DE78D3F5310D57C99A57147FDCC26FF33A78FDD5CF59B32A2B97C52F2BB66519343535118FC70904DC40605DBE6C9D841ED5E0CCDFCF05861642C752789DD4CB50FB7F7AF960A89541AD0513C32265217C5FB6E231655503EEBFE319CE3BFD32B9723181A724D2283074481337DF3A878B2F3D1ED3CA904AF924E33EA55C87BCDF9CAEF5F044349ECA648E922E51DBC296B4C3048C068BA918D1B40D3C3DD3D733C32CBB61FAFA2840465760F7B1D1B169E9BDABF30E5EC9901C02C57A019EFA2C09E4A95402470998747A35AB562FE6D75FE773FD75B7624AF12CD3E8D2C76A0000100049444154A1AABA9137DEF898A79FFC5804D9032B18C6F3CFFEC0134F7E4843C320AA6A9B59DBBE9626C5E2538E9EC25E7BEFC794292712F8555A9B12997484D02B8A46A34C3BEE304E38F9601A9BA3D8964F637D155B6F3189934E9CC239E7CEC4899B02631723C70DC7743C5CD7C3A1805DC832B0B99ED6FA3A8AB26C5D5D9DD8099BEADEF5A47A56B1C9AE9B71F4CCA984DF110F1C83826F28E909975C702BB75CF788BC065BFD24E5757832002DA4E255E444E09600671A116CDB9621C8107E8F3BAA2C76204FC9341CBABBD320A21E2D8F69EA71FB53F4D68155901E9588441DC9B28065D8C463D51841428076B1A82FB76C7784B0B9561DF9AC4398688DB81584C49ACB77D2A292E1D6DB6FA27574C88B0C1E7DF845162F08586F783DE79E773CD5296752DFBACAE9FC176D52ADFFFC27D5B61ED343EB737EFF01AD528443B55070ED35F713FEEF0CB69B67F4E89EECB1C756E4A5F8AFBFFC214F3CF41A85EEB8C050A90583471F7896B99F2CE087AF96F1E5273F2B43D92EC020458FE23A2959849FC9E77C224A46852E91699A3A6FE3957294BCBC62234B9028E207054AA55279E13D95232CDBD5E21A988EAD31A571DC12C552469F473596182B16785C75D143BCF8CC471473010479EA1B4D8E3C6A471E7AF422468D6AC2F0BA8928AE72832241B1403296D4732D72E2053B92C28AC4C98B5832025DC134F15C291026791F3C01CDB73CC2DFA80AC11C041ED2180C4DC216506DDF97F7E661FA0186FAB02CCDC930E82AE408BF8B6DC97BF164C933993552FCA5AC5AB54065BA4769EFE864C79DB7239A7070633683868CE5E187DE63F6798F71DFBD5F72DF031F52D7DA976D77DF9E1EAD3D6581DFA7B333A3F558C11773BFC5B022B232CF3079D2E66CB3C52E5424EAA84CD5D0D2DC2480E7F13C59D68441BA6B0D862C6E32612B7791A0A1B5469586C1246BA23831CDAF24C07A1DD8DA5B0273ADBC8516114B2A5A49484ADDF93C69D323AECCFB800DFA71C8F4FDD8EE80ADA895BBDD9D2F8151CD7B6FFCC8A9C75EC6D71F2D2269373071EC868C1B3386505E425CB91F039B409E8DED7894BC8CEE2B8A204BE5314C9CBC1E679D7B3CD1B88765FB2059DA923B92B161E89C65A90F08FF6ACBA71F2EE0EE5B5FE1C88367B3CF6EA7B2C7CEC771F07E33B8E3966779E5C54F98F7C3724A450747930B4963D7DDB761CB1D2612AEE19AE51EE79D790D6BD775B3AD92B59B6D3356AE3A27F4E933BD0FFF059BF95FF00CAA4CEBDCBABA64CF4B2E9B8DE5C2CFBFACE6A5975F23045C4595C9B4E30F225511E3B34FBFE2DAABEE21271057A61A25605782B379FFDDAF997DCEF5CC3CF9326EBCFE1E7EFB75A9CE1B18B8B2D65D7C35F7470A398BB01465DB517DE693979B168D595A3C8F9C4A0A81D252B64C6234E612B22ABA5B9826164DEAF312A1C509BF431D924177A7CFBC6FD631FDF88B98FBD9AFB24A45C26C67630F9B1B6F9DC589A7EC85697B186601DB0C704C4B8A14680C45F2398FF05B66AE005C1259847F96D594E5B523B6E62B3D52AC1C18818E4D3CD18BAF1608A0A61521144E802D5DB3280AC8AA706147A278864597FA5DD99166457B076BBA3B59956E6375E72A655ABB04A8369E7BEE198E3DF6587EF87E1EEB8D1C45538F3A528A4FB7DD7E2B4E993193BBEF7D9CE6A691DC7ACB33EABF8AAD76D8810F3EFD8031EB8F64ECB891B4B7AF618F3D77E3DC73CF65D75D77E7BCF366B3C71E7BD0A74F7F76D9792F11630C4364128D58C42206A1D76088784A02445456301A8F11CEAB478F660CC3209FCD600A280469E12D8B218214A7E0A89A10754C915351FD1554C2CAD1ED65599B5F8BD3E0B2F55E5BB0E794BD1834663859F55D2844E43E17B97CCEEDBCF2DC07924E82A953A73264BDDE22C3769CD0B22A2968484611B9CBC5624EF3CBE244728465A6A98A8B23318F6CAE5D4B5E2ACB3DD03CF2794FE38BD1BEB6C43D773EC3B9675DC545736EE1D1875E63E16F9DF8C524865FC9DAD5799E7CEC156EBFE571669C7C21975E78AB3E6FA39877F48C28874DD9977E831A313015767DC6138FFD01C78693674C0BC9A3B799CB5CC97FC166FE673FA3A1F6C8DDA29677C4EE729FFAF57758B9C2E7F0C34F96E52B114F9872D70E96FB1761DE4FBF11D6914BB914B65925507663599688D3022F4E219BA494AF906073588A6D4CB95486963515AFA47D4D17B3CEBE98F6D55218811B09D5B203B17316536E6BA018D491F218025DB1982797CB49F0969AAB044981982B57AD3B90F239E4D271DE7AED072E3AFF4EB9D516998C474D438CED7619C5EDF79FCBA01149023B435A8AEABA297C3B4ED6B3C87B264E34A558CEA5E8C9C516604DB9BC96E9833C0143A590B099B2EA96C663E9739B00DD40512140AEE4483123E4CD3839B58CE1D2A9112E91755DDAD5CD7259CC95DD393A8B258AA1A6440C7CC7179033AC5EB986D7FEF80ECDCD83193D7A32A9CA6ADABA56D1995951DE3FF9CC635C79CD55DC7DDFBDF4EAD79FF5274DA4B9672B679C7B3A8B96CEE381876EC57695C8BBF4229E7FE659C920C329A79EC8F2E54BF8E5979F993F7F3E9DED6981CFC6D7F37D316036D34DB8799E03565C23B571ED2855A95A5CFDF38B60687AA1A5C4CC0319A2D11211A7482A02312343C4C8121121AEEB584D46963D6F439759A05520DD62CFCD19B7E938751D95B7E093698F71D7CDCFF1D8C37F245955CD31330E61E0E846C278D793B7635949AD55802BC2746345E21569CE55ADB8A9674C4498261235310CCA49AB90BC83628479DFADE682736EE799473E62CD52E47069FD142747CCA4E619480ED93231A79235B4AFF3A48329E5751672E68C1B79EE89CFE8EE30154EF81C316D0FAA64902A2B2A04FA3798FBE55AEA9B50D875B6AA03F69E037A9C329DFFE4CDFCCFECBFB5F5C89AA6EAF8E57D5A6B9CE38EDB4992825B6F7E88AE2E0F04B481437B3269F20684EC78E9C5D7D1D5E1118FD552D0BA8716D2976B691A11023F8A4912CB882BAE2969410C4CD3D6F910E868718AAAE72D10113CC0B2C59D044A4E397642D73884F7FB9EA967080005AF7C6F22919052C545121073A304459378A4816226CECB7FF8945B6F7884D56BBA3105FE2AD5B2B7DC7E7DCEBBE8447AF4AB50DEA340C9F248AA60D8910FC8E4D4A7ED8048A7848025A230AC00DB3629950A58B2C6A1A2851965D3B4711CA73C064FAE6049402E5A8E80EB92365CB2964B46D7AC2B05FCB2662D73E7FFC2D2AE0EDA25908269613B2EF17892CA448C54D4900873AC58BE90E38E3B4EA5903C55152D1C70E0511C7CF0D1ECB3CFA1F4EB3B84CDB6D89C516347F2DCF3CF535D5BC381071EC4D8F113E5152DA0AAA69ABBEEBE9DFBEEBF93E38F3F56567816EFBDF721474D39465ECF0256AC58C1DCB973F9F4D38F4944638419F440808BCAB4BA96592644271AC1726C4AA1A57523E495D00B5D57DBD4BA950CC0C0303456D7C4710D7940163111504AB15652E70C25F72CB3A835CCB266ED5AD27E112369D332A48589DB4C60F39D3727529D24E3D974662D6EBBFB51AEB8FA3A7AF6EDC1A9671E4B4BCF2481D15DF6B2226E4271B18EE57D0D18D4CCD0F57A6ACC197E77B74B84249E524EA1BDAD9B552B322A7BDECCDCCF16CA40C471ED2AE9A7836546F11563FB7A5EC44DE1BA71BA956CADAE6A22ABB2573E13412905EEBBE7199E79EA6562B1184386F666F7BD36579CDEC9EA1559669D738DE6021B6ED49FC913D723EA14A6F76E9CD297FFC4CDFC4FEC9BA8699FEB3AB981B3669F4CC486F7DEFA4996E33DD25D25060C6E61FA69C7CA4531B9FB8EA759B2A85D0C1E279BC96B518A984AA6D821188A3EE1DF5B320C831014D1B8A53DE52D0488699A02A4595E88CF3EFE4575D1AB08B39EED6B0382520ABC4A1CAB5656BC02DB4A2173AA05F5486772848927CB0C40C995B52B8BDC75CBF35C73D9FDA4BB7D529536916437175D793CE75D7C1445AB9BB4401A3809D2B29E6D79B015271A2A4904AE2D8B5C241039198AC3FC2027E5C9A9DF00034BCF8D60D90929BBADACA9856739946365C7A64366ABC3B458E7C3C2CE80EF56A6F97EE55A96E5B26435FFF0D71A737844E43656A52A684826A98B38541B79125E17E9CED5E56F9BB9912445B9A177DCFE38975C7C3B471D791EBFFCD8C615975DCFC9279E424D550D071F78081515559A5F8EF017E90F3BF8280E39E8102A93D552B638D5A97A0E3E64AA5CC26AD6ADED1269A4CA60AE503232936DD79CD2A42A5C32D98EB2EC0CC320A2F588A56CC9D89722A73191DC3D30E5BE7A818D21F2F503073712275CAB44C4C5052AE48E57465DAA921631BB484209AB6424A571C474B345BCC6A5AE7F250327F663F26E1B53D1AF910E434469C7F854A1D4D9E75C8829C2BCF4EA996CB2D510525586409BC789C410FFB37AF55AC25F8EB02C4BA41DA52432F4943331F4ECB5ABBA38E7B42B59F26B1AD7ACC236A222804EDD5712D15A78A500D3881026522DCD211021A5BBB3C4A2099DB3D44C4A4578ECD1A7B9F9BABB484453F2D826D2DA37016684F9BFAEE5E5173F505F283E9F467DADDD1B2F98A347FFA7BDCCFFAC9E7BD41D35C8A270D0B6DB4C64FDF175AA0B7673F1F997D32905A9A9AEE4E8E30E27AA24C98B2FBDC3AB7FFC8882D2F806112C3B20226B93CBA7F1BC5279116C2DB22DA52E16B3140A19B2B9B4C00B112D5A2025779D48992D2356234B16649931FD52AEBCF46E25C53CB943093AD7992C5F9265C5B20E0CA991815D9E764CCA954F1BBAAE93D9675EC68B2FBC49B598375CB08183FBF1DA1BF73366C20844D04412D5E4450C5DB9185D85286D6958D58EDCBEB494D84041A014A140609628191EEB3A3BF86DF90ABEFA71018BD7E6E828B9B495222C4FFBCC5BDDC1673F2FE04F9F7DC6F37F7A9D079E7A8A3B1E7882479F7D818FBF98CBD2D5ABE9CA74A984D3AD7E0BD8EA4FA12049DB2029824B9905E2411711A383DE7DAAD864D30965F777D98AD58416B4A1A1897DF73990C18387128B59F2720CFAF7ED4BB5824653A0CA2B739CCBA639F9E49379F081C779EED99758BDAA9D6FBFFD81ABAEBA86430F3D94175F7A5E8A681213509B9A6BA96B12D8D5D72AF9A091A845E86164949C0C1422445D4BE3F4E8E86823998C5392552DF988C05C0CD3D1670EB6AD63C320E258D8A645DC899170E3D4575710317DAAE5655425640D7379F25A5F3B66E30BD34E53848A81B54CDE7D537A8CEC4F41CF0AC3902F3EFD45C9A5CB58B97225A7CE3C962953F7A1A6C9A2AAD6A0E8B59156F520B4C0A688BEB3B3537A9424956C60CDCA3C575D7E87F4214D3C5A2F3DD2D801D775888864C279F922F658B4429F4198D44A5658185686A2D7495C3A1B049EBCCAB4C82ACE2B7FF848E5B03788C60D2EBFE67C1A1A6BE9EACCAA1E7E139F7FB282D65E70FC0907D15015DDB35FCBB11BE951FF292FF33FA557756A9AD993468F1E5077FA19472032E4EEDB1F65D9022D74DC66C3C9A314A3D591C9E578F2F197148FC4A9506C15FE1179DBF1B0DD12965D22B46CA13BE7F979590399404320177893892A3DC116A84BFC85655D3B45DB5A1FC76826E6F4E1930F1672EA499772C6A9D770CA8997A85DC885E75FCF2F3F2FC6302C5C372A81172874C738FFAC9B98F7FD125983A84A34ED7A6E9E743ACD31D32EE6E4E99730ED982B987EE2CD9C3CF306A6CFB89629D3CEE3DC0BAFE39CF32E5296F37616FFF43D6E50C2D0387D65AF7DD360DE92E53CF3EA3BBCF0EEE7DCFBFC361D376800001000494441549B5CF3E04B5CF7E8CBDCFEE23B3CF5E1D7BCF7DB527E55DCE956261938405667E206AC3F662C3D1B9BA98E4469940B384809ABBEB515B45446A9891824CC82DCE94EBCC24AF2F9C522B40598EE5AC66F3880483C209A3099BCE968B6DB79129B6C3E9AA61E7176D87102575D3D8BD1234670DD55D7F3FCD3CFB04071EFA0FEAD982A0D1D35E5583EFBFC07A61C7502575E7D2D0981E9DDF7FEC4B63B6DC2B32F3EC4B80D8671E555171015884360343737E22B0915893A65D7DA952C957826F002508F86C8C637E45139603806863E0F9BA730C311A810F1461D17D37471EC28BEAC5F5D55A548294F9069A3B92A4665D426FCE5FFBCE1E355B8C47A57D1599165DC2E1BD06BC4403225938A487F96FDEC71D1AC5B59BE6C2D5B6E3F8ECBAF3D9EC38FDE9291E39BD86B9F6DA9A88C6388245C27AAF1C5C9744679FDA56FF8F9DB760A2AAB19BE832F50AA3420A2F16465B3789A4710E62CB2054C0B2C274745758971135B1939B611D3E9C4274B3C96C02B462976A578F8BE3FF2C30FBFE21B0576DD7D7312711FBF6873D5653729442BB0C30EE318D8A73196F08B47F29FB499FF19FDF66D3E7293DA2AF7803D76DB8A44023EFAF8479E7BEE35B15905B54D294E3CF5482AABA23CFDF4D3747476E3C6E2E4F25D38710193368AC65A4950EF13450CBB033799C389A6F1AD0EF2C5760ABEE21EB949966560DAA61623002951225E85AFE44BA96051CA3ACA76E6F8F6CBF92C5FD445FB9AA2147815F94CB86050CC19654B7CF66997B378FE3AB0E27A6E403AC89037732C58B9942FBFFF894FBF5EC0C75F2F65619BCFC27525B5345929615BBE806706F4EDDDA4FAB14121B70ADFEFC42BA595BCCAD3AF5F3FF6DE6F5FF6D8776F264C9EC4A0A14318346C7879DFD8A385AAC67A5A7BB5D2DCD0486D658A78142A23D05011A3A5AA82A6CA2475F138F58914D5221D19022256119B129001631DBEB986C06CC38D78A4339DC4A22E5B6C3E891E3DAAA8A98E48F681C8720D757571A61D7B18871F7110F37EFA8E0FDF7F9FF675ABF9E6EBB97C26AF20741B43AF27168BD0AF7F2F76DE653BBED667CD2D4DCC9E7D1E0D4DF5526A1F4760968A6A9E3E5959F58A648A2AB9ECA6C2076971F938932DE26B9496ED10C8BD967123DC3C854856086ACF246A47B03D0357C7618BEAFEC6CA0A2AD47F41D97843C9C1EAAA14F17894C032A869A9A275482B2461FC961B3062C309ACCEEB39D12A957B7CE6CCBE9A9F7EFA95A6E63AB6DD6922575D7736BB48F74CC92B97CBC8D2C6087FB3AAA3ADC01BAF7D8163D6128D26F1E44D58B657067BE84E8749CA442286152D61C5B24CD8680067CE3A9ABB1FBA8259171CC3C5579CC4838F5E2792D806C32A68AD8350EB685F57E4D9A75F21954AB1C1E4C10A1BEB300C831F7F98CF7BEF7EA467C1D9E74EA7B2D2DEBB7FC3E1934379FC4737F33FBAC3B03FC734A7D5D759557BEE3981CE4EB8FE86BBB02295E2318FDDF7DF06379511FB75F1E5E71F6388CE8B7E1766B49B9A469FF5C635B3FD2EE39972ECEE9C70EADE9C7AF6FE9C75FEC11C7BCA6EEC7FE896F4195823A008306637815304DB22E71509D44F408E6249E7951936025F423690B6CB5246300A31AA1275A4E2099D37E96E0FCA7F6676E1CFCBB5C8BACCB5E9B64A64E2793ADC0CED669668631DD1E67E584DBD596DBB44FAB53278B3098CDF66323BEDBD03FB1FB63B5B6C3F192B9A13A8D792CD2F95D2147064E91A640D6AE336F5C9124DA93C0DC93C7D6B6148739C113D5234C9EBE8917448190615118BBAA44175D2A73AE6531581DA689CFA78257112527A1733B414CA16A3D1FB78644B6B35B50E2CA7842F6F208C736BAB6A696EAAA3A95EF7C935B58C926AC3F305C494C28235025807BBEDBE23F7DE77371F7FF4091FA98D9F309633CF99C1A1871F4C4900FAF0937739E3AC998AA13B38E1B819B434F5D75A197475756159269E32F26618EAB851DADA3B49C693525A8B705CF95C81747709DBAE002381A7F8D2300C8C0041D5C2CF1B44FC0431FDAB4FA4684C26A9F45DEA747D4C52AB8CC7A9A88810717DFC4296AA58944AD7C62E7A542917D1BB6F0FA24D317A4EEACFE443B76175BC40C18C28C19961F6D9B7F3DBBC4E240C5CC9D6F7BB3135FFA81B239B2EE05A36EBD6AC913CD600B60C4286F0EBB5089045AF20A28A62985119893486BB8E934EDF85B32FDC978DB7EE8311594924D5811D5F47457DB7B2D43B71C041BB1089A19C474EDE227C3D777E393CA9698093CF3804C32EA21BB9FCB23BF8E9E70CC3D64FB1D56E1B271CD7398EFF84CDFC8FEEB34FCFE376ADAC8AEC7ADD759722D9F1F187F3F879DE4AD2851CFD06F566A32DD7A750EA542C1A67AFBD76A1B2C660F3AD4773DE05C771E7BD9773F50DE772E22987B0DBDE9BB3C5D663D97CDB914CDE64305BC9753AF0D01DB9FD9EAB9835E7247AF64F1098ED04526ADFA7BCB7EC8068C491C25958868F85516EAEEB689102860E1F426BEF3E2C59B28E0BCEBF99F90BBA291829BC68124FA0316B42E0B61091B5B414C707B28E35BD5BE8337C307DD71B44EFC1BDE933A099D163FA928875D1BBC52111CF4929DAA43406C9588A179E7E51D96F114AAE9B8888C5F63A68AEB119D6A79ABE0D717AC855EC914AD25756B74609ACEA5059A33181D9A5326293702D62B68523701A5260CB3705044333F109824013D5B161811910EE4A459F8E7502B461D3B3472B51CBC1360C7CB9B2A13B3B6CE800295A9A8A2A1B27E2D14BF3193A74300F3DF488E4BF17B7DF760B5B6DB91937DF741D8B17CF67E992050C1A3890C30E3B9C89EB6FA8E7BA02428940A63526CF89109C9A996D45314D07C78E118D24F8FEBB1F79FD4FEFF2EBCF4BE8EEF4C8A44BE5CFCA6316A0108D985A25CB3471357057A419313CEA5315544713C44D8B98651057263BE606986404E64E528E49DC0A7044201605C9DBA245B21CA8D2D3963B8FC3B73BA5071E5D1D0525F66EE1E79F96959F5D519914A967F1FCBC80ED52942CE7FFB688928AF345552F2CCBA214CA48A5AB302E8EC46384FA9A52D2ECC24B4E65DB1DC76BAAEB2806ED44120198794A5E5AB3E856EB64EFFDB6A5B947124B638D29D9D5D95EE2CDD73FC2711C5A7AD4B3E9969315A7A7E529C1A38FBD809691FD0EDC03271AECDFA769CA66FC076FE67F647F75838F48B991C2CC4D361B1B1B3CB886D5CBE0ECD3AF222B37B7B6AE8273669D44652A8661188431E8269B8CE78147AEE4B473F665838DFA90A828C82AB48B543398761EDBF5CAC2732381849725913228FA6B19BB412BD7DE3493BE0393EA3B4D6D55A316C82793CEE1CB5D33A528997C86C02A4A70369DE9D5D4B7C6997EDAB17476E7B9FBDE67F8E5D74EDA32513AEC18764B6F527D8652DD77242D4327D177D4647A8D5C8F1E43FAD032A05104D4A824C93C59558FFEB53655C11A260C8CD1105B2310CD2395708818B5DC7DEB1F9875D6555C70DEE5143269B9707A3E25E24E405D854355CCA22A12A72A5A498FDA661A2BAAA99155AA8AC7A98A555295A851AB262E60BBB623A0185A1E0158B32F0382F0BDA99FAE143D856554C87A5590D69CA2B2E043860C239148115512C9361D2CCB22743793718774D75A962F5F4C3C1E2590CBDBD4D4C29EBBEDCEDD77DECEF9B3CE66CDAA157CFBCD3734D4D6B1DBCEBBB0DDD6DB1178884404A9741E94244B442AC51F51AC20862DAB6A062E719157585578ECF1E708BF093678D0685EFCC39F686C68C553C6CBF3F25ACFBC209C03A3886116CA6B6B3905C256958A92883AC45D8764344265524D9E4CD42A40A91DCBCF90B20D2A1D973A37468F8A28437A24183B38CE3EBB8D64CAD15B942DA5E916F8E597455C73C503E4BA5274B617354F0150446FDB1ABE6F975DDD92BC9AF0CF34D9E5938EE4982011AFD2F5ABB123697927D318BBFE40F2854EC9D6110944C9747B92450CC7AA54470E5A1A5DDBC9C021B5E5B9A5D3592276254F3FFE1AC56C8A58A496BDF6DC91A6C6B8F431903C5E65FE6F457AF58A70CA8C6986BCF7C3F80FDECCFFC8FE8CCEE2E1B6DDBDE17EFBED2421C2134FBE22972CC0B6620C5BAF1735F5B6186A1D49CD24A645735C1FCBED228CF34A7E3B85524719B88191C5B43CB52291A84967D71A42B9A7D31DE57395D50EA92A8F0B2F99C1A69B8D269B598D2BB0B8115BCAEB2811E4515BDBA0FE3C8AAA7BDA5183030ED90D796FDC7DDF93BCFEC6D7ACEB088854D6E12B56EF316600C3361A45EF6103A86FE9419362D7916386B1E1C623597F7C3F860FAEE2B8C37660FDA1D5F4A929326978153D52EBB0BD5FA9A9CE623B69D55FDFE3F557DEA2477D0F3AD6AEE1BBAFDFD6E22FC736DAF10A2B09D42C6F2D51B2C4A4DC95B64BCA74493A11E23A0EAD70223C9642C7DD088E266C9A261802F29F9B8CA20061FF0E64238625B7DBF05CC2B83F2879545554620426A532803C01A94047DB1A0259323762502D2B9594558DBA1159D90CB14894DAEA1A76DB2504F45D9C72D2742A5355ECB3D7BED8A645F9F980572CE1DAB6646B631A6AFACCF324DB629192E6124F44D97BEFBD79E3CD77E8129986A5ADCE8E2CE138FCC0A324AB580A4A52FA82F4C2FB5FCDD03943C941C70C883A08C82E55F168B9558B7CAA74322A773F6178A4B4AF8D1469AE28D25291A336BA8E3E4D4576DC6504871DB53D99DC2AE272F3172EE85052F3168D392692A9210802E55F32E571B7859E8BE5106EA669EB3343604D10C6FBB5F5518E3966BFB29E86AE79788D573295FC0CD44F9500690BD4710139BCCF035968C3CA97E71471E3940A11D29D162F3CFBAEEE31E8D7BF077BEFBB8364EFCB1B08B8FA8AEB89C550E26B0CBDFBD51F3CA0E711DB84CFF88F6AE67F544703069C505195748FDF6987C98C18552F41C2C30F3E27858C525D93E4B023F7C0B03B1403B9E4E476E60B1D9A648E90A545B6C4132EA1B5701C0BDFF72814D3E596CD7592AA4888C903128904E116FE7101B4B89555C8CA1F2CD7BC3FA6D5A5671964B2391C27C1DAB5599D8B5194B2ECB6D7CE4CDE7432CFBDF847FEF8F267785E35B1542596E2D20D775B9F01939AA8E96BD2735082D1637B3369FC20C68EECC1B07E95F46FF4E85B9BA36F4D17136505D6EBE56166BEC72CCDC3643EEB3ABE96CD5DCEF73FBE2BC259CCFAEB8F10B80D56AFFE9242FE47F01729D3BC1CD35B8A595A82ED2FC1F1D710F74BD8398FA832A7AEBC08DB2F6207591C8DD7941B49490A53B2C2E9AA95D4FEF232A0ECDE8680B629150DB500CBD679B9B08661E02B136C04488172C4E52D148B5D7475AE2597EF24127509CB46C964527206CB7075BDC19851E339F9A4193CFEE81302771D88350295FF10D03C3F94A9A9EB8B92A9C621D9E74ADD721DDB74598ED5EB96B268C97C7AF7EEC511874FA13B532099ACC571130418BA0142408507E13E9047103624415F446005055CD35358E0AB9954B82EF5F12A5AABEAB48F511BF1A976BB69487631A0B1C4A0268F3ED5399AAA33320E3976DD6B43F63B68671177566B1BE15B2527AFBBE641CD191C3B2E39FC6E9D1DC7D1682C1C278A544CF3F115E7AF2591B265187C65FA4760BB79F551221AA924F0E2C4DC4AF24AE085A41666ED11A9965D7137268351C0B60C1CCB2D83D7B5EA79EC41E9D80B6F90CDB7B1F5B693E9D5DA40B150E29DB73FE1AD371713EAEC36DB4C36A38E3F8DFFC0CDFC8FEA2B9BCEEDDADC503D60EAD4833431B8E1861759BDA60BCFC8B1FD4E1BD2DC1AD3B4204100001000494441549712F994BC1C969E6A6A892302AD29C52BE47DBABB7252B09C840BAEEB12893812B8852D4B502A95048A920457D4E7BE3E8B685F92F29670E35D9C78F2C1386E404171784C6E59D1EBA6A22686611598A852D78107EDC3871F7DCEBD773F42316F97FB34AC2C1B6E3194FE832AE9D1C766407F97B123528C1C68D3AB364DBFDA22835B0346F53318D53FA021BA84E2BACF28747C45C45CAA52C642BC52A79E0B9E2CDE763B6E4143730D2131F5536967CCD87E74762FD4B8574919D252A0251AFF7764D29FEB5800B79712B5DA88185D38468608395CB1BC43112BF01126D5B1891122D20C04185F12437B7EDFCA9A18944FF88A935B7B34E1DA06BFCB4DB273253B136A45A28E64139157E295F2D4D5D5E89A18EDB24E8661697C45B9B6718DADA8FB23784AAA85892D43CF342DF4CC125DDD6D18EA3B5462DD82A7F18564DB290F2927C25DA0D8FA0F2F3EC78FF37EE0E65B6FE3F3CFE692CEFA1872C12D3382655998F22E0CC3D0D8CD723370D5B9858185A9395A80A964872D128BC8AB0833F50DC918437B3630AC4F1583E496B6D695A88C4A5EFE1A92761E57C4679939AA1B626CBAF9782AAA5C11868FAF30E08377BFE59927DFA4244B9954C88200585B57251D29E89A408DF2B8623187682C60CF7DB6A252CB6739053A3ADB487705984195EE8F639B290CC3C0F3F3DA0744A351DAD665E4D5F8E5796532DDC46395228E824AA0191E79E4313D274B2C61B2E34E5B89100A02B3C9A30F3D85A1791E71E44E2453D15D06F59ABA91DEFE87BCCCFF905ED449321A1C3D72783FA3A5A54AA58065DC75C723E5C9252B4B6CB5DD082C27AF05F3D19A6992251CB16399F0C57A8E55492C22057393A045084B05A552286C5313B709641D229118218B87CD9272C4A229BD0FB4686981B924F6DB8650C1B0BAB1DC0E0AFE52FA0EA8E0D8E30F618DB2950FDEF38C6A872E96E9D3D223C611476EC58EDB0E65D2E866C6F5AB60546B89F5FB1698D03FC7F83ECA3236A5E9115D4EDCFB0E3BFB3915F602598A2524DC1578F99518265AD07A4CB39155AB0392A97ADA95A2FFF6FB1FA8ACAC2CB7A8AC5F208B63985DB286F3C815E79229BEA7B1BD8B5F7C079F2FF1FD5FC05F2EA559874316C70CA4DA0626B6FAB6D087200B18A8F9A1F008F4BEA49FBF37C330E409B4D37F404F4C2B243A9D5770EB170BE5EBE28988C853FD46D075EBE4A9AC96EC6D62F2F30C436AA53E3D8DC4B64D4AA502B14494B800E4CAAD0DFF92A42F6259B97A398180603911ED2D8A02BBE598026BB7EE84CAEA2A7E9D3F9F61C386D1D8D4A2BEABF9FEDB051A4F059811DDE3601806FF6B33342FADB34144E71D90871108BCA607B667A82C058E48C795D5CFAC9B8797FE0DD75842D4D6D811A994322423493C95193BDBF3CCB9F0422EBAFC3C0E39724FD61BD99BB4EAD17E29C65DB73DCB5BAFCFC5325218A6CF8081A18C7C427D4212360C43630C4867D7B1C5561335AF0E3C791FBFFEB280638E9CC96E3B1EC1E30FBDC2BA5592A574D032034CC3C3B1A2147311E6FFAAB045E7DD888D85413C1225918C10895822788B70DDB6DE7643060DE9ADB1C7F8E4E36FF8EEBB55C2059C70C291A626B61BFF419BF91FD1CFD0D6A377B0294C3CFC90FDB10294BD7C4F138ED1DDDDCDF80D0651DBE0605916D94C49408E93706B940CB2B08C0ABD8FE1957477C19322F9E5E184D79A862B815B527413D37405FE822CB5493CEECA1D5A5DBE2E04AE2985F214AF7DF5D5573822F9A2B70E2BD24E5D135C74E9E924A5C8E79C359BB5CBB358BEA9FB3B39E9E41D98B4512503FA7533AC35CFF0C62EFA2497922A7D8DD3FD21D1D25CB59F28757C4331FD0D41E1178CE252B25D8BC11749A8E61D8FD6F0E9C7F395D438855CB6AEFCBF4674650296AD5CC735D7DFCE92A5DDE05561512337CE15903BB0EC762C77B500FD236B3B3E625DD747144ADF512CFDAC79AE107377617A594CB9D9A1C76286B394E2109A67D308DFA949110335012C10605D792FD96C86D69E8DE5F9FB728535480239FC96058EBC1E4B07E9749A542AC57AEBAD473AAD98D172F065014D53572B8F103EC3B403C939A7311535DE2296BC2179C1AC6D6BC717F06C37451024B44E2EA653A1849081577259B5B2836834C1FE071EC2A081C3A9A86CE0F8E3CE2A67908D32583576C32F8F29F8F3B83511082C01C740BC40E01B188621FA024B963628ADC5CB2D55C6BA03DB5F87E175622B59E65AA15EB864BA0D554356B1D71E876319718E38E250860C6FE5F4B38EA6FFC066DADA3A48C4EA78E8FE17685B5320ECB9FF80BEA42AE298CABF84732FC993093D90868606796926A12C43B7F9EEBBEF65E58A0E726987FBEF795EF1EDDD78C5889A8D2F15CD280FB06CD92AD6AC6EA3E415CAFDA533A18CB228EE529CDD5F7DD992894D245662E75DB7209B53A8982972E5E537C90B824D371B4F734BE54943EA8E1AC47FC066FE07F481E31A3B6EB1C5246BD4882AB924F0D0BDCF532A22CB57CF51471FA005CC4B49A3B24255B4AF35593C3FABEC5E35D9EE187E2922215B9826188658401C1FC651E1FD062EA6F1BBC25952B2922F61282116576C5BF4BA440E52022F22E1C5E8CA74E25B699C445685FC415C70E1742A95297EF0DEA7E85C1510E41C624E8993A66FC5F0111DC45373A94C7E4B95F731F1EEF770BB3F209AFB9848F15392D68F14BBBFC6B696128D88348CB5148ADD1AA32D17A9047E8C7C26C6BB6FFF4636DDCA4927DDC8F973EE9545DA84D16337E5A8A9A773C9C50FF1EE5BCBF9E34B3F71FA69D78BF51D3CCDA520D2291A9ABFB99CA2F9336DDD1FD39D994B2EF79B94798DE69B21FC2DA9A86BE85919FCA0A0798A04B3796C81561750F28B849B29A19594D80A419A2F74535D9320CC1F98968668F89289E425658DC52B35179775EB442496038141205187F79B8E876FE404A63CA63EFABD7F046669ACE9EA5287B572233BBB7CDADB61EE178B78EF9DEFE5713DC392C539EEBDFB191E7EF82591B6CFACF32E2E676813B11A5289469D7F8EF6B63421D17675B5E3F959A231035F7BF040E3B41CC94507A6ED50F28A18928DC13ABA3BE7619B2B35D63502502715F12ABC4242EB50CD92653E67CFBE5156F82E0E3EF85436DC70278177003D5A6BA86DB41831BA27B1380A17F284DFE13FE7ACCB95F42B505FD748557504C3CA69AE06FA81A9EC7B2E6350CCBBF89E4332966293C99B611B0E86E752CA2795B85CC6A30FBC5E5E73C7AA10E86D56AC5AAAF5F030CC92C698C58E648824B272F36DA69D7818BEE951D43AF9569ED1E387D2AB7733E15A855F50FAFCE3555457C2AE3B6D61DB7671FF702DFFBDCDFCF77630A0D751C30BB9F643F7DF7777421D79F8FE57A54C1621F0264E1A4368058A0593979E7B9FC30F3C952987CCE098A3CE64EFDD8E67E6C997F2D30F4B047A438B1D68110D4C9974D342020ACA0ACCFFDA3C1DA9196AA112941B04BE046EDA9C3A732AA3C6F654ACB3A58E8F67C8E0A1BCFDC647BCF8DC9BB8B2EE7E691D5B6E3994BDF71A4B53533B2DCD69523159C1FC4F04E979245843C2E892C2E49475FE89A8DB46CCED90D2ADA3AB6B2DB69D249668C10FAAB1DC6682A089793FA539E38CEB05B86A7AF65E8F68A29635ED5DF4E9378CE1C336E5D65B9F557B9ED5AB6CF2D95A4CA39706DCAA05AD135022F8864931E812E016EBBEEF297ABF49B996A8AD11F175E1CADDB50C1BE4763A7694C0B7F42C1FC789108D485331A5D8253ABBD3F4ECD58B54558AC6A67AC952E0F47D0A859262E41EAAB196742EA2E7EAFA924F341E2324CBA28EF3B922A64014682C995C5E2461CAD27AE4F21EF37E5EC0575FFFC0E75F7C43474791830E3C968B2FBE89FBEF7F9EFA867E6CBEF98E8C19BB1115C95A12228BB1E3D6A757AF3E72AD138C1D33919F7E9CCF82050B348E42590F1CC7D6719E30BE368D005F1E452697C510495B76893056CD97562B03BD9C8A1478C50C8EE5E2D815F22262A4BB133CF1C45B1C72D8A918D13A76DBF360860CDD80E6C6BE545757B378C96F9C7EE6097CFAD96BF4EC23A428EF80DCF61FBE5BC48B2FBC4D75551D63C6AE871774129057F3A47376593ECB9674EA811564BB6DB6DD66177916C320B0B40629DAD77A3CF5F8EBBCFBD6371472164565F1276F3406D3C9633BA1FCB2441339E94507538EDE4761968DADB59348B16C9F9ABA043BEEBC999E57C050DEE0A53FBC493C09BBEFB9039529F7CCE1AD47D6F0EFDCCC7FE7FD047EE751E3C70F4D8C1ED3C842E9E1FDF73D4326EDE1464B6CBBE36664BA03D592AFE1CE5B9F63CD32E86AB3E5A226C87455F0CB8F72738F3F97471F7E4E6C6811C84CE4F3590DC99320A0500C8F03BD2F8111361F089B766271B0B11C1B271A30727C0B57DF7806071EB2AB6294084B176579E09E97D549924CBA930D366AE0DC39FBCAE5FA419F67B0CC2E816B258E16A2ABAB43B410235F74C4DC4559F21ACC20A7E36572AB0B127623AED34BD70E24E7B72ACE6DE4E22B1EE1B7C559AEBFE101468F9EA88549C85D9F284FE0422DA8430F29F4E65BED48B2A28574A682375E0DFB1A457DD57644AD4902E2065AD441249383A4100E153559D6767FC28A356FE21BF3A52CB29ED204C3B7A53CBEC61BC7B1230422AE423EA028000601EA474AAE9025AB6CBD184071705600317095536893356C6BF388469BC8171C4C3B81693A22DA3C9EC468395122D10A32D940F71599FBC54F5A8B673965FAD91C78C0919C7FC1655C71E5F5545635B0CFBE87B2F73E87D2AFDF082A2A9A78EEB95794D4FA9AB973BFE68D37DE107823B4B5AF61D9B245FCFADB3C56AD5A2559AFC5712C4C0B01C6D21A1B048A816DDBC112EB1B4AD845A35A51BF934C7E19E9FC42E50F9651F0D6912EC833B15322A07AAD53A34821C75967DCC2D3CF7DC8A1479CC484899B8A308710D6AB13D14AAEBEF25AAEBEE64A4A5E8673679DCA438F5CCB8891CD58227EC37379F1F9F7F8ED97D5ECB9EFAE34F4A81061A5B11D83743A8D41941BAF7B98F6351128D5B26A7981258B57EA738D59A04DC52B087F1FF91165A4BB3A026C2B4AA54AA0871CB10B8DCD490A413B43463670C5F5674A0746E0051902B3882FAD7234FF4231CDB63B6D4CFFC1AD14F2F0DA2BEFF2E3F71DF4EE1D43C9B08862EF9DF8776EE6BFE7FE5EBD8EE8974C1887EDB5EF2E98EAE9CB2F7E94A2D9D22793711387D0B77F136BD764F8E5FB35A4DB0D626EBD562D8163559088D7502C39885A79EFDD4FE8EACCCA3223858889B93C2D48812028EAF3929A4F790BF410312C8AD7085C1063860AEC0779B17A07E9DC728D43E22BDADC74FD03AC5999238C879A7B3A1C356D2B62A935D45447F1F20609A75260884A1997F2FE474B79E8E14FF875BE23900FC12F556318BA261682A824E58BB36041866BAF7F8A42A9076FBFBF880F3F5B44DF7E13A4487DD467039B6DB689D87E842C552D93264DA2BEA951CA3689FDF63F90FAFABE7CF4D16256AD48F1CDD7198E3BEE3A22D62862D1D1E432CD44DD1E74663AB0226D9ADA52DA3ABFC38DE4348EBC646511C8127BA5809C00671806A14B1C02211A49B260E16A4CC9339335E44A1A58560C5F32CA952B019E122BCD14B27152F1563C2580E62F58C2FB1F7CC01FFEF8324F3FFD2CD75E771B975C742DD38E994EF8B7BEFEF4FABB0C1EB41EE3274C66E890F59830610225550DBEFCF22BDE519D38E226E8D777108D8D8DB2D69FB36CF942B2852E2592FAE0F979060DEECB9E7BEECA99A33B9200001000494441548107EDADB68F64D48AEB9A22A61281D62B048189A5B91525E302BE42A468B420D06404E6556A22B0888B2BF73C5F4AF1F5B7ABB9FEC6A7396DE61598762D5B6FBD2B258FF2F3C3717DFCF1C75C38E702128918FBEFB32FCF3DF3249B6C329179F33E63B73DB6A2AA2622327158B1BC8D8B2EBC52630834AEBD89270C791D6D5454C634B6A212572BD877AFA3544BBF98E927CCA65375F042BE285D2C123E27A5F1AC5D9DE58EDB1E161803BAD3EDEA7F6B6EBEED725E7FF339E65C34833EFDEA340F0F376AE8391EBE5FD29A64459626A94A934D379F201915C9E54ADC7ACBDDBA0676DD637BC4B997F0EFDC848C7F7B0FAEE16FB7DEC8FE953BEE3A9AA2847B9306B76AED6A5A5A6B997ECA54C2AFB4CD9FB70CCBAF22284AC18A5A42CB92A5CD90CE7710B2962D17241289128D24B0ED080A21090567183ED19803A125469B94535A0E8158B3DCF499CEA5124902256B4A7E1AC7054756E789C7FEC0BB6F7F41498988C05EC1B493B7A7D72068CFFC42225543656A10DDEDB5FCF10F8B38F3AC67B8E1966FB9E48A4F38E1A4C779E2998564322D144BB6162C2BCB1C11105C9E7AF20D9EFFC3A79C38FD4A1E7FEA23266DB827BDFA8C64FDF113D879A7EDE8D5B38586BA6AB990710DB6C4965B6DC2B0E1FD59B6EA37B98287B0E5D6BB2B86BC81934FB99861C3B6E0CBB9EDCA190C64EEE7050E3FF462D2DD26F9525E89B015589175140AABC4E86929599E48244208DE10288E1B60282E2B489B33DD1EDD9D3EB9B44375556F0123A57147D45C255760E99276162DECE2F5D7E632FDA4592C5EB486CB2EBB86175EFA23BFFCFC1B8B162FC332A384726D69EE2D223568A8EF81E3C498346112CD8DF552F0794A5A7DAFF61D6DEB56335FD6B6BA3AC18E3B6EA931E5292A09D5D9BD925F7EFD8E44D2E5A53F3EC7C2C5F3F8F6FB4FD8638F6D04305FCF28E15A2E5159585324EC9582F2DA984601D7CC50CAAD62E58A5FB1B4E66E244589242B579B5C2B001F32E51C162CCD3269D36D89A7AACAF2183678205F7DF12997CC3997A79F7C8863A61DCEECF3CE668FDD775608D0CD0F3F7CC7CBAF3C27EFA18173CF3D852048E32A1C09ADEC13E137D0264F2E7B8B1535962CFF2AB03D91645ECFAF60DE772BC97545F00B2E89785CB2F02896BAF5790143F998D75FFD982F3EFB894422217DF309011A989D321281D6AF4B3A5DA050CC692D0C2CC7C6762D59FFACC8AE9DED77DC8448D4C7756D19906F3567E8D33FC9D8B1435A06F73A702FFE1D9BF9EFB817A354D867ABAD37D54491555DC4C2454B495646E837B0898A2A014D0BF3FEBB1F8B751D928914A68AE7A19BE1C44B4453792CB78B9ABA28DB6EB71995551558962506D379D3291F178B4524993F37F517FCB9110EDB430310E8D265C1C4544E097C5331F752FE24611BB844E3363BEFB9219B6F3D9CCA5A87582C42BE58A023FC3BD85E2D2FBDF039FBEE7722175D7C07D50D23D978CB83B9EDAE9779FFD35F25F822A6EB1089D5B2AE2DE0CBAF17B3E75E47C959AAA6B97930F575AD0C193888ADB7D85056E021EEBFE77691C75BBCFDD69F54B37E9F37FFF4265555351C35E568E6FDF2335595754CDE700B7AF614A34851AFB9FA7EBA14F33DF7DCE752923ADE7A7301F8F55456D791CDAF13A0571189E6801C0625C9C3D37B309D0C996C1BA669138DD648B64956AFCEF1C1075FC9D2CE550DF3396EBAE91EAEBDE636AD8BCB3557DEC5577317307983EDD86CD31DA96FEC0186455A99EE458B16F1F32F3F95AD44737303A3C7AC87748F2FBFFC5CB1FF0C5E7AE905BEFEE67306CBCA36D45771D8E107690E1BC8D5EDE28D3FBD826995A86FA864D4E8E1846B178D4619BFFE58C5A81F3068502F426B58F23BF08334861188283C11B5872BF2B69DA2CE7511560172DD6BA8ABAA2624E95C36CAABAF7DC9D1C7CFE2A53F7DCA069B6C49ACBA4A7A9564F2C61314167470FFDD77F0D233CF71C2D1C7282B7D17E3C70D2591B04855C4347E9B746717A69E37EFE7EF6869ADE4800377D773B33802F31F5E784DD9EE859ACB7E8C19378858C2C030F392418170F3E4CD25647D1D3B4E2E5BA050C8928847A46311916611C7AA11317E84654628950AE40AED927327184592A9A8882627E275753EAFB581D09838F2486CB724B01BEC7BD0AE841858A5ACF8ABAFBE4FBC1A850AFB63DBFE4CFE1D9BF96FBDB77FE391EBD557D56CBCC5E61BCBDD84A79E7E4113F2B1A345D5E4362097EF9682AD66EEDCB9026796422EAB731D62558FDA0693BE03E31C36753B6EB8E55CF6DC676B4D7CAD269D25643AD78D4A2062C282AFE1D95A60F7F7868E750631396616CC8C8486049C46F296D54FF2F4E3EFB27841279648C372B3ECBEEF664494E5B6AC6A59FD46DDE3098C79B946451A1A5B38FC88BD48A4F2F4EC5DC599E79CC6B1279DCCFC65CB518F78D2EA7431CE7B1FCD63E5DA1C8F3EF5024DCDAD8C19358AB12306B3D5A6A3A9A9F6A9487A4C5A7F3CF5D535F4EFD32A17F42D5E7FE57D4AF9A808AC5AF1E661AC5AB3925E7D9A193068006BD7B59157226AB1E2B062D192A29DC28F5F1BE43A0790EFAE21E2A67E0F15F2BF61DA69BC40A3297609105D14BC557ADF4E20777BDE8F4B39EDF4395298382F3CF727B9985773DB2DF7F3CEBB9FCB959F4B9F3EC3A8ABEBCF2FBFAC1128DF960C234C9CB82143870E93A588B074C5325DFB9A32CD8F71F75D37F0ECF38F6A0DBAE9D7AF89E1C3FBB3D146E3696B5BC6E2853F515753492A11659FBDF6E0B869C7C8C21F8719F822C7287DFBF467B75DF7E180FD0FD5F91902F120860CED2BB2582DAFA25BE3EDD6788B1A674180CA0B3805AD62BB64B0824CE7522CAF443163D2B9C6E6969B9E63F6ECDBE5B1B9B4F6EB4F4BBF0676DB776B7A0FAE9527F108CF3EFD88E45CC923F7DCCFDEBBEE4E6D6D9CAA9A089EDF2DE075608AF4264E9CCC8E3BEC464B4B2BBD7BD53175DA3E84FF415E26D30D7E94871E7C52BAD8C579E79FA271F6D638D792AAB4CBE3CA17D2944A25355F633425738DAD2850EA6D45AA5E8931AF5C23EFEA2C88880C6249B39CB00CBFF595CD66B1C2726820D04653F8BAC796F5ED4AB78B082C6CC763EB6D2752A1F146DC0A1E7EF039DA3B60D2C6AD8C1E35627CEFFAFDC6E8A1FFA697F96FBA4B372592D6F6FD06349B8D4D51DA65E13EFDE40B52C938D54A028C9B30540901970FDEF99474BA88E3C4B05C87A43EDF71C7EDB8F7FEDB546BBD40C9936D24404B1668AD2619483001857C49C00F8564128FC7F5A4BFBC0C508C8596AA7C2674B905E840424BA93EEA7B36EFBCF579992D1312A21329CA8D3D84A1C39AB4C8692951B8D8714A5EE8BEB6337FF12222F198166625D555AEE2E09CC06F69C107F0DD4F2B309C3E74E49A58B136C1FD0FBD41FF81A3D96AAB6DA5B47DE8D7A73763460E96853431CD22F184CBF2A5CBF8E9A79FB9EEDA1BD87EDBED9421DF8A88E61D26A4F2F9AC08E350060F194438D66DB7DD96C99327CA13B840CF7458BA789DA8BB819BAF7F5220AED00C4BB475FC4257D74F7477FF846DAC242A4B6C06DD52B64E0C3BCB975F7DCDF4E967B27265176EA49AAE7449F726686A6A21154FD0A3B9857C2EA7F73D48C42B65BDE3BCF3FE7B5C71C5153CF8E0037CF8FE3BFCF0DD5734D455D3A76F2B2959B37E2221DFCBF0DBFC1F183F7604AD2D0DDC7FEF3DCA1F3CC83DF7DEC17EFBED43CF1EAD44E4EADBA64310187CFFFD4F7CF5D537BCF9CE3BDC7EDB9D9C75D6D952F4EF54D76ED05ACA5A958191C1D1F823F12C86B5965C7191C6BB40005A87E924E9CCD8BCFAEA671C39E5341E79F415FAF71BC398D11324C32D193664200F3E7007975F7601CD4D35DC76F3F55C71F9A5F4E8D1826106D21983424104A1524F382E5FCA11EADAE8F1E3587FE2581E7FF6614E99793C4347F441CB5106D74F3F2CE0B597DFC42F795C74C9395C78F14CC2DF792FFAABA9AA3728196D04A640A9302612B7C02A0AF86DE4FD4E120A1FD6AE5D4DB8A67A14994CBA4C668661688EA14C0219A162B9D9B62D1905D2FB24DD4AB88696B9BA36CA7A2307CADD86F02FBABCFBDE5792036CBEE96433EA5A9B867DFE5B9AF96FB969C0801322BED57EC259179EA04585B7942029E4F2F85E8E5D76DD02C7F670A8E0DDB7BEC236539A742000F91A7C20411AE4D3055CDB41E8C152E901813274530CC3C0B65DF523D95996183BABE195304CAF2C10BD4112C634EC72F33CF5EB4BC852585F89B3375F7B075F75D35019070FAE64A34DFACA155B8A21F7341149610536055F4A15F759BAF2572AAAE302B3AC663C4550045364908CD7D2B62E42C0862A670CE4E2CB5F65C2E47D69ACEF47DC8D327CE000DAD62C25D098AB6A6B30ACB8987F00CF3EF7075DBF8C3DF6DC974B2EBB9CF6CE7538514422792941173367CEA45FDF81ECB4E3CE02FC4F3435D7B0E9261B28F9F525CF3CF5040B172E64FF03F723FC5F2FBCA043326C27F017E195BE52E2E513EC601586DF066AEBDA96CA7DFD9C15AB8BB2483D6968EC25C51FC7B8F1A3686DAED34305C65FBFE18F2F3ECD430FDC892D45FCE1E72FD962CBC96CB2E9068C1C3E90DAAA049472EA0F46AD3796C9133726A2012743F2944C8F9D76347BEDB12763478F15315496D7CB57022394B961389A97415D6D13DB6FBF3BC3D71BC3F6DBEDC8A69B6E4A53630B3BEFBCB3E24D5F041221A2F58CCA95F6FCD5BAE737C591DFB0B6FD531DAFC27622FCB430C7C5D73EC3F957DE4B5149BBCDB7DA8EEDB6DB861DB7DD064F65B5DBAEB91EBF2BCF25E7CCE1A2F32E60E2840D88C45CB21ABB12E072D791ACE2B84E828C5C61C38CD0DED5C54BAF3DC7EE07EEC27B5FBE4D654B92732E39850D361A8D691BBAC7E0E17B5EA0634D1153B2D970F3E1DCF3D015EC73C8C6F41F1EA1A6254FA2A6403455A4A5573DE3260E678BEDC76145DB281ACBA9AC0B7022256CC720046B49846088547C996013577377B04C5FEB57C05789AF54F0A8ACA8160ED222E1221B6EB2BEC8AC0B4F1ECD1B6F7CA0EB60D2C471D2DDCEB3E0DFF6BF53986570FC2B7F44BBB393060FEDD5DAB34F4AD624E06E65F23C0DB6BEB69A6DB6DC5216C4E1FBEF7E63E1FC3598A62B8B61CB2244C96672BCF0FC2B9C3FFB725E78FA4FC2715C19E418469024E226A5B406E177AE632ACA07BE81E3D8184AEC848DB08C60F0E7CD443A25058DE2BA31914182E79F7997F7DFF9967834826FB473D0A15B50535FC2340B12AC2D81A26BA314725D84BF88D1B67695AC6302C33048252B88479238569458A44265A74031EBAFCC9EFD200DF5A3D57F032DCD7D35B7ADF876EE974A1A2D245595D2621410F2F86AEE37ECBDEF3E65CBF08132C2334E3D8D72294DD628A0A8E7A5E9D9B307EDEDEBA8AA4E317EC20896AF9C4FEFFE8D6CB9D5C6D436D42A96EB49BFFE43C4DC013E113D334A188396BCB59AE75ABABA7EC07157A98F1F4824F2EAAF569F832530AC5EBB4E099E1F78EBAD3729E4D37CF7ED97ECB0C3561C7DF4E102D91056AC5C424B8F3AED17316ECC483A3AD631A07F4FE2CA19DC71C7ED9C7AEA0CAEBEEA5A8E38E20856AD5EC150790EE97417A6694AE9A59041503EB62C03CBB2D0CFB2C5492B5CFAFA9B2F696A6AA0B5770F9A1467BFF8E2334A948D1071AF0325C2A28E45A6BB8BF6F69564726D84BF521A4BC6E8CEC21D773DC99463CEE4CD77BF62E8F0098C9DB0213BEDBA0B7E505276F856FEF8C20B9C71CA0C6EBEF64636DF783312AA9DE7F37972226E4BD2AC97FA00001000494441542E2C024F5CC9CEB56BDBF094404BA7B35C73CD755C75D555441311B6DB711BA61C75146ED4466AC2D1C71F42754D0C57C492CF9A3CFAD0B3C4623142B7DC76331C76D46E5C76CD4CAEBDF91CCEBFF844AEBCEE1C2EBDEA74665D7822279F7618975F7D06871DB91B732E3A9D48C4A124002369F097AD5C5531A513F69FCF6825E5BD84E4D7DDDD8D6118847A3C72D4507967FDF0BC229F7C3C572101F4E99764C8E09EF5031AE25BF26FD8F4D47FFD5D9EEF6F3C7AF44823EAC0B75F2D91850A0881D8DAA30F81EF52CCBBB232AF92EE2E94071B06F7D95C27114DCA08E2CCFDFC376EBAEE510E3BF04CFEF0F45CE67EBA826C5A930F1C2A42E6528DD4B29C32300AC50C86C08891275011BF58CAAACF00AF64C82AC7B4A8A608A39BA71EFB8C6462A0C0D5CD363B8C62D3ADFBD19D5B500667C4AA262899F8129C69045426E2B4AF6923292BEDFB8116C4C7711C8D1DF551218BDCCE638F3EA305D104B1317C938D37DE9454AA52AEE48F2C5CB048EC5A2CDF63D9505915A7BABA42CA9D6795EAA76FBDF51681943F2AC5F33C8F8F3FFE90F68EB55C79F5453CFBFC43BCF8C7C7983069309F7FF92E5DD976952076570CBE8EDBEF7C14BFD44C477B95809BE0E5573FA1BBDBA7A37BB5DCBD058AC5BEC37016014B942DEF4B6B8B2D922A3261837172F9224C9C349E4D36D990E6967A162CF84DF776B2CB2E3B3167CEF972591FE6BC59E7B2C71EBB9581D2DAB385FEFDFB522F12696AAA254CCA249349DADADA0863BD10C4E11C428BF3FBB1872F8BE3FB25AD4740A890D198646A6478F889BB39F490FD39E9C4A3151F3749295358ACD11AAD12292E2522301B41540A1B914C5B79FFC3559C32E30EEE7FF81DA26EB5886330A3478D64F8A041BCAAB2D8534F3CA9F87C236EBDF55611D20E6559C6E52984E3095B781C124A38CEB522B1F0BBF4CF3EFB2CF7DD779F2A0243385DDECFD69B6F499F963E54243537E55AB4BC0C1CD0C836DB4FA2A07C836DBBBCF7DE672C5B2AA2B423F8410ED3CEE3463D2AAA60F8A8267AF57768EAE9E1994B4854661834B4813DF6DA963E0A41226E8A4059ECD0E0846322043126949B767F7E158B056C11471018DABB9A0B34AA1AB0E1461324475FDE569E3FBEF419E247669C7682E4619FF4E75BFF55BBF0C9FFAA1B42B7DA728CE3C68F1D23C5858F3EFC520B66E2F939B976EB0908952C5AB0928F3FFC1AD7496AE01EB198233692A59122683A58469CD00AB7ADF4B8E1DA8738FFDC9B3876EA597CF6C93CBA3BB4D65E02FCA4AE4B118D54E27B21C86C59070BBF1423EA56CA42D8F8F2AD2CA382CF3E9EA79A71915C26A0B129C26E7B4CC437D6E288651DD7C7763CEC68B71670A5EEC928B19261C9FC85F4EED1AB6C896D27425B471781612A39542F651CA63941325EC9FAE32772D081879092D50E63E0552BD794C13C6FDE2F12BE66A345FAE5D71F79F5B597D96BEF3D38F9E49399ACF2C6D0A1C3592B4B6160F1D0430F11FE66966D5B024C9E544594175F7A966DB7DB9C75B28EAE5CC5BE030693C9DB5C76E9C3727BD767EE97ED3CFDC48778C53A4CAB9242A98BF6CE85845F3BC52FE1178A44EDA832C623D97DF75D1930B02F7B2911B5D3CE3BF0C4138F71C30DD771FEF9B3D8FF807D193D7A24555555E53508011B8DBA1A4F8195AB966B9FA3A35342075E7EF925FAF6ED4DE8E68749475FEB150226DC878414042198F56C3DDF94E6D4D456B2CF3EBBF0F8A3F7F1DA2B7F5082692BC68F1F40A9B40AC396E7935D2B19856B1602B84A80EEC5ECD9B773DE79B7B364A941EF9E63E9D76F109B6DB8213F7EFB0DD75D7B35AE69F0C07DF73075CA910A457A4AC78A847985D012178B45CDC128134DA95452C6FD37C5E46771C7ED773149B5FB134E38811DB6DF8E8A544A8621475545ADE4146088AC518DDB720A1C3DED00AAEAA378814F6868EEBEEB2172599FA4480C854B61EC6BD906F18483AE20A3D298E9744B373A31AC3489548013F1342F43BAADBE0D0B436BFC3B802514856FBF1F831E5C96AFEBBA8472449B659974A7DBD960D248E965403EE7F3E463CFA2D2B9887808159589AD7A554EABD6A5FFAA979EFCAFBA1EA7E06FD2BB6FCF86312A55580662B5F7287959B9B1261B6F160ECEE0934F3E978B17802CACA98B024ACA68E708249A90BDC2AF0E16C592857C806DA624EC180B7EEE540C7407E79F7D2BF7DEFE122B17FB9432D578D92ABC5C25DFCF5DC5ECB36E62E64997F0F1FBDFCBD2BA840AD6B1CE93127D88699A12563763C7F564E4E8567C8D29EA1A98D61ABA32DFAA7D4967F7F7D8764EC2CBC885EF60E47AC305D8A0EC72D7D5D5934EA729957CEA6A9B48256B38FCB0A9AC377CAC88282585F278FCB12738F2C829ECB6DB1EDC77EF032C90658EC8CB38FAE8A3B9F0C2398C1E3D5A2E6F4F264E9C28CB308C8A8A0AAEBBEE0636DB6C0BB6DB7647F513A7B9A99596969E2225F8F8D3CF9544EBC7B2D52B092C53C7A3A51C3DE5125FCBA30F7FC229D36F2197E94D6BD3243C2F46B16092EE30B1BD3ABEFB7C85E2E62AAAA5ACB5755520D9F6E9DB539E418A8ACAA4E6AD337251431939AE456767BBE66E9701BDF1C61B3377EE5C42CB76D2492770EFBD7773E9A517CB73F898F6F6765A5B5B310C0B434D58969CD5BD5EAE14D2949CC3EF7F7B02462A11A12A19A16753BD428F7A6A6B1238D12C8640BC72F502523555A42A7BE00775CAA22F52EC3C8DF9F38BF4EF3B91716337638BCDB66750DF013CFDF8632254971BAEBB868B2FBA809AAA2A0CA94F574737AEEDE0978AE8B1F2802C8DC2E419959E8E3EE6582EBBEC3291D73EF4EAD58BC6C646C9473AE6E50974BD633A0405685BDD492296945C735454986074B1DD0E9B96FB0B011C1A9CDF7E592E7D85C0B789452B155E55B17CD93A2C335A96996906584E492D278F6F356E2C4B677A299158C0EF9BAD9BC3168ECF523F26A19E87CD912B109267A04B4BD22D5BC41F50A0B557B54291709E9642B555320E8B8411183572A8EBA498F87BBF7FFD4FCDECAFBF38BCD22F15B6DC64D38986E4C68FDFAF65C9E2A5A42A128C1D3F5C03ABA6AB33CD07EF7F46E04B90724943C02277C3B1A39886CEC9C5300D17DB8A4B682909D4947B5CC22F26F10A957CF4FE4F7293DF62EA1167CB4ACFE24F2F7FC3734F7EC439675CCF179F2C64C1AFDDBCF0EC9BBA37494681565876F975DE222925B8B2BA279DB2AF1EB75A82CD805194E057E119AB080468EC7594BC2EC5ACDDB20E2621D3170A2501BB44971224A1A2DA962B30D4E0D8096EB9F92EAEB8E24A6EB8FE466EBEF95681A086F7DFFF90F7DFFB90D0AD9B35EB7C8E38E228EEBCE37E2E987309C71F375D49ADD3B9E8A24B39F3CCB3983DFB7C5EFEE36BAC5AD92657FD3965C84B3CF2D01F58BBAA486BF3307916F5528EA4E69252CCBC4644E2615AB572E377E3A779ED3CFAE89BDC72CB9352FE0E622A389AA68D65CA9AE63DC21A7083C8470CAEB8F02A162F5E28B07CC437DF7E252B90C7B62D7CA1D01291E6155756575713EEF3B922FBED7700E15CC3E4D4BEFBEEAB6B6D914B93BC913A962F5F2E4B7E01D1681C479E8A653984E0FDCB3E54CEB05FCF2B118B45890A68868EF3E98CC8294F63532D9EB4CA895729243059DB6673F2A99771C69957CBEAF5A2B971201B6FB40DA3478EE2E9A71EE78D575FE56859DF830FD89FC71E7E98679E7E0A4BF7C7A22E119164A95420B4C4E1FABCF7DE7B1C78E081CA112438E9A493A8A9A92322907667F2E5315654247174732E9B26E1C6B10C8B8A4405BEC29B358AFD2FBD748E72193BF3D6DB7F944E1430647933AAAA7CF8FE97BAC6A5547008BF6033E394D94C3D72063F7DBF12BF94C42BC604F4809280188FC7448A1D92994120AB1E5A7144A2183E10E89C57DEEB875E01A1750F2B31A15E19589A4BE8A146B01D8FC91BAE8F69D8780AFBDE78FD6D14EEB3D9169370CDD22EFC2B3789ECAFBFA3B5F5C89A64A53175B3AD26117E0DFA81FB1EC7B2224A9FE719357614997C8E5FE72FE3D7DF56E0051AA02CB21B4D8111D37B976C0EFCF2B98432D80E9D02A22976C22B50956C94F58D11B71BA09022D3E6B2E4D73CD75FFE04B75DF73C85AE1496574FBE2B82E9A5E85C97C63223BCF7D6C778C512F9EC0AF6DE7BB23C839C84D426250BC470DDE4F26D2A6FAC664DFB72A249476ECD3A96AF582425B5B430056C374251AE97E3D8E54588C59D7206389148C98A6ECFE89163183D6A148306F497D569942BD84F35D6E18C18399C0D264C62AB2D7654AC3A8009EB6F4A8F967E4A8EF5A4AB534012512D5CB05C49A5A1FC326FA9405B47B63B424DC5407EF9A18B8EB57116FF26254DC758B6A44D167C64D915AF913750D7D0CA09D34F66830D3766F2C65BF1D1275F91157843ABBDAE7D0D9184CFA65B0E9725FF9E77DEFD132D2D4DE40B3929788C6FBEF906C33008B730BEB52C8B709FC964CACAEEC8421886C19CF32F64F8B011E5EF49BFFDF6DBBCFDF6BB6CB0C106B2CEF793EECE4A767EB9E5F2453C11B2E7A335934C055A43E6D197D26A31B1753EA67588D9A1FBE8B0724D9A423141C16BE2F93F7EC701879DC357DFAFA157BF914A688D65C47AA378E78D5779E6B13B987AD81EDC7FCFADCA506FAB757C8B51C38795AD73BAAB4324DD49219761C58A158496378C974340DF74F3CDECB0E38EB2AE55747575631AAEE66B9589B55321821F1489475C79326922A6CDB34F3CC52722DFDD77D955C4F8307DFAF4525DF97062499948235FBEFFB53FBECFDA1579129146562E4DF3EB8F6B58B7C2E6EC1937F1CDA7ED18851E180A715CA35E15179B44B496CA54ADC69846E65FA2CE69AFA61C8E29F7DC343CF51BB6404410EE0D6CC9C850F93450381888600D19998D375E9F40614A4925D7F90B56808F42A54104A40FE9D3E7B0A83AFEAB5FFF2A20278D607C5D5DAC6AF0D00ABA3AE18F7F784D6C1250535323A5188541846BAEBA55CC6609288E14C7D7A266D532D84AD5476226A8EE9A2F6404A292183A295DF0F49945775746F7C40864B13D0F813464D424A57C14CBA8C424A96799C46429EAEB1B71ED4A3E7CE74B96281E8F470C2A2BD36CBE453F7C7F89C6212BCC5AB15F078169F0D9E7DFF2D4D36FB26E9D81E5D4AAF328D50D3558BA2F0802656F935896A57B3D9530F2343434C8ABF890575E798D4F3FFD94E79F7F8EC79F78940F3E785F8AFF27957E3EE6FDF7DF2FEFD7AE5B43560AB772E57201AA81D6D626060CEC556E1B6F3C894D37DB842DB6D88CD0EDDE51A5A76DB7D991C9933663EB2D776283099B3074D07A2AFF8CA6B1B691C6C666060E1CC8CF3FFFCC8FF37EE5A75FE6F3CBAF4BF9E5B73592570D048D985603ED9D01A9CA46FAF4EBAF7A6C77B99C954824F8EEBBEFE44D5497E7925366D7300C59E1A2E461112677C2ECA9EB4A9EA6433A9D2504755883FDE69BEF082D5EAF5E7D78F5953F696E1FF0F4D3CFF0C5175FB2764D3B994C96F05E5FEB629A36615FA5A2A73E32E47301A6D6DD301C962A71D4DD652AF636B8FEC6E7B8F4B24764955D6AEBFB32497983F017FE5F78EE69FAF66CE0866B2E66B79DB6A4BEBA0257EEE6D42947C82B2BB1D9C61B29595A28270DEFBFFF7E7907E72B07B03BBDE43E6FB2C926925123797918E1D85DE942B748A790F7E5414431028FB5AAF1BEFFDEDBF28EA631F5E8A37852F982A54B97E26ADE35350D2C58B898F7DE7F97BEAA1854D54525D7129D1D7925675F230CD32C338E6D25F00A09191404E3F50000100049444154AB0ACE9C79AD7238B7F2EE9BDF33F7F3852CFA2D4BFB6A8755CB7C6CA34E638E13786A7E14FC985A42E348969B49AAFCDEB1AA64682C1193836325C9E73C8DC7A667AF66E9496F42DDFBFCD31F09B7BEFD630C1BDE1A378BD686E1FBBFB609597FEDA568E0C6B85E7D6A0DE57DF8F69B65025812E180A6A62692895A7EFE69396B57E72927A764694B413B6E344F759D4560742031138967297AED386E20E5F008BD9370227E9097921608E3EDB0B6E7F91902956E02015B6824D0857E90C58D1518396A08F9ACCBEBAF7C869F33895A1EA3C6A41834045DB758FD2FA7505A22824B2BF1B6966BAE7882954B6AC874F6D3988708D016B58AEB72C54EDC684400D67D728D3CBFA83140EF3E3DE923C5B9FC924B559A39590A79217575D56542EAE85C27855DCC026585C3B1EEBADB36EC77C08E6CB1F578266D349CF5270E66D3CDC7D1A367251F7FF61AAFBDFE24B16491EECC32B5152C5CF2AD00FA19758D11060E6862C9A2DF5823ABF3BEDCC6716346D357CFDE70C34965F0855FE34304168BF4E1920B9F22664FE0FEBBE7F2C1BBEBE4868D64CD1A930DD6DF84430E394C99DF611C75D4D1E57AAE2F0F23168B13BA748E1D210C1F7CD5DC0D412E9BCDC9CAADE28F7F7C45B232CAF73CF0C0036CBBEDF6E5A4D13DF7DCCB534F3DC373CFBE2037F7394E3FFD4C4E3C613A5F7FF59DE464E04412228F3C9EAC0B4684B8D67DD9CA76ADADA3FE623CF4E0ABCA2D9CAB3CC60A9AEBC73266E446B4F66CE299E71E62EEDCB7B8ECD273B878CE79BCF2E20B9C76CAC9CA309FC609C71DCFE5975E267D282A59369E2BAFBC92871E7A88CD37DFBC7C3C76EC58AAAA6A085DDB905022919848BA485EDE4232512542C9F1EDB7DF72C8A107B0FFBE7B73FA193335E71C89448C307F3070E0406EBBF56E32DD1EA9649D88EA7DE62FFE8ECDB71C5F5E6FE425BE27A3D0DDE59509A1A4183B95AA96553728E52AF8ECA3855C7AE1DD9C35F33A4E3FF9464E9A768DF63731FDD8AB551EBB9907EF7E8BC5BF7A643A52E4BA2B65B5AB28666A28A4AB29642A59BDDCE7B1875EE38C999772CE5997B17C693B04B69E1561E34D2650907B5B2A44F8C31FBEC315171C72C86E948ADD7BF3AFD8CC7FC5B50272B0D3A67AB0B48CDF7E5D4C3EE72B76B3D974B3C97AB0CFCD37DE45677B5116AE52422F10891A6CB8D1781E78E8069E7CF6760E9FB23363D66FA5B9A78D6FB40B6C1D5836728BD212788A6229A3E1F8442211C27B3D3F27AB21120802DC888D617AF874293B3E92F057EEBEFAE237A29AB96D7733F598CD281A5FE9DEB55A8015E472EBD45F5E75BA1F1839723BA291C13CF4C047AC599DE29D777EA6B6BE0EC32E8A0D1D5D9BD7DE5233304D83D0C38846A37A6FD1D2A3516E5C82B1E346B0CFBEBBAB467905BBEEBAB32CC52C76DC717BFAF46D11F05B94E9EE57569CAFBEFE9CA79F799CB973BFA0AAAA821A65768BA51CB57529D6AC5D425BFB32264E1AC590A1BD65159AE8D1A356AEFC7A34D4543374F060C62AC3BCE5E69B72F69967AA54B417FD070C513F2D02FD465C30E77E3EF974155FCE6DC7309AA40029B9BB361D1D1D65973F21AB1C4856A1B5CA2A6E8CC5125A075F16D4918CF352949704A42B38ECB0C3159F3ECB9225CB183D7A2C7DFBF6A7A3BD8BE6E66679234D92D7489A9A5A0490ACC6B087CEF750096B0EC71D7B02ED6D1D846538C3B028791619D5631DB79AA79F7B892FBFFA9E6CC6926BDB44DFD6910CEC3B92154B96CBBAA5D96F9F1D38EDB4E389472DBE9CFB393111CDB8B113384A75DEA953A7326EDC187EFBEDB7FF55723A53F36F15998609C376B9CC9EE71126E77CB9A5A55209C330441C81F20F6B79EFDD8F38F1C41309CF8789BA3DF6D84320DD5C967C572EB8680E2111F4E93B988812599D1D5976D97557C68C1B425D5302F9CC20820BADF2575FFE4875753575F555F2503AA44B31420B1DD69C092264D326E1FFC4D8B6067EFA6E0D8BE7E7F8FA8B953C74DF9F38E6A873D873B7A3D8639723D979FB43D87FEF133970DFE97A3F95C30F9EC9BD773DCF377317F3DEDB5F33FBBCCB795FA5AF70BCFD07B692A888C803E9E2F1475F80128C1A3590FADACAC3860DDBDBD5E0FEAA97F9575DA58BFAF4392C1A8DD9E377DE655BB1217CF6C5B7048685EDE6D86A9B0D14772E964BF82BB168056102219025CDE5B28A97E71150249AEC66CFFD2731FBA223B9E6A653D8E7808D495597088C1C2140D7B6AD50BF794CC53C816F2996EDC0717D31BFC0ADB82393C9085049B6D8724342EBFDEC332F120AD990A5EE37A092E63E6B3163DFCB322C451E9716C165CD9A6E5E7BF513C5BA07B2F5D6FBF2E147F339EE982BF8E9874E468C1A8D15D1C44C1B0C875041104D785E11DBB604B016918C81ABE4492A1191C27672DF7D77118608A13B7DC5959713664AF3798F0F3FF88C09EB6FC8D65BEDC0FBEF7E4165AA4972A8E1032551962C5ACBB2A5AB55B31D5876D3C3B0A2A9B956722B89A48AB242696A6B52D4D5D4929072BBB643369BC6756D266F38816DB6DD8C152A138D18B13EEBC9BAC5E2AD7CA072DB1F5FFB44893C5BC49066E5CAD5B4B777960116BA90B96C41B2AA229419DA962B813579F2465C7CF1A5B27813E85436F8F4D34FE789C79F224C4E862EF36BAFBD46777737B66DD3D2D22210ECAEF508656197E3EE8305FE1F7FFE4571E6E322F012AB57ADA3E4D92C5A9E61C73D0E61D6059752D45AF4EEDD9B1DB6D9969FBFFD9E950B1672C545E732FBEC53F9D31F5F9075EAE6F3CF3FA7476B6F5E7DFD0329708348EF0511FD838C5B7FBC48D464C0E041B8F292F2729F137F26A6482442329924A773C5E2EF630A09CB344DAAAAAA24DBFEF41BD09F01AA43DF70F34D1C73EC34F6DE6F2FB6DD7E1BB2852CB1449C30CE5FB5AA9D2EB9E22161D4D426D86893714463062525D4F259B8FFBEC7CA04B1F9E61BD3D8244B9F69175978C46291F2DE51F63F7C66265D28EB5E67BB87452D665043504AC89D4E09EC368E594FA7723C6B561864BB9204C51A8AB9940C611DA9780F16CE5FC7FDF73C4DF8D753060EE9A9F199D2BCA842A4C5AC69CB904C45686DAE8B94BAEA4769F9FEAA97F9575DA58B22A5D8A0D16386B9C924626F8F77DEFE508BEE48B906E2464BB2381552A404E102D85614DB8A11712B087F0FF48D37DE022516529550F457D3D0EC32E598DDB9FFA16B3971FA61EAA31FB65354DCE7125A93B00FCBB2CA16556B454009CB32C848C1274E5ABFFCA585E5CBD690CBE5B1A31E1B6EB61ED9D2520ADE4A59A84E5DD7290FC1E0E597DEA5B3CBE04FAF7FCA85175DC58205CBF499A90CEF5A2D608A9258DE341CA2919494D62364C870A1C2B83164F65F7EF91994B8C864BBCA96F5AAAB2F9755880AE4CD4C548929972B1082E6D24B2FD7B863BA1F2A5235528847D9769B9D44226FE9FA14060E77DE7937E1B662C5321E7CE81E9E7FE149AEBBFE4A7EFCE91B8DA993F08F1B74B4756A1C452984A93139BAD7A5B22ACE11471E2CE2FC9CA84872F2E4ADD87EFB3D9500FB46CF4C95730B51790F8661C882A609C71EBECF66A599989AEB624E397946199C5B6EB925D75E7B2D03060CE081071E2CAF55F8D5D11B6FBC11C33008013362C470C25F033CFBEC3375EF421E7FFC513D375A26A1CACA4A56AD5AA3D062398944250BE62FE50679610AC769686A94573200CB84F7DE799B230E3B90C30FD997AEB6D5CC38F9040E3EF02029F02206CBEB58B6621583878CE2FB79BFB1D5B6DB72F95557D2D2B317860834047151EB1289C5C8C81074A5BB59B0608108AB5D600ACAE30C4937B4D0A18ECC9F3F9FBABABA32495D72E995C4E2491252B4683CCEDA8EB53428EF1053E232C062E87A23E8D1B337F1549CD56B56F0F127EF71C0C17BE81E1BB0CBBAFAC5E75F2999B6BD80952512F3C915DAB4072752225569912FB68B843D5D1F687DE21A8F3E73D1336DFC204DAAC2A52057D9D725F1582551792B7E29268350A511A4C8676D9DAB61D1C2D5B4B77593AC7018396688C82246BA3BC7CFF3E6535D9162DCD811027FE706FC959BF9575EA74197860D1ED20FD3A0FC2590F0A1E19BF0AF378656351A0FD867BF5D7123469959FD92A38144C446D53CFEC8AB1A6449C02BE8734BA0D52CCD344E34CDB6BB8CE382CB4FE2F26BCF235E615190304CD794B0626A71316A5ECC9D10602D2A6B2AE93F70185F7DF3234B97AFC6B00202AB8BCDB79E24009B625D07D3B609176EED1A812C17A5A6BAAF2C5A07BF2D9C47636B35BDFBB4D0D243163312979B578169C5304C173712A5A88C6C44EC8F9631216B10963B128AB34A5E0ED746A74BFA81947915A1D50A15E8BBEF7E2883F99AABAF23AA3E1B1A9A9478AB2C9787424242343460403F9AE5B6A65229468F1ECD983163CACAB7E9E69B50A5392D5DBE84683C46AAB20253A0772C97756BD62AD7A0E70505C9DEE2E8638E10E0BB9830692283870E63ECF8099AD3223A3B3BA9AFAF2724C070CCB6E61F8239FC6D9CE5CB9772DA69A73172E448AA64B942C50FAF89441D66CF9EC51F5F7E9169C71ECD8C99A7F0E24B2F70CBAD3771FCF1C7292F700A6FBCF91A4F3EF518679D7B169DE94E5E7DF5E5723F5F2B2BFEFC0B2F32FDE453A5E425296082F5868F60D2A40DCABF88D1DAD2C83D77DF82EB14646D1F1089BE446532C5669B6ECD4E3BEFC18B2FBFC235D75DCB01871CC479B366B1E1C61B1115684DCB428A414B6B2F1986182B57AFE2E75F7FE1FC39176A8CC7F3D4534F110481082486699A229D2821A02B2A13E5734D8D2D140A1E81615308AB186AA61BA15389BA356D1D32201E5F7DFD35ED5DEB183F611C7D9428DC6083F599307184AC79B37433A7F54BF2D69B1F94653961031943AB938A6A04FC02D7DD783E77DC7D053DFBC6F08D757A4E062FE8A4A9D5E4FE472EE181472FE29E87CEE7C863B663E4D86602B39DF0F7F10BC50CA1DC7D1FB2D92296191598115947C9A4F3780A1F37DE6C7DE95E4E630C947BFA094BBA366EF4306211632FFECF5BF90AB3FCF3AFF85128761DB4D1C61B90CDC0D79FFF44242AD3ACFBFAF5EB4B4A2C54DF185309AA370DB2B6A6D3AD01E625705796D1222CAF7CF5E50F524CE44A0612741ECC3CA92A03D3EDA0A2A6C87AA35AB9EBDEAB38E3EC63A8A973747F49F70684D665EDBA15BABE8B53661C2DC58911BAD588DF0C317893C079DD4DD7512A5460F8CD729D7C2D8A4922DA4C67BBC5F2E5DD84FFE74FE8B23536D6327EFD51F4686928F76B08340636A562406D6DBD140342AB6C1886942321CBB314C7B5A4348E2C659E9A9A2A2DB225B7B582A45C13D78908D4ABE59266F9E8A34F98366D9AE2B1D1FA2C4E4747BBAE4B6149417BF4E8A13E22EA3345B8986B5677889157F0D9A75F2BF4F88DAA9AAA72FFB95C4E092A8F9C163C0467A998C7362D793A49E231876DB7DB927665C9F34AF234363673E249D3FFDC6F82B02E1CBA9D969E87B6F6F676CE3DF75C422BFCE34FDFB3D14693CB71FB11471CC65D77DD458FD66642D0F7EBD7AF3CC68808CC756D0CE5211CD7201AB3D58B4FAFDE3DB9FBEE3B1546D42B41F6225F7EF925575F7D35AB57AFA1A6B28ACA94CBEA958BF0E5C23EF4E0FD5C76D965B2827502CDA718568974A68B4D36DB82D05ABEF5E67B4C997284DCF307E515F4D6F34D29B027B22ECA9B2AC93AA594ADFF896BAFBB8E9B6FBD8565CB961196C47654B969FDF5D7D7F5B6E427E597C50E892B62877A922750E896553861D927B7D8FC000010004944415451C21698168165626B7DF202772C91C294AE8C1B3F9A1E3D1A79E7DDB744B44BF8F5D75FE94AAFA2B13925BD72CA7D7FFFFD0FCA7CAF65D7DDB7C28D66C9155710986D34B6C4644860AF7DB6D1BC32802FFD36C9153A64A5D74997035A7A26D9739FED3875E6B184045352981613498564AB1BB48E290A8502A14E575454A97F07710D7DFA4A3FA266792DE70A279EE0317CD860ADB9B1C1901EC7D586F7FE9F9AF97FBAE02F9F37B7546DDED2B35EB1406891BFD269134FE9FEFE03FB89B1D7D09159C07A63EB38F7C2C3A9A8CB60463AC1CA69D226A170972E5B29C1CACA3A518123A27B4B6454E335EC0E2DE462ACC83ADC441B1B6FD1871B6F3D97EA9A58D9F5F355678B272C86AC57CFD8F5FB49C8AB450C6B3188E0D811669C791AFD078DE0B41977F0E3370196D1246B50AB7B532C9ADF29F2B0A4348318327828871D76041B4E9C4443433D5E3E872515C0374019C44031BD699A652023BB5855554D1863FAA2D250F8A135F8CBFB10485E295C489B6CA648FF7E03193E7C3D36DF7C4B5E79F58F2C5C349F78C2A653EC1F2A595757973C927C79CC3D9AFBF1F187DFF2FDB78B308204B5F52D52665F0A91A5582AE9BEB8163A2E573BADA4511C098A825CF8C02FD2A892D9262AC18C1CAE24D2F29552BE18DB6CB30D4F3CF198C28DB522B08CE69DC5B49082D82C5066FDBDF7DEA1AAAA52AEF47DCC98710A7BEEB593AECB8AB47C5CD7261E8F0AC886E65D9092E57022B6D60C3A3BDB890ACC9188A5F25A373BEDB4939ED14628A366791761E891CF77D1541BE194E30FE18C534F62C298B18A01ABCB16E7A869C7B2CB9EBBB35865B9071E7B8C81438773F0E187D1D2A38E6C761DBE12800505A639B5B06CF6D24B2F2B31F919BFFCF20B9B6DB6994293ED79EB9DF71837617D0E9F722413379C2C3DC96B9C251CC791ECA482F85454243526436B1E25F02D7DEE4B8E9A5B248A6798A4AAEBA8696892B52B29FE5C45D1EB66C71DB7C33223F28A1A68EF58C99AB58B09F32EB66DAAA2B10E43E1549FFEB5CC3CF32836DB72145B6C351EDBCDEB9A0C5B6E3D99DABA0A226E52EBE2A8592C5DB25ABA92D77D96926F6BB8FEBA9BF03D03C78E8A944B22F0248E63E1F959695C81F05B6289A44DAF3ECDC2444045658C4143FB92C975F3FD77BFA269D17B408486BAEA683108068733FD3F35F3FF7441F8F9C0C623FA29DB188F270C96AF0858B5A65D0A93A6474B9D0097205C70DB410BDE49EF7ED59C7FD14934B498F8E62A2CB70D279A61F246EB6B121EF95C5156D92BB7889406C5BF6EC49090B252A0ACAEEFD2F5596AEBC37E0D4C3BAFF319F6DE773B315F3BA1BB5B2894B46025EA1B6AE92957F9A0438E2412EDAD05A990E05A69EFACE6A69B9F57DCD28B91A3C6114A660B29C78672FFD6AE5B4EBAAB4DCA5DA5F36659F8A6692B9BBD0ED3B089A8B4611886143C5EB608EBD6B613823CB476AE1BD5B803297C41F7A2C571A40C75ECBFFF815C272B72D24927C90358AEBE2BCA9F99A62E0B4C6CDBC590527574740A0C9D1C71C4516CB4E1E60C1AB81E55950D9289079802964B3E5FC253D228E2C608FF9C4F109679F49965597AAE6481C7F0F506B1F34EDB48811632A07F6F654677A4B2AA82A79F7812CB7208444E05F5336AD4A8B28CC298F7F24B2F61B34D3696A790261A0DC763C80B284A8E85728B44B4806620B048D9B48F25137465D2AA9D7F409811BEFA9AAB08E7D3D4580F22F0552A995D79F9C5DC72D3D5ECB0C356F4E8D14C7B7B378B172FE3FC0B2E64D6EC3934343672C10517D0BF7F7F860D1D8223A0C40442B940E445142FBFF83CC71E7D0C2FBEF82261B26DDDBA7538FA3C2489E1C38773EE5967D3A3A9994824521EAB6DDBE57509C9355F2C94CF55299EF494000B09C6C4C0308CF2F5A18E20B985D7B6AF5B2B30C5D51232028B59BB6615558AA36BAB6B08ADE1B0F5FA12868601790AAA49FFE10F2FE38B3837DE741CD34F3D92A9D30E243426E1E7E1EFB90F5F6F00DDE92E226E9CF675797EFA7EA98C4235F9748CFBEF7D8A6FBFFE95B6755D5A070BCBB2CBE32C147394646AC3EF7B07469A1D76DE58CFF444E0196C897EE8B0BE58A64F475B8EF9BFE5084AB0DD4E5BE95C69187FC566FE15D7509148B6F4686D442120ABDBDAE9948589467D860DEF49C82E61E2C1A41223089927A238B6997B1FBC82934FDF9DBD0F1ACBD5374EA76FFF5A09590A6BF812925F5EB0404A5E2A45B1ED2A3C299F4F20320A301D28F86BC069C38C74B3D77EDB2B21B09E849960EED75F697D82F258468D1D4A437DF84C875D763B80F90B0A7CF58DCD89273DC4675F75B0B6DD60C0C0219C32FD04860FE92B77DBD042FE8A697918A6AD7E227AA24929F08908C09E6AAD452945289348C42D2F7CF8C589A2DCB364A24A2C0B9E8E0D3F50BD7C157EA9C08285BFF0E65BAF95AF0DB3C3A96425471C3E95762532BC92A139DB54565611F611BACBAEEB12E8795B6EB919A17545CC6D069AB0E7A8BF00CB960CA44496E36AE10DB1748E302EFDFC8BAF64C9B2FADCE3DD775F912BFF0623B4F81F7DF02729519EF1A347E008287314532E5EBC5C8A96E7F32FBE26FCCD20CB36E44A374A297C4C591BC7B6093C1D63602B89E8F905B98F5E590EB6EB90D7674B57AF66CEC59771F89153F8F1C779B2B409FA2B231DB52D36DF78322FBDF0149B6EB2A1F21109346AC5C32F70ED8D3771CD8DD7D09DED2CD781379C3C995422811D947005FEC5F37EE6B9479FE4B17B1FE2C07DF6E28987EEA3A858ED3765C3B7DD6A4BB6DD720B76DE6E071AEBEAFF7F9CFD03DC2467F7F58F7E8BCDDB1A9B1966269864624E6CDB7E62DB369ED8B66DCC4493CC646CF3B6DA5D75D6D5CFFBFECFE720F9A17357BABB7861EFB5D75EBBAA8798DA11F1DD52FB2C1DEBA8ADC2170A622DC6DE92C9241139B87990C3D278167359F5CF06CD8D593CD5B8339D29C2429A44DC47850FFAF71AC0EE3B4DA15FCFBE52973B58BA649EE8F55C1A5BD6B0CD0EE329922608A27CF6E954BA556F0FC8499F71E8CE34E3782EB6C6B740170386D4122FB3C92A9D709D049F7D388DA573BB79EC81F7F8E2C3198439F59918326A5C8DB5696F3C1E93CD15B01C45F5DD26B2FFC1DBEA7C5D384ADD4275ACAA2A82E704D8059FD75E791F2B06BDFAD7CB14C33DF5BFFFF24F3DFF2FF79184DEB1E9565B6F81418E254B96611AE77A213BEEB475C9298CB0224BD0FA08E67321E89451B4B0E7BE5B71C229FB3074441DE96C0BE94CB78C2D82EFC529D1A0BCADE9F14975E7B12C07DB46D12282A11D871EB12735F50EBBEFB925471CBD2F09894E2D2D6D8A421BB49F2D7AD8CD969326C8B8B3787E5C75D9F17CF0C98FAA1B3E2954ADA2FFC0716CBFD3AEAA716F8BA915F6EA594F904FB374F102EA6BEBB44F1147C2836559388E53CA5F6C35C0B22C2CCBA2BCBC1C63348D32E8743AAB6BCAF845BF0DC29BFD8C53A614B1CC83163FFCF0BD72C73F4A7DDF74D34D4B79A2018088C0C194743A54EEF98F8A0CC68963B108AE6797F6978D928C97E9FC8E226E8E20CC138DF9EA571AA3109F76C6E95A5F20164DF0F8E38FCBF016B26AF512ED2F870FB34CDE7A73E6CD9DA5B1ED64B168E9A851A338E5E4D3B8EFBE0738ECB02338E3F4B3300F497CF2D1C7742B8A24E458668EC250EEA77E1BF04AA8DE9C4E65F0C5384476F8E38F198AF8FBF1E61B6FA3D1C144485B9F32E93437DF742377DC7E1BB53595EA4BB1C45A0E38F0605E5529AB4D25B0C99327D3B76F5F310BB10701B5F448B22A1DBEFAD28B1C7AE0417CF3F50FBCF1FADB242BCA499627C5A8FAAAECB2A094CBF7E8D143796815555555EA9F199F3C96A5F90829BDA39769B759CC3CE48322E6B1CB5C218F2D80D166CC389BED422CD94C42F398148BD2B806012B56ACE4A7693F97DA565B5B8BA92F8F1A3DB6C418A6ECB1B3B49E38C5824D7757415171A5FA1796E62322504F75E7745C01337713268E2197EFC257DA11E4039A367673C98537F1F1FB5365637132298B64B21CDFFFCF3CFA02A56CAE53C7B4336070B5F2ECDDB19DBC00B0C0FF7D2A6EE0A0DEBA56563611B26E6DA3EC137AF7EB89EBDABBC37FFD6303B6E9FC7FB5F8BE7394B9CBC6F360E68CD9DADD2919DB98B123317737C513DA60E5E84EB568BD555A2A2AA3DAD6AD0617054CB992B3C4634950F449A7020D988B6B27B0F04A036E6A799615922F748B6EB43265CF6D247EDDCBD9E71E23D40FD4E11CCB97AD550ED2AE632D397B8477DE7D8D934F3D8DEBAEBD89175F788D30B0E5E019626551266D355E22CB968A4CAD44A28E286533961D623B6802270A5092A5C10A84E08E86B4AC2C8141F7FFBB548AAAA655EE326DEAEC6CD7C4C44B466194E006D14BE3143FFDF48326CBE3D0430FC53C4278D2C927A8A4314DB5EE1DE4708B94E77696FA9648C658BF616DA90F8E9CC7E4DCC6C163F1FF009FA193061C8C30F29FED99525BBEFDF6EBD2B94D89E880030EA05FBFFEBCF8E28BA5F37CF0C107CA7B5FE0838F3E9482BF9A5F7EF9A56464ABD7ACA1DF80FE2C5BB65C91743E5F7FFD2DB2773EFFF20B8D6B5EE393A22811C611909848615BBEE6C4C726C202E567575E7215471D760C599542A47B918CC6E959DBC00DD75FCFD34F3CC93D77DEC5C71F7C28C1EC19E5DC97F0F1E75F70FBDDF7F0E8E34FC801D2F88E4F576B275F7FF135D75D79AD4A4F17F2C3773FF0EB6FD3E9A912D3C2E5CBF1AB2A38FAD49359B27E0DED12F81AFAF6A62B97A153F9B2293735B7B6E0782E96636B6664A296233B01DBB2702C1B5BDF642A0481EC42F3D75D289037DB622E5E3482EDBB8A9639F28AB1EDA90E2CC716CB28D06FD04006AB4E3D67E17C3A32293636B7F0E1079FD1B8B18DFEFD064B5C2AC37363D88AE68B16ACD4B844080A21E68AC59CA3B1A8A5908586BA5E38B645A190C1161DB66D645FDD72BAA8BEBB7A7795A264959AA4F0BD288EAB767B393619D38BEB6E3C4F0E5A81E378140B2E8EFEB384E6F512628B41B6D4A7F51B1BE9E882DAFA3A62512FBEC9800175FC172FFBBFD85EDADCB76FAFFE7DFAF87477C35F7FCD558A132837AC51831D4CA733E9A28636426545AD502BAFC43F4D5757873A8506B49BA27203D3D950035B28E6B02C0BCF8D94CE6D9C2B95EAC218B32BE3CA2997F0B529B452446245B2F9664D66468316F0EEDB9FE0CAF9F3F922233719C4E8314331658F810387B0403549CBF24483D26CB6D90466CC9CCE430FDD2F039FC615575C26AADB5432E2D6E626B5BD16437BE3B132CCCB20B871A27C3E6FBE9696B2B2325DB3C0860D1B4A0EE1C8019B9B9B4BEB221135507BAD5AB5AA248EECB8E3F69CF3AFB3303F7173FAE9A7979E49D6E6D2F56C4D788372C5B6B6362A2ACAA9ACACC4139DB26DBB340E464033E09151CDB4A979238E6361B699EB99F62C5AB448A0B004D346B3CE50CADEBDFB4A85DE867EFDFAE99A7B3171E2448A45132D622566317FFE82D2FEBFFCF22B6F286FFE5EA251AA3BC3EAD5AB757EAF34D6E65C79516844ED9B3634F3E66B6FB3CF5EFBF0CA8B2F539148929058545B5DC59EAAF39E77EED94CFBF1070E3FEC10964B407BEAA927F8E083F7307D3DF5A453193572349E1C38AF92CF8AE52BF9E1A7A9FCA8A5BD3B851F4F50D7B397CA4D27E0C6E334A8CD83878F20F43C76DB6B6F36DD6233ED13A35B8E6CF92E8D72E28A9A6A3AC476E2B178A91FE8655996FE4F69CC4CDB4B638445596505224A02A99C58491E6568A539B21DD473E6CC000010004944415434DE6544A3BEE8714263EE92D535CCF676D5A657AF5D55B2951E3D7BD353E25D54203078C80005922C06F8E6CD5D5AB2ED88D8DEC60D6DBCF4C27B7CF0EE0FE432511C2B49C44F96E6C9B22C45D13C09B12A735C561585A4A2B16DB92412710CC34A675A4AAAF7BFCE3F41CE195560CB94FAE5D89E7CC825080AA5C054535B0104B4C956BA04A4C9A4AE257BC8E7BB7B68C33FFED9FFB8551B070C383EDAB75F8F1E52FC59B3B69555CBD7291776E8D9AB4E0D08D4A97251A7048F3EF232B7DEFCA03AEA10F52BD5897235D62212F1F145412CBBF09F0E28EF70BD105B796A31C860102D080B4454DB3451CA4C9065593A364F36DFAE6343CCFED23658B86015E954015779C78041F554D57AAC10CD4C673225441D317C940C7C3BCCBF0A689C79FF03F6658B2DB6C08835868219C07094E7F4E9D39B783CA96B58B89A714B83E7D8502CE430EF6631F4B6AABA42746C45290216099573B7EA7A6B84B469705C0E3AF4301A1B37F0D9679F956E9878E79D7778EFBD77545E7995B973E762C0C9B22CBDBB18CAE78B6A999CD57C364061DA94D335CD4FD396CB202B452973A289B220217227C64077DF630A975D7139FF7EEC717202B05E7DFAF2F22BAFF1C38FD388A8B4F1C20B2FF0DDF7DFA856BE41DAC4105E7FFD4D468E1C89F9A10473F3C3965B4D669FFDF6C750E83EBDFB4940CB631CD8B00D5B606222F969A79EC155575D058A6E551515B8329EC30E3E80271F7B846C771B4F3CFA000BE7CD94C30EE6D65B6EE0EE7B6EE7B8E38EA1ABA31D9D10BF6853947A9F88268824920CD96413F6108338E99CB3B9F1EEBB182160F5C478769AB2BBE6AC96B2F24AE2125C4CAE1E4B26E83BB02F194D70BC2C891771D5F776D1EE32A9CC2DB2C0FFAF3FA50496569988AC37395D88EF45349F715CD793EDB98402359B1047B9735EE9404E2530B4CECC9501A2F7DF7F9F790B16B04E2CA9ABBB95652BE6EB9A1BD867DF5D90B9A2133077D6220A595B695F8E4F3FF98AD75EF884271E7E93671E7D8F179FFE00C90058455F4E1C128B253437190D5F81B26425E9544E012D4726AB0015CD306A6C6F6EB8F902868FEC8D65E789443C32CAAF438A0462158E2276B22CC2662A8D9A3EB52B453169647939129393BA466A8059FF4F8BFD4F1BCDB6783E3EA2A1672D463C5DA7928751F53C2F22B44BC8096D72699FCF3EFA8D0FDEF9911FBF9BCDA2051B080A71525D9622B743261DEA3D046C0DB42BA37608C21C798910965DC4187532992CA1685493EB3A718D63844034D9A05C51C28F894C1BD6B560EAAF96E5082462F4ED5F4BAF3E1598DFBC8AAAC67AC82187B0D9C4490CE83F983E7DFAA9E65BCB2F3FFF86296BBCF3CE7B148B01422081430AE3A41939BF85C37F5E81AE1794DAF09FEFE0380EC3868E509EBA91EFBEFB8EE5A28426677DF7DD774BEBA64DFD19F3544D656535E696BF952B56138D4635493129B7ABD861871D4A40115714B22C5BFDF6744E97CACA4A8AA26B06B46A6A6AE8E8E8288D4B8B14DB50466A9E0233FD3539B839C7375F7FA7D2D9264A299A6850ED78CF3DF691D35DC38D37DECAB9FFBA90C71E7B4275DEA7F5FE98F2CC5DE5C8AF73D0811A8BCDB69031E539E184939822012997CBEB3A3E8EED615916EBD76F143D7E8AE34F3C9199B3675229BA6B2BA11D2215FCDA2B2F63F2569BD3D2B8963FA64F53747638F8A0FD79F2A9C7D876BBADA9AEAB66C6ACE9BCFFE17BA59AF2679F7D2EB6D68D012AA327542A924FDC7C8B12B0B8D118961C2C1F06945554B14AD47FED86F572D80865B2D4F6F6D6520AB241CCC7F4DB3C0A1B8944282A7218B0432FCBB24A6D36E3630CDF2C5A5DFAEBD2F805852299AE3485541A5416F46D0B57D7EB6E6BC691FD940BF042398E06844E45FCA10307304AACA0A97123D37EFE017377DDF1271EA634E555D9659776CB20CA2061B419DB7658BD6A0389684FD29D31DE7BFB07DE7DEB6B9952946824A9F134CE9CD77E76A9CDC69E0BA2FA71A59BD178911EBDA39C7EF6A1A5489C2BB42BF2C6C9E572029E288E00D37442DDC35660DB6CB34DB11C5B8E5B2CA5469E0393A54D392E13CC7EFFB4FC978EEC3AC5B13D7BD523F0C618ABAD8ED9968B7918C094499AD66779FAB177C9740A95BA92DC71D353FA1CD100561375EAF0AC4A5CAB5C6AAF433E136A005C5C634C8A825688F292180529C1ED2D29ED17279752EB0B098A99A4A28147D42B1732C20A3101D789959CA5A848BE72F502E6CDFF83997FFDACC1F1983D6F2EABD6AE239B2962EE3AEBD77720071E7018BBEEB227175D78790935CDEF69555426280A48424DB665597260702C574E17FE9FC5D2BB85E9E3C4899BF3D557DFC8917F10457D4BD1E836962C5D469372ABF95260FF9A398B3163C670FCF1C797EAAC8D1B9BA9AB6DE0E8A38E65D2A44964B359A64FFF83CB2EBDA2E488C6308D78669C361012B7B6B4637B2E5139BB1F8BD2DED58979CFC9189B5ADAE8290A7DC2C9A7B0D536DBB2CBEE53D862D23624CBAB0560FD69E8D987CAEA5A7C096A96ED12532E5B5EA6B1565E125554CC658B20F47DE1F99759BB66A3AE91C428B1AB56ADE1AB2FBFE1C0830E29897291B8476015A816AD3BF5B4E3E93FA017EFBDFFBA58CCA93CFAEF7B39F4907DB9E3CE9B39F890FDD49F6E3EF9EC438E38F250A6FD324DB9785F168A6A2F5EB91C57F5E86C41D456FDEA2B2AED6113733C39578621FD07522DA735D1D0F53D51ED1E58BE4B6D433D9658C0B2C58BF8EBCF3FF034279D6DED3AD2222BD5D812B0A1976DDBB2BFFF986AA075321B2CC7C213338B2BA894F951B29D9DC43D172B9B262BA6D0A4B467DDD2E5DC71C3F53CF9E003ECBDF3AEAC5DB68C888E9F34610207EDB30F9B8F1BC725175FC0C5979CCB6BAF3DCB79E79FCA9871C388277CBABBB3FCF8C36FD881CBD08123C948C02AE462C4DC7A625E0D61C1D3BA3C9EAEDF2D1089C69344628952BDDA89A0F6A5E4C4316EBEED02468FEB4D65AD4F68E769EFE8C4D6B818DD058DBB492D43E5C845D598070CE983E33B041A813973E72BB0C04E3B6F8B6B07FBF15FBCFE333AFFB05318E48FABAEAB4480CE72E53FA1A24928B4AC6BA846E3CB92C5AB24E5DBC4A375E4B351DA5A0A5C70EE751246DEE6ADD7BF62E5D20EA165544E5AAB49ABD40024088B71081258C44B54DC3CC75951D683A0A06D85721EFFF7EBDC72E3232C5BD2282777B0AD288B162D25548293C9A4A8AC4A522187DC7AF2961C70E0BE0C1A34A0A43C6EDCD02815753D1F7DF8196FBFF5BE22D5B3BCFACA9BDC79C7DD7CF2E9A77CF5D5575896854144C77671DC887A6EE368606DF35DEF9665615B2EAEEB336CD8303A34F0E6668FE1C3462817DD5C40122F45B3CA8A6ABEFAE65BA9A66D5ADA15119FE0D9679FE5C71F7F9411A4F9F6DBEF79E08107296ABC4C9E6BAEB16CE90AE6CC998BC9599F7DE6F952F4FCF1879F14354FE0FDF73EE0EEBBEFE5BCF32EC03C446F14EA871E7A84C71E7D5CCB93BCFCD26B3CF9C453AA573FC8534F3EC7FDF73DCCC30F3F2AF1EBE5D2F2F9E75F327BF65C29D74B31B5EFBABA06897A9BD1B76FFF1283482A6F8BC8E93F53F4BCE8A24B686BEBC0F3655C56C0E9679E82112EDF7DFF5D1A9BD63174D8206EBBFD664E3BED24D1BD092AAF7DC5238F3CC4C5175F5CEAE376DBEFC8763BEC48603BDC7DEFBD1C77D209B832402FE26A7C7CD9430A57D416A50271DF63C592C59AEF90665500229E8F838589B8E6470336AC5BCF2E3AD7F0C14314F9A3D4555513F13CA2AE004691D602CD878565FDBF17E3D8AE9CD8F31C223AFFAAE5CB79F1A9A7B84582DCC9C71EC7E9279CC08DD75CCD1B2FBF4098CDD22086B0CF9E7B70809CF7D0030E24941632F7AFBFF84D60F4CBB49F59BE7C5929E7FFFAEB2FC4E67ACA810A98BBFDA64D9D0E6AEDE8D163B06D97B83415C3307359D1E978443DCC130A182291A834A16E0C7BF4FC10EC2E468DED53A2D33DFA44957DB4D2D9D584ABB4AEAC3C0E564024AAFE09F402E5C7E6BBEB59A5E0685996824B50BAF3CCF857BF3E356A4BBA7607AE73F98797FD0FDB4A9B42ABD0AFBC22A9814451A5591D328704F4E8D94036D72D5AB99898A84B365320283A726697756B3A79F5A54F79E2DF6F73C629D770C8016773CEE937F1DA4BDF32EBCF0DAC595EA079BD8D7940BB904A524C27B08BE574B5C0CB2F7C2CFAF21DD37E9CC7334FBE455175B530B445ABDBB0EC10D3E1F68E163EFBF40BEEB8FD6E19D8233CF1C4133CFFCCB3CC9E399BE9BFCF60FAF4992C9ABF88F56BD6CBB0A2F832D8C52ACD34363529976CD140FBD88AEE61E06169A2B212280C48FCDF278134378A3E39A50F951887BDE6EAEB9834696B2C4BFDCB1539EAC863308E91CDE4F9FDB73F78FBED77A8ABABA7BF224FBF7E03983F7FBE4A387F6268F2269B8CA6BFD61B43F8F2CBAF4555FF62D5CAB558028BC58B97B1DF7E07947E7A67E8D0A142778FA38E3A8A9D76DA45117E5FF696F874F0C187B2BD1C676745946DB7DD91495B4E66EC984DE927C6D1A7F7002C6CAAAB6A24306658289630FDF799A2FCEB89F8317A34F42A89759F7CF229ED6D9DA5FB958D7E608CCF2C0551C09B6FBE99E19B8C64D6ECD994699E2FBBE2724E3EED544C2968D9B2155C79C5D53CFDD4F32C9298B8A1B1557479135A75AE9ADA1E6CBAD9E6AA28C491D9530803F96D91AEEE0EB5A55B465E2C2D96E24B99D886552C3078C0007A4BF81B3F7A14BEA26F7924C2DC9933784B39FF8C5F7FA7B6BC927C779A6C67B79C46E7D55887C54060DAA1F9C8969C465320C7C8E278B66AEC69F53FA071C33AE5B11FCB3ED7118FFA24C40EDA45A16BAA2AA9AEACA05B11FADBAFBFE4CBCF3F93CE328FC95B6DC951471CC229AA919F24B1EEE8A34EE0B4D3CFE48CB34E66FB1DB6C50005AAAEAC5FD75C9AC3F2F232EAEA2BC9E5BB711C0B9382E4F29DB2C71CC5A216F5D413F8184775FCB41887C339E71F46436F475970376EC492DDDADA2BAF7374E93D8BC2B316174B7E6F69EC42951D31635551862B705AB776238E5C4DB8467959A47E5EC39208FFF0D2AE7FBF75E2C4533D394EFF4A893E9934329075A50BBB0E18B1CB13222E5BB644839CC6167C38B6AE1546E4CCBEF64BE258D5A2D46574B5FBA57F2CFAA5E73EE5AACBEEE5B4932FE384632FE6D8A3CEE3DCB3AEE7961B1FE5D69BFECDF5D7DECBFBEF7C2B5AE56187E52C59B45E7D8B68B23C0C25CC28AFB55534DF6DB75D44FD2E90D11F87F951BB238E388ADD453D070C18C4D8B1E315892648F4DA86238E384C133359D166138C32F9FAEB6F483CA8975167647021B69B50E7D519FDDFF723E4443B1CC72D21A27184742A8B11A75E90A0F49BCA271DCAC78AC590FBEF7F507DCE52515ECEA1871ECE844D37C3F4FFE1871F5134EED6B61C3BEFB46B29F7EB94513A8E474446BBDD763BD05F4E6D80C396236FDCD0542A0F5996558AF686AADFAB0877F5D55773D5955773D34D3795E8EF3DF7DC23677A5625B697F9ECB32F94F77FAEEAC16CE6CC9927B1AD15F31456AB68BA592CCB12A8D4B1FDF6DB9744AFDDA53A9F74D2498CDC64B8FA972B29DD43860CE5E0830F66DF7DF7E5F73F666098424F8968A3C68CE705A9D6A7A9F67CED75378A717C2FDA79257DFB0D1425CCB0FD76BB502C38A453457C2F415B534769AC2AA44C47640BA10CD1004447577B8962BABE8365DB256579E58A1534AD5FC76251C64F3F781F375FA04355802DC74D60FCA8314AC7BA59A8FECC13CF44531C00001000494441546379F8C187384B02DCFDF7DC5B02E9FBF4FEFAEBAF1308611DC7C1F77DDA3A3BD49F2C553595D4D4542935A8D2D58B2A71F561C79D77E290C30E65ABC9DB70D8114772EA5967F0D1A79FF0A91CD93CB0B1CBEEBBD0A77F3F22311F330F96E510571F443475AE0A8C5D7BA2CCC21EDAC45CAA750DD72FE2B805CD33983EFA724E47D1D715A05896D6919380D5CC965B8DE49EFBAFD1F9CB75FE02863E9BADFF9F0B7A19D7B3B1746DCBB2D4B7029EC6ABB2B2BC349F1DED294C7B544DA3B222E926492474D0DFFED97FBB451B9A9BE38920CC793D7BD691EA8636D5075D5180AAEA843A5C45A19867EDBAD5D8DAD7B56C1C7D72423942CEC22E46097311E5CAE5C4DD7AA2761DC5748C54BB4BBE3B06B972D19E32562CED62EAF7F35477FC8379B3578986873A262E3AA1CE151D8A058BCE8E9440640DB1580CCD232B562CC3FC624573639758804F5B6B8AA143866384864D2462B4B7B4CA7947D1A3673DBDFBD4CB101B686CD9009623BA3C96E79F7B9B071F7C5A4E348D3F55175FB67C0546C82B14829273983B991E7CF041BEFCF24BCACA2A3029C530D1EC214386E0A89F7535B58C18365C439BA0478F1EECB9E79EECB8E38E2576B0E9A61338E38C33D879E79D313752ECBFFFFE6CB6D966D4289F3574F0D24B2FC544DFADB7DEBAE470E6364A732FF6BA75EB70D4B98B2EBA88975F7E99279E7C9CC71E7B4CC2D6559C72CA29F4EEDD9BD1A3478B09244BD735A0E23A1E13276C2ED0B4C53CE21830F9F6EBAFF9F0BD77B9FB9E3BB9E7DE3B44D7EFE0EA6BAE60D2E69B316BE69F25407BEDB557B9E5A69B05127772C9259771CAA9673276DC446CCB97F195EB1AD5DC74EB3DAAE15F4C1FD55795AE327EC256AC5ED328104CE1C9AC5C2B8EEFC6950747E86A6B23100DD664B172CD2AAA6A6BC814F2A4F3193A335D84A2922D129EB232A2209765F5E2257CFFC597FCF5EB745E7CEE79899253F9FCB34F78F699A7F84A75E9850B17CA49730C50044FC87ECD7733361181A101737323485491D7F11D52B93435BDEAF8F7D34F72C77DF770F9755773F0D147B3B7806A82C6B8AA670F62E515583A56A5600A8E45AA902310CD0D1D1BCB814290D752C0F5A14FFF1E1807356C25AFD460B522A32BE01838A887F6E9C4D6F106CC0DE897DA92CFEA1C39BC689A51E37A70C125C753516D61FEC590AE5417A090ABFF2398F9CF52FA02A1AB45D7D76635A3040EB60DB512120BA2DCEDB2F9B56B401904353515D8E492FFE7C8FFBF6FF6FFDFB5FF67652C9BAFF084B435F5086D209FD355D5A05E3DEAD4A110A3329AA8E57B51C2C0C174D0C2C32CB68C427389AA0A25A70C035FEBA3B876424B9926DE9358A0CB171310E87B3E5E8AE4841EAE13D5B9AC12329968B376ED7A9DDF2528422E9F52346D55BEFB85D0FA296EB8FE66AEBEFA1A8E3BEE0466CE9CC9F3CF3F2F07FD86B3CE3C8733CF3C93B3CE3A8D134E3C964F3EF9842DB7DC8AA143462B6A060C1C384A0E51CBCA556B31CFB41ACAF9D34F3FB160C10239EE728C30668C68F0E0812C5AB480CACACA92E319C5BB50CCF1E9671F9393FAF8C4138FF1A8CA34C6F9EAEA6AF9F9E79F3174F5C69BAEE7871F7EE0D1471FC1943B8CB2FDF9E79FCB712E9178F61D575E7965E97DFEFCB98AAE7FB15CA2D17A5144137DAFBAEA0A6EB9E516CE3DEF5F8AFEF7F3F8E38FB26CF912FE9A35A3148D128918E6F6CEB40AFBBD7AF6E490430E13333894FDF6DB4F517838575C7939471F7D047BED3D853DF6DC95FDF7DF9B4CB65B401865F5EA15983935912408028DB5A7D9B634372E1595B56CB9C564B69ABC3D83060FA7A6B6A78E2BAA9F01463D8F45935489C6A7457F5BCDA381CA357570A94D8E0CDCDC91651603B46FBCFA1AA70A80CE3CF534A6FD3455F9E8AF9AB3AF74FD95D8B2D86FBEF9465AC37A0161BD802329208A96D63B8E53021B035A3DD537039E67FFEB1C0CC3C82ADF8DAA3260C6DDEC67E6A7A5AD95EE6C866A8D7DD1B2C91A1395E359AA41B709815AD5564742544A0CC08DC4300EED28A7C5B664D3594C892F1E8B62EE764BA5B398BB003DDF2E31A84065B57C4E63246FDA6997AD28861D1404028EED6BDCFC52BF5D4F7E506C63CF7D269522712C99C771E5D8F21BD3564AAFA0F4FFFFFCCF02E3C4FFF9528AC4E6A319938090EAEA4AFC88ABF604CC9A35CF6CA2477D351AB2EAD297BFF99F3CE96FB668B5E3642B1AA42C6A4CC8A60339903A1AE4841A15FFE990EB894616D5304F8E07267AEA302CCB5267D46039BDEB5958764029A957434D832DCB52C31C1954048D0BBE4A4E31BF4C2770752E1B4F48EB3BB6D6BBF87E84197FCE219B510E960F300AFA430FDFC3B7DFBD87291D7CF5E5E74CFFED77E6CD9DCDC9279DC08DD7DFC4DD77DCC7EDB7DFC505E75FC4E9CA7D2CCB1205AB01DB532EB898BEFD8733580E3DED97DF4BC614D1442E95A3C4933196AF5CC692658B19292A6A28D5165B6EC6E8319B48B87B8D78C4A77F9FDE4C1837164BA8D2AF8FD05EA247595992CACA0A2DE5545494138FC7E8A94870E041FB970C748F3D76A7AC3CC961871DC6D9679FC9EEBBEFCA05179EC71D77DE46BFDE7DD84E1430934AB1CD565B3374D040466F3282329D63D488E17475B43276F42624A211CCFDC44B172DE497693FF1D20BCF0934A671CD35D79428F22E3BEDCC8E3B6C2770F886830EDA8FABAFBA980FDF7F9B975F7C8E575E7A5EA5A347993B6F86C4BF17344F19194A5663EB629CD992F11BBA1813E38927CA30809C55FEAF012BCD872B9AB993CE4F5824D5D9C10A8D55474B136DCD4D74E552648202D97C8EAEAE2E72729C36898E1FBCF9364BE7CC67C18C59AC5AB8045B29C9969B4FA2BCB28A408E3160F830068F1AC1E49DB6E788A30EE7AAABAFE6A2CB2EE588A38FE2A8638EE6F8134E609BEDB7C3A8FFE3C78FC7DC326BDA6840B44C4096539A65BE1B07364B6B57075E2C8E27F5BEA8309B91AD44CB64FB5E4CACA040E044082C9BB4FA158436A1F6314B51596C5A51D5B66D5D23A23420A6C89B9693A731EEB76AE57A8D4791099B0DC7DCBB60D88565BB84AA08148B7945F12C871CBE33279CB21F81D522DB2D10EA9CA954064B921FFFCFCBD62707425F8B8EB77476AB806559F2A502B6E5E2C83E8DFDD86A8B634758BE6CA58E819EBD7AE0DAC56D4B5FFEE67FE6EC7FB3096C8AB15EBD7BA079222DE121A59CD1135A55D724D59110CBB2281602CCC43B8E836980E94431C86A5D0E836E969DD77B0E4B3563597FA9D15921ABA1B168402391888C2A5F427DCB52474114B91BA34EC7255A18F45AB9623D9E932499A8A4BEBE96FA1E3EED9D5D148ADD945724D4968042214B5B5B0B26FF1C3C7818B5D5BD55071E85A9A1EEB0FD8E3A6786BDF6DC0F2316D5D4F4E44129C26FC8D842CB62C080FE18BABB565CC6FCDB4DAFBFFE9A44BCA5ECBAEB2E3A6F814E19EFE0210339EEF8A3257A54B3E75EBB138D79DC75D79DAAE7DEC0E5975FAA9CFD6C2EBFE25229BB172ADA5ECED5575F2996702C615894E3EEAEB1414E23C147117E1319F0F632D22DB6D89C2E89437BECB93B7DFBF6C13C6678D5D557B0E79E53686A5ECFA4ADB6A09726F1F8E38FE3B2CB2FD6F92FD1FB258AD08F49917F4AECE3597D7E5CD1F768E9014768DF9E3CF7FCD3BCFFC13B6C29007AFA99C7F8F0A3B779EDF51778EBED57D9FF807D54AEFB03E30C7E44C6AC89D5FF357E21E954B7984A37CDCA5BCD0F2CC4E4D4E6A691551A93DADA6AAA45EF5C817253E37A962F5DC0679FBDA7F4E46E4E3AF178AEBDF65A2CCD5D4D4D9D6ADD0D02FD1CCB449F1DCB6560FF418C1F3FA1340F175F7A09CFBDF8024F3FFF1CF73EF400D7DD7423975D7525A79D7526DBEEB483C0B61ACB7389894E270588A61DD8960047C60F5880655998886CD29442A18083556AB3E74630366596404E9632F62AA72DE8F3AAD5EB09B4A70A0812E442CD039A0F57E78DE28AFDA55372481D6F74A0946AD115151518DB34CBECD9F3B57F801F2DB2E556A3B1EC0239A50CC689E34987C38FDD93D3CF3A5C00E5525459D4309D508067A2712E5700B50F1C9DCF2CEA876C1EF3FA3F8EEC38967C25D41A1BCFF328AFAA242FA66359B644C31CE6D520B6213FDACE7CFEBBC5FEBB0DA5F556E83734D4A92360F2E330B0306253BD78BC65856A40915824028A4E6A8F0625C4B143BD074006DBCE51C87711CAB12DF29A93A2B623A774716D47DF2D82308BE382AB9CC594240CCA46229E6AC3712A2BAB756A87E6C614996E686FE966C89041B81E14C376BC48965CB6435130AA6BE5759DA22627A2B6A688F9158A6A755455D673D699E7934917449197959E0832C0B3E5965B72DCF14761ABE16FBCFD4629BAFDF9E7F492531F7AE8C1ECB2CBCE7C5EFA558C31F4E8515F5A6F26CF0C7C5D5D0D024DCC84C562117E9AFA03D75E773577DE793B2FA9E491C9A68827A2987D6B6AAB3431594D92232A1F53DB6D1D6B6941A0931630D5951CB06FBF9E02892A14AC94135529A237D0A74F0F7AF769A0BEA15AF4335E5A3F60401FF5B70C33FEE6DF6FAAAAAAC04CB461108639D4AB6D35D5E5148A19E5C7B7979CF7F63B6E1135FE5CF96D13861A6AF448297A7ABE452CEE51286631CEDAA3A146147E91528D45DC72EB0D028947D59F67B46E815289F7F9F5E7EFA50C2F63C4887E62126A53D421291AEB8596F48F2CEDAAAF0F91903678E830BEF9E947BEFCFE7B9E79F52526EFB83DB18A321AC43EEA1B7A52535963823BD1A8C6C3D7F56D08E4B0B63E674C0E2DF030F75B7B32EC2008348E4E09644CA0F035F9058992321CE92BCB78EA8927696B6C26D47EB9740E5379C865038A05F5B26831438C60C9E2E52A2F7DC26BAFBEA3AAC82B3C70DF83626D777197AA1E77DFF510F7DFFBB840F9312EBAF85A6EBCE176CACAAAE4B831397D407B4717BE403B17763071ABE124CA6C39734EEB2845E9830EDB0E27D246476733B15882BC029B65BB8ACA39CCF8626874100589C00854345498A88EA005BD8CBDDB3226355FDFECD21C5B0EF29B8094D80D215456951304619576F8DB3FFB6FB76883FC365A5D538EEB435B731B5668CBF832945726B07531CB025F9D2C92A568A5D4CE2E9C6817D1F2345EBC0B37D6A909CCE027BAC1EB5499A29340FB599E9CCECE0AD9DAB1EC8CDE3B2906395CD7C5715C0CAA8672FCF28AB8B0CCA179631315C90A4C94B07496175F7A8537DF7C9D975E7A896BAEBB9AF7DF7F17935B36AA4E59A7BCCEB1A318653599A8C077628AEE393CDBE383F73FE415953A3E97A03266FC18162D5D4C9BA2B8A9F31645937C19E5A9A79E5C5274DBDB5B4BA2D3DB6FBF295A9C50BFD374A73A31836E00C7B4352FE4FCFC8B4F79F0E1874B11FDC0030FC4FCFB49175F7C21AB56AE2127444E24E25449F5374F4919A4EF2171AC412598A028D0512E140619D5A1D78A6DF87292D532C456BA54874BC4234464D87DFBF6D679329A0D4AE3D3D1D189B97E32912067228E224F4274D8DC6462F253E3E09EE7505D5DC9A1871D24E5FB3A060CECC38001FDD8A01CDC53DA421896C63297C9D22DB6210C25A2638C426FCE6DCA4E4B962F63E6ACBF98376F1EA6DEDBAAF1A814806FB6E5169C75D6591C76C4E1ECB2FB6E3C28A7B8E9BAEB292F4FCAD80A34366E94B197515651A1067B24CA2B083D8FE56B566104B06E85BDC0B2292A3C663345313D399DE5CA913D3AC4F85AD4BF9C0C2F941D3436B5B04173BF6CF94A394A37F3E62E90FEF1AD98C88BEC849A88A70000100049444154A5D25C834061F58AD5D2339A983076A2CA763B8BCDECC35693B65135635FAE539AF5DDB73FB164C90A1E51CDFDA3F73F5149B2514E120AD80395343B58B37AA340FC37BEF8E22BE5A4B3E4F8334AACA2BB2B8DE7C654936FC7A419D198C3D8F143E93FA84A7DCA53089BE8D137891FD5E7623731F98101F68258826559388E2300CFF1FFFB0A40941AF44EA8310B4AF31A881DE50B69CA2BA20A46AE7C00D942166C8827A33A26D88A7F7869B7BFDFEA38F6EE3D7B55CB90A0A3AD5D1755B4559E58A52843585047914297C08AE4C9DB2D0C1B57CB95379DC2F5779ECE75779CCAA5371CCD45571DCEBF2E39940B2E3F8E6D761A8D1B4F13BA7268B7052FD1054E27AE9FD76261EE3376EC44290AEB7F6C2A6733FF14898B451864B1C31CAFBEF60A1F7CF0A13AEA4B4CFA9D1D77DA950F3EFC9881838690C9CA90363463052ED9741ECFF195CF2DE7C107EEC397931AA5F8FCF32F280945E6F6CA0E9593BE91E892527E6A0C2CA79AE5BD0F3CC8B537DCC8BA8D1B4A395AEF7EBDD96D8FDDC807792EBBE20A395D2B26A2A7BAF33CFAE8137474A564B4E5DC71D73DEC7FE0C1526D573262D42625836B6D6DD33C580452746391A49C255EFA9ECFE6706D0F1359366C582181ED0F1AD72F63DA8F5F71E98567F3DE9BAF52548DBEBBAB4D51B415CBD2392CA4BCB7966EFA78E98597695AD748D4891089C4686BEF241E4BAA5DC5D2929592BB6EFD5A1E127D7D5EF9712C19E7C38F3FA4BDBD9D9CC60801B2A3FCCD92C31840B22C4B76156ADC2C362AAAF6EE3F80830E3E9CD34E3D8BA38F39818F3EFB9237DFFB88A79E7F997B1F788C499377C24BD612387119721C4FACAC2BD5C16F7FFCC27BEFBFC5F73F7C5D8AA006BC3634B551DFAB374B56ACE4E5575F911AFF14D75D7F83D2846BB9E0822BF47E3D679E7531175E7235EF7DF805E974A8B9B5F953BAC8F32FBEC68D37DFC1E1471EC7C79F7EC185175D2A96F1A098D2B7EA4B9A850B96949CB841E0DD6FC01076DB7D5FB6D8723B76DE7D2F36959ADF5BB5F684AA0EEB366CA4BAA28AB264B98EEB64F6AC85346E6CA3A33DADF108C40CA2D84E8142D08DEB151455BBB1EC508E619191368422694E6299E3855C7AF5690C1F5B4DA23A45BF411A7305A0D0B208AD404B410E6C95E62BAFFD6DDBC1352869E508C23496186AB1982294D346E54706341113C98AAA7BDACF968327CA1CB2B90E6C62BA7688B9412F5915A3104A2D568BFEEEEF1F1D390CAD2126A258DAAB5B39299A784B34C08B78A5C65ACA17B6DB69332A6A4533260DE48E7B2F67DC66FD1832A28E51E37BB3D57623D866C7D16CBFEB6876DA7D532EBDEA54DEF9F0593EFDEA2519C52DFCEBA263D86687710C1EDE40249E574733EA44277EC42159E9D2AF7F03867A1485DE3995318A72E6C30E3B84E38E3D8186865E2AE09F4B2251C1E9679EC5B8F19B958CB9B6AE8EEEEE4E3CCF66F98AA59C28C57AD5AA155C7ED9651C7CC0C18C193516C7F6A008871F722877DC710737DF7C339B6FBEA5D6FB8C193D811DB6DF15F3BBDDC7CA882FBEF852468C1881F9570ECDC3092B572D27100FF23C8F68242E677944C0F2119E1F65FDC646CCCDEE0F3CF0808C23C6A5975C4E4555A52618A1B3FA6759388EA388DB454ED11C02D6AE5FCDAAD5CBD4EF6EDE7CE315E1639E45F31760A265341A252B11C9721D96AF5CC1A5EAC3F5D75F5FBA7BEC24D586FFFAEB2F0A2A91789E5F3A7F51ED4286E1AA6D465F38500C61A71DB6E70F89813BEFB813BD55C232D78F8AD2764BA18D26CB28CA5E2DCBA2B9B91553E6A9A9AD272DA069A8EF497955B5DA9A52EAF033BFFD3983EFA74E53BEFDA6F2EDF778E7DD0FF8E4D3CF38FEC4934A8AB251CC53E96E8D4D01D3AF5D76D985FD0F3890F32FBA10F38FD56D3D7932A61F8EE76ACE121474E1D07658A9FC75C9B2E5CC99375F947E054BE5F01F7CFC11EFBDF71E8B972CC1761CA2B1983484FE02D429F4E8D18BE5CB976B1C3DCC4FFC5E70C105BAFEB6B42AB79F316306F3741E73F34F4662D8C68D1B296A9C07F4EB4BB56ACD996C5A8EDC4EA56AB5F5753D983469129B8C1826B57F6F8E39F6504E3EE518F6DB7F0ABB4FD9896A939EA8EC92959ED325B08E6A2EF28A98B57565DC7ED735BCFAC653AA08EC822787B4C41B0D3B338BB1575B3E62D699CF86C585323657F668DE0DAB741D1F5352759D08AE1793DD56626CDCB56C7D075F6364803E23C6A455B851175B36C03FBCE4A27FBFD5C6F22A2B2BB16D34D1CD25E775CCC0AA539665E1B801BBEF3991BB1FB884732F3886789926D14E2B42F9681719591785A013C7CB10586DB811E5CB4E2399E22AFA0DF6D975CFB15C71CDE9DC7CDBC53CF4E8358CDDBC37A1D74ABAB88148324BFFC17574CBA8F22A03140989C43CB5C52E95991A1A6A4996C5257CF5209EAC24AB418F487DCEA83C55DB504160A778E3ED1759B37E45E951BF6143479057347AE6C9671831643807EF7F0043243CD55657E2D90E73FF9A4765B2864D866E4ACCAD62CB89DB3167E6422EBDE832D2A259D515E5545524052C79B5244B5454ABA3B395952B57529EA824543EA6A08DA164F95C919744E12FBDE24A868E182E67CC631CACB5BD8D40FF955796E9FF4545B308B83E537FFE03C74F72D36D773365EFFDD873DFFD492882E4E4A4E5527933D93C77DF7BBFFAB29E854B97F2CBF4E91435FE8F3EF9A4CE0B9D022E4793BF5EB4B61886D89E4F4491BA6FEF7E449C2807EF7B006FBEFABA8CBD4DF97515C26302D7A62393D2E5FD92039B129961276FBFFDB622DD22CC4F17BDF8E28BA2E31B4A406784B8F3CF3F5F29CD9B18008945A2F4A86FC0009A0136C370CA1349FAF4E9A3397209344AED62000BE5585F7CFA19EFBEF736CF3FFF2CEFBEFB0EE63A29B1A07EFDFAB0B5A8FA05E79DCB4D375CCF1DB7DDC4A5179FCF85E79F5B02CEFD0FD8977DF6DE935B6FB949F5FD594C9CB829E6B1D55B6EBDA9F40FD74D1703F86BE67431B27778E1856778F891FB79F5B597785CE5C0071FB857CAFED3BCF0FC933CF6E8033CFAEFFB78EAC98779E2B1FBF8F723B773E1856773F81107890D9CC4FEFBEDCE6187EECB09C71FCE69671CCFB0E1FD058C8ACAE470DC9096D6463212C17C3752EA5B2E1B689E7304454BB4BB505A178B258868CCC126A7B2A41913570E5B5E5609A15B5A0A795BFB8738760C576CC622AAF33AB4B7E6B43D42282619295D030231DEAC4004BDA20A188EEDE9D3DFFFD97FBF495B2C3C23FBEB13267F324863A8982F9A6AD65952A2136516BDFA94D3B77FAD72C8563CCFA5B3B313B0884422FAEE8026351005B19DA24420874834D044776A6927B43AA9A87328AF2DB2EFC15B13AFC8093E3AA4628EA7B236A6E89015D501E3A4F9A08823648B27A22C5589E8BBEFBEE6861BAFE1BEFBEF60D1A279989F3A8D0ABDD66D5C4524EA881EEE8769FFCBAFBCC8824533E5F09626F034CA445FA6FEF41DBFFCF8338B172D65C58A559C73CEB96CB2C926A51B5CB2D98C8C7BBEE8D95829B257D1D8B88E37DF7A4D51A1377D657CE69CF5F5F518E48FF8513C2F42185A544A9C8BC793D8B64BABEAACE68692743A8D1FF188C462C4053C262A3577B4105801ADCA4F2BABEA1938742459D5E81F7CE8DFAC5EBB81575F7F9335AA9DBB5E54135FA4BDAB5BF47BA10CAA9D725D235F0CE4C8367E3C46C10AE5B82E3876C9492DCB914822E09491FDF8FD4FFC3AED773EFEE033562EFB4FCEDEA11C342570F4E26AB7CA356D1DED5C77C30D54555595FA3160C0C0D23898FE995CBEA76AB9DB6FBFBD4A5A0771D821074BF5DF5CAC65147BA884768AEAC4C71F7FBCD28ABB79E699E76423CD1846525353232DE2955254FD51B5F42FBFF88C6FBFFE866FBEFC8A37DE78838F1571EFBDEF6E4E3DF554CE3EE77476DB6507266E3A86F1E3C72AED992C67DD82DD76DB816DB7DD9A5D76DD914D278C65AFBDA73071B309FCF0E3770C18D05FEBC671D861873261C2A634D4D7D0A76F4F1AEAAAA92C8FD3D05085EF4222EEEB5DE323BB33DF8342869C686C460E124FB8DAEEE07A16AE40CD712CB2AAB5979525A9AC2A97ED7A9A475BDB7C9A9BDA940397695C8BEAC72F9C75C625DC71EBBFD9B0AE8B889B5434B594126431F73C8461583AC6B66D8AD2414C7A91172B303611F163727EB43EC0D7E75CD6A2B531C382796B4877041807F7DC080503040A4C81EC5D29B7F6F5B1F51FFFF0B2FF619B3685E5860AA86DB4B5B5E138CEFFB398065B32A28C54E32094E1E8A2867E98C81471CB44693CD2FFE797402C7CA2D1246A5B89AA1931CBA88AE67CB65FC472BAF1E229264CEACF332FDDC1FDFFBE86134E395851594DB043E5A7454C2EEA0B40BEFFFE5B7EF965AA8CE143C68F1BA19CE95A6EB8FE2219D8381A37AE2612B54924A3D88E43754D03E7FEEB42C9F8DD8A02EF73EEF947B1DF815BF0CACBF733A87F0F460E1F4979B29A9AAA3AD6AE5E233098232391630DAA66A79D2772F125A7C980F7A0A36323874B38CAE732A8CB12885244E4648B162E2597331310113D4A629CB8AAAA06CB7258BD7A354B153D870D1F4EA86E44E331396B0ED49FCA9A4A028A44B46EC192E54413D5D85E1C143DB7DD6167E58DD7282A6C82E3789AC4286DAD1D12C29A308F1EA644B7628932FC7802F379DDFAF5623D793AA5425B96856BB9242271ECC0E6ACD3CFE6866B4DF47A80F73FFC88830F39BCD486AC0C252BCA6E40C680CFD34F3FCBDE7BED4BBF810338F0A0833037D25C77DDF5DC7AEBAD983BCD6EBBED562EBEF0222EBBE4122EBEE0428E38F430F6D96B2F76DD7947B693934F98389171E3C695A8BBF955CFFE3A8F89CC3145EDA8E78BB124B18210C3A022110F6C8B643221C7ABC4D1675FE09C8847B034269D1D6D7872AC8EF60E7C097068A4CC525B55495625B20D1BD69722BBE3D82412318DD320860F1F4A5EF5ECF2B21845952103199AE785C4A30E9695C755C031EBCDBA44C2C3750251FB8C6CB14BCE99A54CCEEBDA116C3CD5ED5394696C6DCB270C3C5DB308C528DDAD21F96E8F271E7E8DC5739AF9E3E76598C776A5DD81C63AE2C688CA391DCB153B0B746C802D6389463CCA9271D2DD5D68035105B774770AF374979AC929275EC0A517DDCCA38FBC80A40D12B1049EE7094822029634C282920D68D0F8A797FD4F1B2DCB9EE0CB798C231B64B12C4B68E3625956E9B050031F89FA1854EBEA6E2197EF262ACA8906CF082E151542465F5145D4302FBAF97F1B68DBE6B236AE68A531A654AA4BCEE7134F5878F12C9B6E3194C049D399EE2093D5602BAA25255464A5D2EEB7FFBE72B21DD86FDFBD153517D0D2BC919FA7FD50CA29CBA410979747A99438D07F402F060CEC4593B6FB119B934F3B9C8F3F7F5E06FD28BB4C19C38F3F7DC4671FBFC3A78A0E9F7EFA29B184AD94C0E681876F283DB5F2DE87CF71D22987F0CE7B2FB2F32EDBD1436A3312893C370AD832826EBAE53C914804F36F45F97E448091C2539F5C3960211F3053A58FD6D636F2123ECCF85548C9357DDFB0761D06088D68367AD4A6B4B674C95C7D6EB9F56E01D2B6F41F3058ACA61B83F06D6D1D78B64B3C1EC7B51D0209679665E9FA5D389E47575AD78C4688C562B4B5B5950CC4737C2A2A6AD4BE2CEF4918DCE7800379F091C788892D441349394099B12992F1043939B5694BDFFEFD9832650ABEE6BBB6A11E4FE77CEDB5D778F289A799337B0E8EAE6963112A0F8F69CE3DD7A55B0669287254397741ED32F36B0F9EBC6D0000100049444154A278428ABA1997840C3828E64989797872D8FF9BF79BE92FB55576E15A687CB26A77B7A2799394E399259036BFFC19481432FB9A8061DA79DE79E749619E5ABA75F69B6FBEC21158BB6A87A977C7E351197D1E734C5AF664EE43B8F9A61BB8FEFA6BB9F79EBBF8FA9BCF05AECB49A73B4BFB384E289B8B603BA81F59AD4FEB7C96C6265602DE482482E90F9AEBCE8E34AE13E7F7DFE6283DC90A20EA080BC9FFFCD8C0436FF0D947D359B1A49B5C4AE35AA8A49833EF1538D4904BC7553AF571ED6A8159055DEDB682476FB2A908F7DDF914C5AC40B758C1F4DFE6E13A3142096B593106470393D7DC5801F88EABF596ECEEEFFFECBFDF54DAA2BE783A0932AA8CDE43CCC0599685314863000472E77C4E03E06059DD64721B6594ED4463215DDDCD4041FB4231C8630919C3304FA190C3F16CCCED9DD14815B168B53E071AD034D5B5099A5B57136812E332DEBCE890E73BE424DFB9AEC7C8114338E5D4E3557ED88BBDF6D887210387899AED851D4659BBBA51258575BCF5D60BA262DB89A28DE6C5179EA458E896B3AC14455F4724DECA68A9EBC79FB017FF3AFF782EBCE06CFE257AD7DEBE864C763DF73F78A572EB0739F3EC43193EB25EED4F919188D3D2D4AA5CA69B15CB56D3D92EC713A5C8E7B318076A6C6EA2A3AB93645919EB143190D15A96551AAB1A094605D53D33A934A9AE344539785545359EE3135199AC98839D77984241FDCB2BBAA37CAABDAD9BBA9A1E9A589F4020E0DA0E710145D4F31176CA08B232A490A88488B56BD79291B093D5E2606189E26733396AAA6B39F8B0C379F4A9A7D96DAFBD79E5ADB7E8CA644949E432ED8FDB1ED98E94DAE196D20F43FF227E94542AA33EDB98F3FEFAEBAFBCAD9CF9A1871E2AF5252BB168F58AE5DC7BD79D7CF5F967849AA3CA4A19A7A87F99FA2E63D1BC0572CCFC7FDAA43E5F74EEF91CA852D1210293C30E3A909B6EBE8155AA1327A539D8B23EA30E17C4745A9A1A55137E8CEACA4AC68C1AC56C09794D12AB0AB99CFA1432FD8FDF9833771643870D46C321A76FA1A870A5EE62FD1F43CFA8DFC6098C6877F9E597ABA4F405071C7000471E7924E65A46FCBB44ACC2D0F39636D9A61D128B7A447C8B48D4269797334BF7B1E5E4555509D964076158D475F21A1330775A158B9698A5453E13D2DD61F1E9077378F4DECF38FBA4BBD97FF7F3D86BC7B33860CAF91CBACF45A5E5C233EFE3C13BDEE5DE5B5EE7F6EB5FE08E1B5EE4907DCEE5D07DCFE7BBAF1652CCC9E1AD72D9678AAECE2C8EE6C5B2747ED916F224E1268E0283B987A3D488BFF99FFD37EBFF9FD58EE3943E170A05752AC4D68858960C460B8A50857C280A94A09877B131EF429542B9A88406C8AB21D55D949397E1B84539528A4049BCEFC7696BC92B779BCAF557DECBCBCF7E485BA3F68BD409BD5318E788B8118A720033592662FB7E54C6E49740A028948FC792549457E1C9195A1BDBB855CA73BB44892BAE3A0FDB69E7D2CB8FE7E17FDFC071271E886108E565D5784E92AEAEBC26262090D4EF68D2A23147869265F498A1ECBAFB36584E867CB103F3EFFE44946F3B8E236A54C1975F7C87A97B0E171D7F5875E3A6A68D54D754505616C3F75DECFFE3BCC6B011A687A23123478EC4449298E892A3D189781EC232AC22F89AB02E958D2AE21564BAB2EA4B0D112F4E773AA3FE2714913BB12D0BF3CA0BA1870D1E42502C521097338EDDAA3251A8EFD5359578B625074CD1A688AC83300AF7079F7C44597535871C712481FA60A98DABD7AD259F2DE05936AEE86009184063D2A57E94971CD0531B9BA5009B3A7845792546C4F23C47F3D5AA6E859CAD0AC10FDF7D2FE1E849FE9A3153E09BC1F13D4CB4ADABA9D55C276427452D01F7DC7D273D6A6BD86BCAEEECADE519814A5CD1FBD8638F96603643F3502C1DB76ECD5A550FEE52FFA3A5EBAD5BB74E65B6D91C73CC319847428D0D18FDE290430EE1E0830EE5A0030F29DD2D67C0C718B859BABAD36A4B9ACB2EBB829F7E9AC695575ECDBEFBEE2F40C96158C2A8516330CC699294EAB7044EC6D1CD4FFF98686E9C3527303154BD5BC2A1092266FEFC888B99FF9484B9623190E2DD89E7FA1A311BCF8B09547DB2694751374A419135C89543B152765B46BA3346679BC782B91BF9EAF33FB4CC90463093DFA62DA179834598AFD41C68DFBC47B1608BCE570B9CDA8888E19939C8C90E7CB1239911E61528609AF7BF5BECBFDB60D65BD67F0CC9BC99C1FCBFEB02C1847168B0D56807972AD6ADCCF3EB0FEBB8EDDAB7397CBF6B3974EFAB78F6D16F30C0D729E4374E63D9B9D2C06452366FBC349547EEFB50C7AC94237FC9F1475CC80377BF40211D13DD7091F5C9C1EC525432527CA884C20C7044086AAE9DCB15742E5FDBA33C2D257AC6CCDFB8EF819B78EAA9DB39E1A4296CBFD36036195D41AF5E51B6DA7273AEBAF27E5E7C6E2A0BE668429A2B04089A08CB91C1E5C5163272BD8226BA524EA4F558B4B576F3E3F7BFF1D0834FB1C5E6DBF3D9E7DFAA34711077DF730F8F3EFEB0A8EADD6CB6C5386AEA6AB05C8B826ADCA95C17B17804D7B3F17CA72420C51535F38A84AEE3D029C7F5DD8898C33A0AB9A2285A02CFF6B4BE0BDFF54B8E94507AD095EEC2D639F30AD73A33511954C477159D73C4446BA3FA1CF11C9AD66D502DD9D3B19E04BB15B474B473C9B55771C831C7B0E9D65B12AD2C639A22D9F73FFD88655925273311DED07364189696B0502C198F19532352AA5E59DAB7BBBB5B35DA8DB8AE5B3AAEA3A3037373486757BBE8FFE69C74FC71BCF9E69B1843C78445D05886188A5B281404E0DDFCF1FB74A92330F7CF3FF9E6B3CF38F5C4131421F7239BCD6254F12EA526C8863EFAE813CE3BEF029DCBE3D9A79F53647E9AD19B8CE1C4E34FE2EAABAED55C74609E0BDF69C75D308F6E2E59B24C635BA3B6F9A405F6A1ED9015D3B9E5D63B38FE84934B4B55650DA3556A5CBA64398D8DCDFC3EFD4F7AF7EDC7943DF7E28EBBEFC1F67C1E79EC716CD7912D144A63909728E52B60388EC6D48B6000C2B21C1C7D0FD5C70E09857955123CCD6156D15F068AAB5CDC969896C976EA33848AE061A05E599EE6D8D22E5181A74D50F008956B5B611CC78A139AB27018C1C2C3F36202FC3CD555B5A5B6682889C5A302A194F988F13D333FA52F7FF33FFB6FD6FF3FAB8DD39A2FBED0C1B22CF31183566621F484A2B54CFF7509975E783B575FFEA094E0E5B46E8C0A71EA79F5C52FB8E5C687149D51831D1C19A7996423CB1B4731B43A978E4A4488C981CBF8E2A35FB8E8DC1BA19024E226D4F1B0B4A0C92E8A531645675DCFD3C91C7CE5770A2E981BE4B7D961479A5A5AB9F1E65B54B39C81E5C48925CA51E061B729DBF2C08377F2DC73CFB168C15A2E38F7264E3AF1322EB9E4661A9BBB1026E168A20CB3F0A440767514F9F2B3695C70DED55C7CE135346EE81055FF4014FD65AEBDF61A0DBA87AFFC71ABADB6E2BE071FE0EEFBEF2612F731B97E878CBDA0B421A11CD1A0EAB265CBF0356EC6406AA4E49627CB4A63572C04500C35D1C592806552889C01AA30A45B91A1A0903D67C15C52F96E566F5843608774A53A882722E424E66CDCB89EB6B696D2789A6BDE7AFB1DBCFBE107FCA5635E7DF72DE275157CFDF34F340CE883A73CB5A1772FCC8F2A34ABCEED08508C23B9BE27E3C961595669494A7C32CE1B9550565E568939AF89862945231B87584C735428B04A755E93E3BB72F00AF527A73931E7C48082A296E9B74EA973864A0FAA049C730540050EDEFF00B6DC7C0B0995BFB0ED7693159DBE2A01833452DADBBAF9E9C76925E038E2F0A3B8E28A2B4435DB05ACD5B44AFD7FFEF917E56831FAF71FC8D0A143350FD7D2D6D686EDB932FE1AB202C559B3E63076FC04C68E9940425AC0AC597379F2C9A7B8FEFA1B3851CE7DFBAD77940443C78B10AAFE76D3CDB7F2D7CCD94AC5DA70DDA8E62F27200DB02D1F0B3436056CDBA758D03C09ECCC3CC6E3311CC722934D29BF8EE2F9A1A6B14DECAE8DAA5A4F73B401735309769E6EE5E926F5B12C0F4FB6EC7B095DD7259B0928E47585D0D7B92D5D334F510CD3722C9265117D96A5EB7B5E6CCB8CA5E3806559A5857F78D9FFB00DE3AC054D9ED9C7340A7D30EBFEEF12145D3EFFF8372E3AEF0E5A9B2CE5A9E5CA272D12B16A8C4318F459B2601D1BD7764190A0BBB3A0098960E8EB39E71F2327DB5ADFE3C4A3B542AC38AE55C39A65DD2C99BF118AB6CCC721E6972922C511B489C9171093A74B7923AE434A6D4BCBF8276E3D99CDB7D981AABA21FCFAF306AEBBEA055E7DE137D6AC2A90D3A07464D6E2C7BBB8EA9AF3F8E2CBAFB9FCF21B8945EB39F0806398BCCD146EBBFD41DE7EF373AEBDEA5E76DFF528BEFD7A0EDB6FBB3FD3A7CFE7DEFB1E51AE3C02571156A04C5493D9AAC8FADCF3AF48D5BE8A4B45E56A6A6B4BCE1D511DBBA5BD0D5326CB28EA1464A5AE2FC3B02CD66FD880518ACD52506E196A5D5A79ADA68D156B57B2B6713D392BC717DF7FC1F3AFBFC0BACE4616AD5E4A4543159DB94EFA0DEB4FBA90A24801576A6C241EA159D77AEAF967D9758F29D8FA5EDDAB07BBECBB177E55195BEDB23DCB36AC42B648536B13FB68BD796432A568EFCA894D1B5D01923116E3AC966561C438DF754BF36E28B57156B3AC54ADDCB22C4219B50129DFF7696E6C2A458F5C2E872D23348664A8BEE7D8A5E38B32C4CAF20A36AC59C7809EBDE96A6D63876DB625A5483F71E2C412C0CDFCF32F164BD9EF12587CF8F1C76C3A613336DF724B7AF5EECB1E52C5172C5CCC98316379F7DD774B39BB699FF98D34D3DEEFBEFB4EE2D374A5052922528B6FBBED0E76DF7D0F5DDB62CEAC795C71D995B4B57472F9A557E138BED8C35BECB9E7DE3CF2C8A34454EF35CBFEFB1FCC9B6FBC435EFD8A46928452A925F740080AF414E5F09E17251E4B62025A24E25128667115858BA4295A1D6C3979083BEF3E9A099BF763AB6D47D06F40359E5F201677E4F0694C84CEE9640581B76347F095564622097C457EDBB6B5AF055696B2F288C0248D2D45DD8CAF015BC7F1D02E3A47C87FF5B2FF8B1D36E63451F2154CD43093631CDB74CA2C0263DE7BF7730A395F4B04C78E138B94D3D9D94D5959A2D4916834AE06E68434E81C65C81EC88A82DA6E17471CB537FD07F49050D485EF2551D091BF56F0D3B77F924915753E0D9C28932FA127ABFA9F3C9DEB6EBE912DB6DA9A1DA7ECC54342DCE54D4DE4A33EA75F780E33E7CF63F0269B3269EBBD78F1A52F38F0C05339EFDCAB4B75C04824427B671B4945913DF7DA9F1B6FBA834F3FFB96E79E7B85258B57F3DA2B1F327AD424BEFEF2371EFBF74B9C7CE2BF4824EA08A40364A5AE1A033622CD5BEFBCCBB1C79CC0ED773CC051471ECB2DB7DCCA92C58B4B91C218BD89F0269AD98A166B257CA532697C45D2E68E36E2E5491CD1E46C9083884377A19BF64C071DA265A930C379575DC4D36F3CCFF445B348F42CE7EEC7EF67E692BFE822450F29F0153DAB68CB7412B808CCD2442A93FC34E34FEE7EF2311A06F523D0B9ED9847656D150145060E1EC05CD5D753F92E868C18CAD73F7D4FAF817DE948758A92A6294AAFE8D6E7F2645C20DB459BA25C4B4B53A96CF6FDF7DFD3BF7F7FCD594265B9452C5CB8B8143D32990C268736CE64229349778C2D18A3449D37F6110AA884CC78B685AF252701AD98CD51A1324F2E9D61FC98F1D83204C35466C8992D1C397846064B094C5CD7C3755DDADB22936F3600001000494441543B30CF25B7886D2D5CB850B663617E3BDC94B6F6D8630F7AABC66DEAD67951B3C183865291ACC0735C9E78EC491A6A1B38EBF433D864F8089291183D1B7A30698B49FCF6F32F3435B510F1FCD2B9DF1183696969C113D3735D5B6D084BB69A15105B5628DBED2259160339DB987143B05D8D7B3C83E37773DB9D9771CDF56773D9552773C5D56772C555E7F0C453F7F2F8930F52559DA42076E6BABECE57A4203B46AF406364C6D0A8EAF9208BE5E670A3051CB7405CB56D93AB17157C62B1B8E62740E6474E01CBB22C1DFDF77FF6DF6F42F312AE4AABF4636B2F8386A61166A2CCBB39CE44E6583441CC13C2D8118C7D5A96A54605AA71365351E5124F860C1CD48B94944D8470A61351094C5E2447759DCB4187EF46B2D2C1E4838E284E2E63A924F41D1BD7B7185BD0C45662C0242EBA9A53FE317CCC180AAECB9A96669E78F9454E39EF3C4EBEE01C7E9AF3333B1DB83D773C7C0BAFBEFF1A471C7D12575F7D2FE346EFCE2B2F7EC739675DC78BCFBF5B7A0266EAD4A9AC6FDC888996BD7AF5154A3FC99B6FBDAFFCF7415DAF81B6F6149E9FA4B1B99D2FBEFA8EBBEEB98F4BAFB89CF35543FD4BA598238F3A81975F799344590D179D7F29141D0D96455D753DAE0C22C4C6F1DC529FF06C9A3B5AF1133E39E5521D72AAA21F90B53334AA649726CB9FF36660253DEA344E6D4117AB3BD7F3FBA21974B9597A8CE8CF273F7EC96B9FBC4DA43A4175BF3A3A8314292BCB6FF367B23AD7C1E0491358D5DEC236BBEC88B98163D080FE024158B66C0905897A13266F49975DA0AA7F03CBD6AD265291C4F2DD9263F88AAEC6A162B19854F9561979137EC465D75D7765EF3DF7E4E9A79F2EDDCAF8F9E79F636E84B12C470ED649341AC5809B7160E3CC3688916928C4962CCBC29C371A11B82B9854CA28332A55150588662E5DCD9FE338A5286BF264037A9DAA11873A774AB967265720994C96DA1288D5140AF9920866ECAD60D45CD941221EA5A6A65A1A4D96A43EF7E9D140226A3167E60C8949EBF1D41E37B4A829AFC428FEEA2D03FAF4D53E31058AEF09D4CEBEBD7A9212906D6C5C4557BA0D9C027ECCA610060A429D381243E3E5369144112BD2CDF82D0671C0613BD0A39FC785571CCB905155D8D12E31A56642AF9B84ECD893CF471311AA24F245A5779873399EC6C1F78CF9EBDC39BDE7408EEB478B845617DDE946F6DC7BC7D2FA42982B01A619573386EA46E9BB86D47CFCDBC5FEDB2DA50DA1A26B6729BC1BC5CFB2AC925399C86C591696653162D89012E220E335CA5E3AD345449DF1A26939AACD4DB75C56FA5E5151068217CF8DEACC3A8FA4FE021D4CDE610C99A0094F036826389F0B959FA578F0FEC7E9969A6BD64562115A3BDA7135202B55BA300EDDD8DE4EBBA2438BE86663BE9DE5CDAB64CCABD9729789CC5BFA17CFBCFC14F1B24A76DDED408E3CE20C0E3DE41495A9F663B5A8DEB5D75FCFB9FF3AAFA46A5E7FE3F5BCF1D6EBCCF86B06869E5D78E1859C72DA191C7EE4319C7CD269DC7FDF232C55C969D75DF7619FBD0F90F0B535B5AAB3B67776AA6C75AEEA9E73148D872BF729C8F05A701C0F63E4AE26CE89F8985FAFF87DE674E28A9ED3FEF8990FBEF890F5ED8D6CEC6CC62BF33191B845CED89469E5BBE93FD06DE7D8906922135534881468CCB593D7788EDC622CDBEFBD33071E7D38C3278C26EF86ACED6AA6EF8451D88AD491DA0AD62877EE6C6B65F49021F46D68A0A97103DBECB82D9B6DBB053D87F567AB5DB7A7CBCE73D783F797C6D338956559623F69C2C0B4BF11E3209565E51C7CE08198E8676EF430259BF3CF3FBF34DFA66F06CC8DE39B77470E49312839B12616DB01DFB5C5CCA254575668A98230C4FCE000D205AC50DB7D1F735F41676757C9765CD7C7CCB3715E032ABEEF2A376ED5E9426A6B6B31EB8CDEE049E0F33C0FD30693CF5B04B44B2B6854BF478E1846B7EABD33FE982E25B91B5FFB75777590E9EE1240B5941CB7562AFEB8D163F8FDB75FB074F678222A1ADF83369D231438048A96E6DDD8B7898A66C966BBA9A94D1292C104A6934E3D94C79EBC9BC9DB8D927D15F034479E1FE2A86465F6372CC280DEFC790B31743A9B2960DBAEAE66ABAF79FC88ADC81BC116A8670B9D44E321BBEFB10D071FBE5F093C02CD83E53AA4B3192211ED270F35F314A8053AC9DFFE69B7BFDD66C63F6C6B6B43734D5555951AEB941CB9746275DAB24349E6CD148A190D7616CFB711CBC551B499B2D724EEBCE7727AF58B535D1BC544E262C1260C7C8A798FA8F20447FD2B58AD0CDBA4816C41832EA7B4947F182359B470851C43D7B60375DC27912C9753E4C829EC57F7A8A597689FAFC8D29C6DA2A5D8C6C235CBC828FA0C1D3B98BE231BB0E269EE7BE4566EBEE336DE7AFB637AF51CC8C041C339F6D8E314811FE1C107FFADE5414E38F148860CEFC1B011BDD9EFA0DD38FEE4A3D87FFF7D55839ECCB5D7E9F89BEF65A71DF6219BB16536117EF8692AFFFEF7C3DC71D78D18A572E71D76A22C564EC48DC9786242F834F942113479DDE914CFBCF82C9F7EFD39AE22F29F73FFE2D5775F2FE5C1675FF22FAEBFF326CAEA2BD4EE1CEDD90E7CD52EDBF2DD149403570F68A0234CF1F3ECDF99B9742EAB5BD7D1ADBE7FF7DB4F2C5EBB4211A49D3E9B0C25A6D4245516A5C7D0812C5BBE9CE50B16D1A7BA86B6B5EB98387A14C3478D60E1BAE53416BAE83D7A08C79D752A950DD55C73E555DC79DBED981FB6330F79989F4232116FB9CE317BF66CCC7C197A699CC8946F2CCBA25DE0699C77E79D77C69103271209B1B6A064408168BAEB5824147D2DCBC2EC57515141B94449E3C43215CA12495C4563B3CD449B32D59E8DD11A03B35D8758222E034E9157CE66E8A42FCDC13895EFBB98A518E4657F99D262BEA72428AD53496D839601FDFA90539DFBF5575FA65ED1D0D078E3C8BE40252A40CD6533E8238306F667C1BC3984BA866B3B8C193D4E11314F249624B45C9DBB48265DA050B4D48E404D7388C7E3580E389E851FB1C0CA6244AD40E99049317C2F4E183AA4D33909A3EFF1F863CFC809E304626A8EED611CD9F4A320AA1D52202370CEE53BD55F1BF31342E75F70A6CE99A7B22A49BBAA02C8D25C8D93A331B66DC829AD2C8A6EF30F2FEDF6F75B2D8B4257471756115D340E9A8D7CDE0C669EA2048230B04AF70047148243D1187351DBCD327AD3019C7FD109A8748BED649503B7E20A4D43CBD6C058EA742803401D45EBA1AE5EA84D88E378848143AAAB4826E5B27CE946A1AF4B26DF414186520C8352BE60F2CDAC902B595D89531E67C9AAE52C563EEA0A71BFFFF337466C36962E0DF2C889A339E5F453F869DA54EEBDE77E6EBAE166BEFAE20BFEFCED777E993A4D79DF7C366C5C21A1C1A777BF1ECA6BCA145D07134FC4183C7830A6BEF9D5175F6AE2E7627E64E0D9A79EC4184DAF1EF50C1F3E4C065345E3BA55E433DD8A643E66E06BABEAE8D7AF1FB1AAB81C33C6BA8E2652A26CCD72CAD5DD8D14A33623268EA125D54656D1B1B2A19281C306317CCC28AAEBEB28AFA962F0B06124CB2A28AFAAA6BEA127DB6CB7A314EC90D7DEFD80858B963274D8700E3AEE18466E3A0EA23EF57D7BD06FC8202AEB6AD867AF3DF9E0E30F58D3BC8E515B8C27EF04186610F73D45ACCE12204FDE766B39652BE676D7F2F272B6DE7A6BC68E1DCB21071D8CE7B84CFBF1076E9616611CFCD5575FE195D75E156037C9C9B2A4E4103366CFD2E70C2D6D6D02F03CE655D4FCE9600C08878AD05945C2881B212267EC4877A3C1917986F83A7F3C9A20A26893C96595CA546040C00087010AA34798714C24124465573D7BF6C29730148F27B1E568B6E563DB6E49E45ABD7A2D8F3EFA28BF2AC2F69632DFDCDC44A15028B1C8E696462A051479A957665D5C736A80A99F1CDE5C2B25D12F0C43B694B8662267287BF6E47488357675A5C82992BAFA6E188019A32000CB7274DD0E1CB121DFB7413D8A4692987B25D25D0E9F7C385569DC27D27912D85614CBB2B00500C8798D6FF8119730CC935724AEEB1163879DC773F6B9C76239296C372F70EEA428D6126099D1242600311F8A52E50BF23BFEE1655AF3B79B8B41F04B7B730A9D976432A96607EAA7CD86F5CD9A8838AD2D5D6CDCD04621E7A8E11E8E10394F3BA79F73046EAC5B724B278EE7520C6C1CD703AD09C98022368185634528EA58738FA96A2CD87262CF8AE3599514B35572B679B89E8D1F29922B76E3453D45648732E5A659216ABCB21C3F510E5E8CBC944B5D8D665D6B597B373B1F70205FFFF2334FBDF42C3DFAD4B1D75E3BB3DB4EDB91572ED6A7470F5AA412BFF8DCD35C77FDD51C77E2711C74C0011C73E471ECBAD3EE5C77F5B5DC7FCFDD5C7DE525CC9DFB0B3BEC308101FDAAB8FEDA8BB8F0BC33F16D8BDF7EF885FBEFBC875BAEBB8CA30FDD936123FA0908920C1E389055EBD7B2B2731D15C3EA690A3B698F14A81AD78FE8907ABAC438D6AAB8DE2AC12FA69C375196A0560EEC467CE57C0D0CEC3D989E55BDE85DDF97413D87107404DC7CD9CDAC5CDDC6B6DBEFC5A0BE2319DC770403878C209E4C502387AF9263B48B52D736D412AB4CE054C419B5EBD62C2FB6D1291059BD7C396B67CE235CDBC49C5F7EE3A3F7DEA33BD54EABF2EAAFBFFE5A20F525DBEDB03D871F7128B75D7F03B7DF7C330FDF7F3FA79C72B2AEB90D0529D0575C752537DF7A0B23C78F65B7FDF6E6AD0FDFE74FE5A369691FC641BC4484D51BD7E268BECA2528BA02F6B8F2EEA8687A9B04BF98A273808D6BB9E4C554422BA0B6A1862EE5A8BEEF1253FF533A57475BBBEC291440847477670970516A4D9BEAFADD5D3939BDCBAA551B38FBEC0B98F6F36FB4B476C8595C0E3DFC0866CE9A852FDA6EDA53947D3802AFACF2EB5C2EA3A051242EC7F0749D8C04DC7C41EEE2D8D489BA3B58B2459740CE6C5B218B172E504B1D1C3C1262189EE312062E85BC4542FD31A5424BC7866A9B63C72197E485273FE1E5A7BF264CD7E2146B30D1D8D0F4204C135A196CCD7B312C9297C095ACF098386910679F7798D6B712582D14C2AED2D8657305B5C6D37A5D536318B121D596C3B73CFEE9A5DDFE7EB3C0A97DC3FA5610E8F6E8518F6998EF4535F85951CDBC22D67A5C27424E17771C07411163C78D54DE514D7BC746E2098F8C50D70C6EB750391277B124BA381A84A290A758B08978152C5FB65643E263729482A47ACF8DC99111602892BB96503B46998C36D599A1BABC8109E3B7C4B56DE2AE4B5CB5ECC99B6D47BF9A5E44543E68A8ACA75940636E1AA890F1989AABAB31F8F8E30F99F9D79F9AF85612E509EA7B3570980CF759D5284F3DF5749E7CE219CE3EEB3C8E3EEA38AEBDE6462EB8E0224201CFDE7B4DD1B57D56AE58C477DF7ECE0BCF3F4393EAB1DB4EDE4E6D8F326CF0300E3AE8206EBEE126DE7CEDCDD233D29B4ED88A4D274C022B2A2C7675BD1A9546F6E280030E6180E8FD98D19B0930F662FCC84DE95DDD93C6E56BE95CD3C6E09A7E0CAF1B4C2213C1E980CA48357FFC399F3EC3C7E154D5B360DD46AAFAF4A728C3FA79EA2F8C1B3A823EC92ADA97AFA14BE5A01A959D7EFD759A5288FEA5889B9342EC4AD4695ABD9A7C6B278D2BD788412D20746C45D634FDFAF729A51753A64CC1E4C0B7DF7E3BBFFDFA33116D775D9B5EBD7A48D91D252D61DF92E8F58418C949A79DC2D295CB45D947B2E9C409BCF8E28B0282CF59BD7E1DC9CA0A56AC5A496B6BAB8C3E4F6363236B9A6C440338000010004944415436624522AC971ABE4102A351887D4D4846B5D85973664B9CEB516A537FA54AE66932531E7AEDB5D758B17C15B6E5D2DED605324413A93B3A52BCFAEAEB9867C4431979E3C6664C80D976BB1D58237A6DFED58B814306D3AB4F6F1CCFC538AE01090378DA5D7DCEC8962AF0A31122620A41515384833C89AC54EA9C1CDC7C5EBF76838024AFC8992391F43111D8E4E5AEEB2BE548C94E0BD8AE433653A4B539C7B34FBFC5C71F7E4F475B11E3D8BE17C7BC2CA58586CEDACA9F33626D8184AC68CC62B7299339F39C23313A5218A688C5FF738D8C229A792EBC5044D74997C69F00BA3B53500C169973FEDDF2CF8E1CD89975EBD6212FA3AEBE9640F43627A76DD3E01685D2A6CC922F64890AF9CC058C00611EF636F42A914890D3E0D856115FB94534E2A9411DCA23B2789E4FA8C8E9D8517EFD759614C9666C0D7C6017356759B5BD5B285B24DDDD2A64CBD3B3A107DD6DDD54466B6859DD41855BC91EDB6F4FB50CEEC8AD77E562D583CF9E723003C338BD0A3ED5596859B09C4D078FA0A04138F688A3B8F2EAAB64501E5F4CFD9E13CE398B5B1FBA9F6F7EF99595ABD612143C010ED435F4225156851F4DB05AB46DDCD889DC77FF839C76C69998A8B9FF8107C8C12F60BD8CB645B5D9CB2EBF9A238E3F8B6F7F98CDBF1F7C81D34E3E8FC79E7A8594F2693A23D4DA3DA975FB104F9731FDBD9F59F8E52C6886B0DDA67D51075EB3C7B0AA41EC3F690AFB4DD885DAAE0869D5D04724FBB2F2E705BCF3C23BD40D180C3DEB295456D09D88B1D629F2F59F7F3069DC662CFEF14F06B809AA32011B162DA277553509DF2314352CCF84CC78EF0B9AFF5AC2A13BEFCDEA356BE914AC6CBADD560C18398C65AA0D9B7F93AAA6A60E63D093B6DC5A2076AC6AE7D339E38C3324E2CDA25028D0D1D1F91FB51A87912346B1F34EBB72CED9E772E9259773E10517739044B155AB56297A9F52BAC163FAF4E9A5FDC5E698377F7EC961DA0DCD8E257034EF9EEF53548A94889795CE5F555989E7B85C72C965F497330F1F3EBC7463887990C5B66D6CB11F6357E631DA4B2FBD9839736661EADA3FFEF8A3B6D9242BCA29AF4862F278D3DEE5CB97D1478E6C8E1512289AE7146872846148540CA14BA5B08A8A2A32CA672DD75360F134DF515CD72D2D9ED62D5BBA1264859E5FA4B23A4221E8249FEB8430ABFD03FC88435E298689D24F3CFA4AE91F5548893D949547755427B942AB04B7365C0B2291889C324354C7442245266F3386934F398CF2729B30C8A80FAECE1D6059DA5957CD660AC422714C7B3DDF01AD6E6D6D965F84BFF10F2FFB1FB6C9719DDC860D8DA55D62319758CCD700E4696A54235D5F03E313047945AE02EA25C679E31237DA5BBB30B9B9A5C98FC7E31814B66DD4A918113F2E0747BB7B748832BCFAD2BB1AEF58695291A145A20EB9620A47D2BC51F6CCE0D4D756CB40E314BA8B38598FF34EF917979C752ECFDEFF00171C7332DB0E1ECB61DBEDC13377DCCF2337DDC17DD7DECC2B8F3DCD1DD7DDC429C79DA012D1455C7BF5756C686CE6869B6EE19A1B6EE0F0A38FC296519D72DA39A5FBA81F79F8099E78FC59DE7CF31DAEBCE25A16CC5FCCB8719B72F3CDB7F0E9279F3366CC38D59C5FE0D8638FE5ACB3CEE2E4934F66F32DB7C09341BEF4C65B744AC58E88B6EDBAEBCE4C18BFA900244339312AED24671E7E12E71E7E3C87EEB81BC5C6566A9C04D524A9B6CB183370387DAB7B30A0AA07BD12B5B42E5D4BCBD275AC5FB88ACA988C5C93EA44A298886096505A431FD58C3FFCE03DF6DB7D576ABC286D72CA7ED5B54C1C335646BE5C79752D7366CE6440EFBE4C1C3B9EC54B963278CC268CDF666BFA0C19C25A45475FF963AF7EFD15750A6C667E40BFA646FD7B0E139DAFBCF24ACCEF74DD73CF3D9865CD9A352523370E65E658B387AFB1ABABAB63C080019C75E699BCF9FAEBA5E8BCF9E69B4BDCACE1F6BBEE64869CEE973F7EA7A1774F9AA40C3FF9EC337CFBFD773CF4C823981B675A9ADBA8AF6B2839A17974F28F3FFE285D67FCF8F11C7EF8E19C70C20998F25422199393F72D45DF2FA47198FBA33D8DC3D871A3313F1AB84191DF1CB3C30E3B6084B2B5D24B7AF5EE5D6204994C86F6CE0E2CD7C1445D638F299554CD581AC737F9701858EAD27F9C29974573BFB4648F26920E1DD64F11D3062B102014706C8FA298A4C98B9F7EE265BEF9FC378C9E138B562848A5755C4E63E362590E966591576E5B903DDB5E8A3DF69ACCF9179EA460A1D3D905F94E806B27743E1747E795F7D22496611EFE88288D4CAADF7221362A0DB42CEB2FFEE1A516FEC3D6C0E9DCB8A119457C5C0FCACA13384E04F36FE2F89AC87A93DB69BDA10CA1F8772001EAD769BF9288578028AFA525505E6110C638B6E744B1421F8ABEE86F17B7DF7A3F73672F23EA959355426FE80F0E182AA39D28AB8AD325B168E28471622801492F49A6394BB1BD48AD1CA8D2F329B33CAAFD24095C5CA98D0DC94A46F61B4CEFCA3AA2A2647BECBC3BE5D12493B698CC4EDBEEC403F7DE8FF99590AEF62E361D3F5122D8439C78E2A98A4A16CB96AEA257CF7E6CBBEDF654CA31AA6A6AF9E4B3AF38FDACB359BC74B9A8E444468D1ECDFE8ACCC3460CA5A3BB83FE43FA51555F4EA4CCE25FE79D2403DC9BEDB61ECFA861030895871EB8F30E2CF9E317361BDA9FED361D4943D2A173ED72C60CE8439C801143064AA0DA99EDB6DD8A83F6DF87334F3899F97FCD2ADD74317A934DE85955CD600968D539A895C1F99934F94C277D06F7E48E87EE64D6EC3F38F1B8633964EF7D59B2603EE67EEB973F788701E347B1D361FBB346B9789B175031B81F8D4A6F162C5BCAFA26CDA90CFBB9375FE7C7693F2BEA7670C82187607E3EE8A5175FC1DC9F6CDB2E1B04E2471D758C9CF93E1E7FFC4945DC05DAB70B57206EA8AE11893CCF93E1FA545654D3B7575FC64F98C069679CCE1DF7DCCB97DF7EC7732FBFC278094AA1EF9255DE3A64F808564B51CF89C6CA38292B2BE3AAABAEE13DE5EDE79D779E1CB396B7DF7E9B175E7C8E2FBFFA9CE79F7D9AA2D2AD96961651F666ED9F601329F1471C7918E6796FE3BC8B162F1418D4E3E91AE8F5D1471F517A1E7CD932962A4227C40E0D83F465B3DA5C7220D36E73FD6E8D67210C341345E479D20E90E374CAA72CA0507ADE392335DCF7E252BA7D12D15A9A376478E4FE97A4354CD55CC488FA358AC036F9AC4DC42FC7B19338564236E5118FFA5455FAECB6DB04CEBBE008DC68174610CEE7433C47769F76B56F5220A1361445D89A3AB043AD23A4A1BE1AF35AA3DABFE385AF9BCF7FB7D87FB7C1AC17FBDD98CAE630EC5A418188E88163FBAC5DB58EA28CAAA1670F0D6C125B6731F96D269DE7F75FE7F0E7AF0BB0820A627E833AE86185653854D0DD6191E9F699FEEB222EBDF82666FDB114278C634404D78A6106ABBB3BAD414554A220A7194A454D394307F7A72C19A5A041CF76E7695EDB0A69A159C122CC0574B575963A6FF26EA33E3ABA5A3E5B2819575D759DE8DF61CA5FDFC08819179E7F11E79F732EA3866F4242D1EEAEDBEF2AE5C7E6D8769557162C58C8ECD97324B4742BCA76B3C30E3B70D79D77630CE1B9E75E90C8723609D51F0DF5D979975DD871E71D39E7DC73F871EA0F3CF9E4E314E52C3F7CF515DDA243F7DC761B1337198525A3ED9218B576D57216CF99CB783968BD4496A93FFDC00F3F7D47CE18921388C2E519397A243366CCC0D535DA525DFC20C5DDDCF33C47EB16FD359B0ACF2729832D57A96AF7BD77A367430D99F6367EF8EC73BEF9E4530E3BFC1076D869474CDD7FC69F7FE2380EA3468D21164DA80F21BD6B7BB2F0AF79D82AAF1C7BD4B1D4D7D7F3CE3BEFF0DB6FBF959CC8D4D17BF5EA558AAEA79E7A2A3D7BF6E4A69B6EC2E800C6E96EBFFD0E1E79E4114CFA64C6242C06A5489755E433F9AA59EF47A378111F041603860EE6C8638EE69AEBAFE31ED5AFCFBDF082D20F17DC78E38D5454546028B5A1F277DF7D77E99C078AAA9F78E289A4CC6D9B1F7E28E76DC553F435CBEA352BD96CF30902980DA5ED8601AD5DB78689132762E8FA618AE28F3CF628E3361DCFAFD37FE787A93F690E3BA9ACA966957402736FBC7932CCB4BBA9B54580E4CA61C392FDCA48F56ED3D1968520225B8C96C62E168F10957A9EEA0A71ED6A1AD7E5B9E9BA4798F6C3120AD9720AB9082642DBB6271B95E329507577E5B1AD282665E9EA6AE388230FE0C24B4E215B68C4717364B2DDA56BB4B51459AB54312CC6892818B96E8475AB1AD52607DB81899B8D8210D6AEDF482AEB76F10F2FFB1FB6512C7A1B099D70E3C68DC41350519EC0384A7B5B9A8D1B9B4A033F72E4C8D2205A78241335A425C33F70EF8BBCFFC65466FEBA96F68D3E6D1B1C7E55C7BFFCE84F2E3BFF4E2E3DEF0E36AE0D49777BD8A29F41CEC2E4CB7628679581192771051AE3553EEA529E1C2F8BD043F5D67C2145B91AF2E9079FF2C0DD0F73E9455773F9B5D7F1E6C71FF1E29B6FF0F3F419A494BB071A055FFBB548E0B1DC28F3162CA677AFFE7CF3CD77DC73FBDDCC9F3987B8F619396828AFBFFA1A4F3CF10403060C284596DE2A638C1C394279561F162C98C7BBEFBCCFB3CF3E8FE378A24E59562AD79CFEE72CFE98F117E6151118B4347772EEBF2E52443D8CD9D3E772E01EFB71C4FE8789DECE6663730BFD749DB98AE8AB36B472F60597317493719455D773CE4597D030A80F9FFFF415DFFD3E956F7EFD898FBEFA8C6E72D40FE84DF5C03E8CD96E2BE27D7AD06FC430369FB42556BEC8A2BFE6B066D56A7E91934F9BFA233F7DFD25037A3650ECECE2CFA93FD3B862151BE62FC36AEC22B7AA99E91F7FCDAF9F7DC7829FFF64EA075FB0E5E0D1E436B4F390C6E2D30F3E52DE3907E3BC068C172E5CC82BAFBCC2A04183A9AB5394137044A331CAA4D6565555B3E30E3BF39940E3D453CE1000BCCBF2E52BB16D5B94B2A0A8922B45BB8E8E0E2CCFC589782067B66311CA55DB2ED3F10D3D7A3161E2E61C76D811BCF0C20B1807DE7FFF0359BB763DC7290DDA46F4DFD4E93B057C2D12C78CE26CA8F57031A06BAFBD56203B9BF1E3C7E9BACB5489D88B65CB96A9543850607303BDFBF494A2BD82152B96E18B9A2E5DBE8419B3FEA2B1A9498CE2F152A9EA9AABAFC3713CE5A89525DA9B16F0868ABC8155501F0256AF6C269F7364FB21E65557D540D42D837C9CD54B3BB8F4FCDB59F0570BA9F64AB1C4BA9203A2D063687A569A502E5BC49255BBAE5F1A972DB6DC94830FDD8BAE5423AE5724E2D904B990B52B5A38E3D44B39F3B44BB9E3B60731AABCE726E8684F8302543219A3DF00C81760A352C27828E3E7EF5FF6DF6FD216DBD9582886B92E8927AAE5D3D0A3462BC108556BD76CC4E41F13B6184B544A5C4896EE6E218D1069DDEA769E7CEC0D2EBFF84E4E3DF1324E38E6426EBBF951EEBDEB3916CE6B221EE9254048E0BB1518CA1DF1A225953A9FA3040E8E0F7ECCA6AE47357175A810E4A9EBA9CF091733F0266F3AE5C433A4325FC0C9A79DCDD8099B3371CB490C1BB50981F8793E0865481A483F5AA2ECE626FC2DB69ECC30A9BC26E2F4EDD34B83770B871CBC3FFBEEB7274F3DFD38BBECB2230307F5A5A8F2C0C24573193A6CF07F7EE6E6F65B4A1164CB2D2651962C977ABD4A946E79A9AFE647E81A37AC67C1DC596206053A550A696B69A345D435CC6798BF601637DE733317DF7C39C79C7912A75D782E675E7201279C7B266B532DF41CD24B3ED9C700001000494441548721CA5963721663FC1F7DF6291F7FF325A3C76FCA82398B68D9D042A71CB71089108A822E6F69A53B84BA418388D4D551884758BA7205068482429EEACA0A0C55FC50D4F2ADD75EE7B5175EE1E9871F65CEEF33696F6CA1ABB9834A2FC106A9DC7DEA7A70E2B12794A2DB15575C51726443774D7E6C1CF3F8E38FC7E4934110C8A88B10DA9C71FA59DC7FFFFD25673651748AD4EE5F7EF90593CB1A8DA0A8F051149026CBCB30C7654D7E2823CFA96D194DB4A646ACA38825E73691DBB26C0C73D8638F3D38E59453E8A1B2E068A52E53A74E2D896DDD2A4DF5EDD7BBA44BB44A091F336634E79EFB2FCCB83FF0C003A5EB3EF7DC332501D218E65239F5C3FF7E849754FB7EFBBD77D96A9BC9D2079670D5B5D7D0BB5F5FAA14994DE46E17F3DAB06103A69F06282C2BC4538AA0420A8D1B3B44911D428963AE9880612C6DD27C82424436F3304B17AFC70ACAB5541016130481B97288A51CDAB243E5D33E8E6B97ECD495D32E5CB894D9B316C981AB4BC7B4B7D874B4F80A4277D2B4212097F1F9EDD7D96452216DCD5D74B4A5709C08B575D518F55A43486B7BAAF0D7861752E64A7FB7D87FB7C1ACCF84B9D620B0D3CD4DADA506F7E9DBB334A905D5E03628DC9BC9D87A9BF1F4E95F4E216C23120B09A46C5B969058D135DD6DD3DD899C35AEE8EBE25041908F6A00A258E85DC813EA5C9EED69507DF2325A53E20AAD3C93268FA7A6A18C7C188892E4758D1E14EC1C79FDB762CD6A814784FEFDFBD2AF6F6F868ABEF55759A6B2AC4AE010C51730140A2196E510D81E9DE92C11E5494D1D6D2C58BA90F6543B471D7F0477CAC9AEBCEA125A5A3770FE0567E99C0ED7DF7015CF3CF3A440AA9B9FA4707F259A3C5D4AECAC5973F0050C3BEDB48B22C13EECB8E3CE1C75F411EC3565070E3A608AF2EFADD87FDF3D98B2D72EECB0D324EA6B233CF5FC7D44FA479874F0F64CDE7F47763A740F1E7FFF05F63CF1205EFEFC35EE7BFC5E7A5657B3BDCA55FBEEB227D75C792D0FFCFB31AEBCEA7A7A46AAC9AEE91403A9C22DAF02E5A04545B54C7515D9BA1AB252B247ECB803675D7A3133E6CED6A840ACAA928681FD39F6F453B9EA969B79F4E927F9F49B6FB8F7E18739FBFC0B98BCFD0E44E3317EFEF967266FBB2D03060DC4949C4C246B6B6BC3947D8C031BAAFAC61B6F28279EC7DC39F3296A2CB38A3677DD75177DFBF6E7CF3F67621EA2582DC57FEFBDF7C6FC8288B933ECCE3BEF2CB11E935B1BA7358E62BB3E96ED96965091CA8F4535B619F2AA7EF8AE87B9AE39FEF6DB6F55944CB266E52A225A5F5D5329DA7D4989FA7FF7DDB7148B056EBAE9065E7EE9051E7FECDFC4947B56569693D0BC3A8E43A150C0A420E6DEF03E725A53E39EB0D944CE96E34FFBE567466C32B294879F78E2F12070F9F2CBCF711C8B5C3E4B54A9405A0298E745E4543374AE62695BAF5EF502B3A83E7B5C79E5D52C5DB29230F0F0BD04C582836DF958B26A7928B6138095255FECD07B1AC72DAA8F4584455C76D1DDECB7C739ECB1D3D91C75F0F51C7BF8F534AE89E0D213C7AA948F1458B7BA09D789A9DC96C2B22C2A2BCB107EA3604C3A15CC01422D7FFB67FFED166D88C5ECAE006745A39456050D060CEC8327947285381B37B65014FA26CA6CCEBFF014CA2A742A3B8DEB85A586987CD973E3EAB8AF3CC22128984E47B1E4C04151DFD5EF50B36D90D0E4439E630BCD5C5C3F2F4028EA9CA7623905CC20C51271866D329C5C218D1F73D4B92656AE6A51FE54A0AD394D576B8A7645C35C2A4B3E9327D599A6BBA35B03E382AE6850D35CC7E43BF144848ACA18FBEDB73B63C70EE3D3CFDE57541CC0430FDFCFE831C3159D1FE59E7B6F2B891C5B6DB5A5D4EA511851C594374CD42908780C233011D494208A851C7690D73017C94B4FF0232E1D992EBEFEF91BD24E96C1138753D64F4E19B7D928916A69EB46B2FA9CE855CDF77F4C65C5D265D83AA78F43555902B01934602013478CA655F5CC88AD2D5E54FAA047DE755038A3AABC86FACA3A7AA8B65C95AC1448A6048E686E22D437F424745D7AAA94D363C0009174248075D0D6D14E5EF0FEE30F53659C71097C27E26A3F33BE6118967262C3A8A628CAEEBCF3CE9C76DA69CC9D3B57465DC0084D26FD3091D7A8C9D75F7F3DE6E773CDFAB472E3882CEED0C30EE3C2F3CE97F145300AB4A1E78DCD4D98C85C10185B6ABB610BC661CAD44FD39699336771F4D14797A8BD71C4CF3EFB0C132D476AAE9F79E619B6DE7A2B896BED254031606DA2B501139306545454605B9646CDC2D88F51D60DA8589685018641622D26D2CF52ADDAE4FA5B6CB18558470F0E3DF450B61588997D9E7AEA29941560C0C4756262541916CC5F8279D96E9E6DB7DF02632F2D9AB342314310E6E4A079D2D9367D4ECBB3646F4A848B023A3386A8D46A9CD97232DAAFA0252490D094CB38CAA793DA5C476B2338618DE62B09CAC5332A1DC66315253FD9B8B685EEAE3422088C1D33121391972D59AF794A369936FDD362FFD3C6C58B1FCC12582BD7ADDD28478401FDFAEA82792D9ADCE6367504E2652E7D0655B1F394AD68EF5E8F13292A0AE6B1D49A508EEACB081DC747D68585F79FC572B05C0B3FEA122A82FB114D46A615EC6EDC488A53CF388C54BE1934982921A52D23E8D9A79E629857E78AA21A9DBCF9F6BB3CFFE2CBFCF8FD8F2A7DBCC16B2FBDCC47EFBECFEB2FBDC2BB6FBCC5FBEF7EA0F5EFF0C17B1F327BE65F2415892ACA627CF3C5C7CC98FE23F7DC799D44B7EFA49CDFC0B1471F8EE78498ED975E7AA19C78B054D36739FEF86395CB1D2611EB4956AE5C2D83C994A29989D2EF482032E2D7076FBFCF9FBFCF62C5F2752C5CBA923F672DE0EB9FA6F2FCFBEF924B4659DDB481E654375632C9EC552B89D5F4A055A260B3FAB5463960A79CDE006341F433CC0744356E3D2A2B99B4E5E604C53C811C25EEBB25832B8F46494AEC1B6E95B37BEF4D08E7AD66DABB9FB3F7F6BB3276F048D62C5EC1271F7C4C534B1B05C72125049B316F2E6DA994C6DB935105346ED8C85EBBEFC16039BA635B25F031D73FF3ACD3955AF42FDDF861EAB4D16884830F3E081319CFBFE05CF53D552AB98D1933460ED1AB7423C9B871E328179D773D8FA8DAF68DA2FFBB6FBDCD169B6DCEB831E379F1F9974A517595EACC0604CBCA9278AECF9AD5EBB94B22E303F7DE477545A5D2ADB99A8BDFA82AAFE0DCF3CE618B2D36E7D65B6F51FE7C2731E5D723A40F78029D6D264FA6AAAAAA742D03CC06241CF533E27A8C1C39BC04087788151C78D041188660E8B349A5AAAA2AF17C9F96D67645FD72CE39E71CF6DC7D0A8F3EFC88FAFB2C894419145CC2C0C5FC34725E399E11A576DE751205D2CAEF634ADD464BD7B0048CCDD8D1362A6AD362A14DE8D2D86E041C1DAFF10CAC80A289CC74894DA6B4648897C50965F345399B6110D95CB78E2B500C3224B54DD3445CCEBC617D13E5CA612DBBC8A021BD29EA80AFBFFA8142C17D5187FEE39FFD8F5BB5B1183A0B36AC6F5627C1E4307EC416B2E76893521C0416DDE2CEB184C769A71FCFC187EE4326DB4E4816844EA61C6528595191DB52472CCBC3D23B7A158B05E5AF3270BB4031EC22561660B99DECBBFF0EECBCDB9654D7C60934888964547B078A3455F4EC552B2A9481D02975FCC0030EC344CA0103FB918847291473140B059A256ECC510967B1849B997FFC492F0941855C165FCEDAA757258BE6FD49F386656C367E38CB962E22088B2412314D7292AA8A32F6DF7F5F9544AEE001A9ACBBAB566B8C578DD0F672E2F138E3C78F67C48811ECB1DBEE125A86695D3915955514B1083D97DBFEFD10EB35E53B2A07EFCA64090B211B247AA50DC45A36113F4E2E53A4AEB6A7266C1859198E2D712F93CB10F73DF2E96E7A2B8D89FB0EC596662CD51623A2B6B9E666B22AC3CCF8F147EE9192DCA55CBCA1AA862F3EFE92A93F4E63EBADB661E79D76E34B95CC66FE3183C50B96B07AE51A962BEAB7E9FA662C5C5DE7B4334E35DDC1D14C19473111CD9143ECB5D75EECBFFFFEF4560D360CC3520D77D1A245D20F7629E5D2C62167CD9A85C9A5A372DCA4C029168B61A2ECADB7DE8A89D4266A9E77CEBF18317418179C7B5E496778F1C517B9F7DE7B3122D9A79F7E5A52C0CD79BABABA04902B31D71A2750D866DBADC594F6A5ADAD85FAFA5A4C441D366C18AFBEFAEAFF031CBE1C320802D960BE749CB12F13C5BFFBEE078C739B9FE33591D6E4F05BAAEC55266DA1ADADBDD4DF0A13C56D9B1AD5CC2FBBEC32060C1880F9D59496E676CD5C943F2454664BACCA26AE326159854BBED04D2CEE72D22947F2D4B3F771E53567B1E5E4210C189260D27683D8647C2DC3C7D4306878057DFA27A96D7029AB0C89267278D16EBD6748E7D6912B36125A9D9AEB762AAB62E40B294C99B5B3B30DCBB2E8DDAB3F3F7CFF4B69CC9302AF81037A13AAD53FFFF2877411FF757DFCC73FFB1FB79636BAF356AE5A1FAAFFF49413F4EDD703AC826AC94DA236516C455B4B6814C8718F3FF168B6DD6E921C23ADC626D5D88C90070DB0836DBB72B2807C11D067D775D5117DF6D2CAEF5AB1BD368E397E2F4E3CE5200D1C6C58B702D70E1595D2140A5D72B490E1C3FB6126115C962C5ACD92C5ABE4EC01C9F2385B4CDA9CFDF6DB87BDF7DE53B4F178AEBAE24A2E38EF7C6EB9F95A5DDB12B23B24342141BE939BAEBF84BB6FBD828AA4CBB04103294B949193A314040245814E75652551CF6713D53CF7DF775FC68E1A8DA191914844347C107DFAF4629B6DB6D67B1FC68F9BC0F06123A86EA862C8A8E13CF3FA4BCC59BB9C9E5B8CA65920357ED4A6AC98BD88DA8A7292CA0F9B57AFA5DC8990287AECB7CBDEC42371162E5FCECC7973F8EEE79FC84830B414073A331DD21352AC9F369D0D3FFCCC9CF73E2839F57EFB4CE1C0E30F66FF530FC7A94F326CF428CC3FB9F2C9575FD29E4E692C2A39EFAC735938731ED3BEFA9E5E65B5440A369FBEFFA1686A078324E225AACB4854C46560692CC7D69816701C4B8E51C4E4CB35B5555A179444A4668187A1DAE79D771E3FFCF003C61167CF9E4D53530B45A943398193EDF925CA3A61C2049E7AF2499E16658D6AAC0CA89AF2DF35575EC3F1C71C57BA8DF5D28B2E55D429A7B3BD8BE512A70C885C7BDDD53CFEC4A3989B499A04C2575D7515861A4F9DF623974903282A7DC9AA968B66DB38BD6559A5F6191BCAABCCF8F597DFD0B3A1173F296DC888C198C72E23021ACFF7458353C4125122510F239E9927A45CF5B5AEB69AFBEEBF877EFDFAC91E6EE1FB6F7EE5DD373FC6C60101FBA0C1BD71BD62C946CD8F00A4B3AD9455386CBDFD28AEBBF95CEE79E80AAEBDF9046EBBEF786E7DE0686EBBFF446EBFFF54EE7CF03CEE7AE022EE7EF062EE7EE862EEB8FF3CAEB9F9144E387577468CA9205296A6A5732D7EDC13186589E9BD5A25D69C3483693F4D433DD31C46A8EFA131EA0A6895F8B576EDE32979CA3FFED9FFB8551B3DC7FD6BF5EAB5D9D5AB328A3C3066EC26B8AEFD9F892C20CAE2924AB769A00262C9802BAF398733CF399A447951CED929FAD14621E8D01474627207B3048AB4260AE76913F56863CC84FE5C76CD991C72E414D2F93645F54ECC1D3BBA3645D18F6834D08066E4A43B5351564ED44DF0CD173FF2E6ABEF94F2B8356B563167DE6CBEFEF66BA6A924F3C5179FF3FA1BAF8A7EBFC16BA2D98B972E2014F834B5AEA7A2264645954F341E0850D23AAF45AA3B43C48F1128ACC34B95000010004944415472E67239F5CF252243B46D1B5FC6607247137DD6AE5DCBCB2FBFACE87237975F7E2937DD7A13E661822BAEB99A33CE3A8B93CF3E89573E7983497BEF40A6CC6575670B7F4EFF835E8AD656573756773BAB96CCA72E1963EECFBF9370A36CB9EBAE5CF9D07DDCF8D4E33CF6D6EB4C39F2508E3CF564FA0C1AC0C5E75D409D1BE1C0AD77E0B0BD0F60F37163D9D0D5425B982688B994F5A8E5F7D9336952B9272D5AFEECF32F93568E555E562991E73C76149B98A3129AB9FF79BC6AC99E529DD34E3849694642258D8D2586D1D5D5414545851CD9C1B2AC52BF0D0D365176FCF8F1A5FCD43C0B1C17133191D53020037626275DB078114F3FFB0C6FBCF9268530C0E4AF26D27DFFED771C73D4D15260DBC98991987C77DF7DF72DDDA461A2E68A152B300E7C9028F0E79F7FAEB9AEE5861B6E60D2A42D95BA4C65FDFAF59C7ADAC9985AB3018E279E78820F5553364E6C8E8B44E4A04A4D0C95FFFAEBAF4BED37206318C50E3BEC50EA83B94E5E9A8079378B39CE711CCCE740111D59647D6D1DB7DD769BC6A192F3CFBB845F7F99493E57D458C096932682555410B04B36E0FB7A8F846074A048A6C41E71DAB023ADF8B10E1215392AEB2C7AF64ED07F500D4386F562F8C8DE8C1CDD932DB61EC4D127ECCA238F5FCF1BEFFC9B134F399842B15311DB22A7C03270603F1A1B9B30C058519994732BE828C8B4B53553C887EDFC375EF67FB58F18D6D25CB6D8F48DF21F052CC68F1F0DEA603A95E1CFBFFE242B95CE89A6C9851BF0E29D04EE46F63B64324FBE7033279EB18F3AD8851369A1E83462473B71237268B71527DA46B22ACF95D79F23C43A9F2D260F275616108D59D88E86594E658CC95654CBE75AC9651B193B663055A24AE9CE2C8968153B6EB73B279E702407ECBF0F071FB43FFBEFB70F7BEFB327071F7220C79F781C071C7C00FB1CB02FBDFAF7A22DDD4643FF7A3C0D90C221ED8516DC38588E531A4033B74635378FD8599A2FF3D858366DC02B8E417943D5FBF7E9CBB132D0CB2FBD941BA5A05E7EC5655C7BD3755C72F90512784ED4784C63C0A60388F7AF24ACF0951FAFA55DEAC64829EB7D1211FA57C48986195AD6AE60B3C14378F3F537E8B5D566D4EFBC2D955B4D6498A2ED19B7DF426C403F2EBCFA1A19548487EF79888FDEFE88EA8A2A42CF65415B23ABB35D4413093CC7A74D11C815C53537DB3B81CDAA652B99357F3EAF7EFE314D76911EE336A146E78BBA1EF13CECB1F5F644F321319D2B9BCF6000CA38AE89788E229571ECB8D2949A9AAA522EB9DF7EFBF1EEBBEF621C2522703BF9E49325426D29E57A3AA79F7E6A89A64E9A348901030650515ECE14A51BCF3FF32C7BEFB1273366CCE0C8238EE0969B6E26168982CA825D9D9DD4D5D6966E2A3954C2932DB01C356A1403070EE0D8638F2D51EDFAFA7A0C3B32006AAE6DA2F475D75D572A49C50528AB57AFE1F9E75E64B3895B94D6997D8D839AFB1DF202E284F631EBCC629CBFADAD0DDF75C4F02C815528A0B64BE7377D1FA68AC745175C44AB4A3FB6E5899584A5F91E34A83FC6E183A255B28F743647CA3CF810E4281453847656B68C5EC6855C50BA47E82AF0585AA0A0BE16823C79B1493F9A23709A49155681D7C6D127EC454DBD47513E1A8D394CDA6A0B3A25CE7A5E84F6B626FAF4AEA75CF6631EC5CC6473F37591FFF2CFFEAFF608CB577749356EFE65EAAF8479442D87A871052D365F7FF5A306C547A14C28E2530CBAB1DDACB0AE5D88D5CDC187EDCC6B6F3DCC3D0F5EC205171DC1F127EFC909A7ECC305971CC7FD8F5CC59BEF3EC656DB8DA2BCD2C5F5B3747635615921C54288018D883A16713D6CB5B2AC2C4226DBC1B0E1834AA86AB67FF3CD7718C6655B168EE5622285318C82285F6859C444A98A568EEE7C17B16494790BE6D29DEE2AED17575434885D505E6D0C14912A735C105AEA0758BAA81F8D9052841BD87F10BD7AF45414E922B443B2A27A111986311E5BD74D965748787B8654AE9DCABA326C51B26C7B2B83744CA572EE75EBD6602B32D5DA3E152AB9CDFBE537D537E7A3923B557D7AB07CE306F23A6F4726C5AC250BD972C7EDD8EFE00379F4F1C73191EF5F679EC12FDF7C4F79344E757D2D1DB93CE6DEDE410387F2F9979FE14A34DC6DCAAE6CBFFDF64CFFED778D49860E8968F3962D6443CB469A9A364A787A8E438E3888AB6EBB861DF6DF953D0EDA9BCBAEBE9C99B3FE02DBC2F15CF2C582E6A20293B31B5A6C6BDC478F1BC3B537DEA0B93C18CBB2B484FCF2CBAF545457B0974073DEC2F9640A99D29866949EB89AB3D68E4E3A5369CC6D9D6B944A5409840C4537917FA81CE7CC334FA75B25C0CB2EBB84934F3951A59D2B30AAF27DF7DDC7A502C99F7EFA899B6EBCA5F400C72EBBECA668D5C861871DA1481B2B3D69357BD65CC68F1F8FA925C762318C46F2D1C71FA8DA70171DA2EC5D9D7234CD6354E3E5388E58C51CFEFDE8C3CC10B0987B22C0C6F7A39840E108BC76DF7D77CE3EEB421D9B251A4F50A5D4A34FDF5EBA9E43209A6DCE11F53DA2118F84ECA8289B2916B30406FD4B0EEC80CEA9FF61691E8D0DEBB4381A3FDFB3B0AD22C542163F128A9EDBB477AFE1E6BB2E5509746FFE75E1714CDE6E2286F5E40B81986391E12306A17C93B5AB3612E4C317F86FBC74A97FDE6BEEDC37721DDD5DEB36AC6D25C8424555051535756A98CBEC3F179353ADD8B192A200964EE412E260CBC86D37C0F5D57845E911A3ABD873BF891C7EE4F61C7CF88EECB2E738060E8F107A1BB09C3485621AAC7CA9C39E13C1560E6CEB3C08E132E950465BA97D2C0D84C7E01103D5C7147EC263FE820512AD9AF97DEAEF7CFEF117AC59B941B97B332B57AF63FDC6F52C5AB180156B97D0DADEA4B678AC92F0B3615D0B56C1C70F62D2D03D7CDB2614CACA428926CB093C8F8C64ABB4D47469798A24714C592B232A6759165DE90E2173275945C2A204AB88EDD0D996E6AB6FBF62D3CDC630FDE71FF9F9A34F194219C5E54D4A4792AC6D6D618EF2E41D37DB9E8DD397B076CE12C232872DF7984C4375398314517B0542F1352BE9D8B09A95AB9650569D64F8D8E1DC78C74D8C193D92957FFDC5B25F67E0A6F258390B738FFAEBAFBD4BA7FA3676F4605C21FB21471FC646F5BB3C1EA35775354167374D4B96F3E74F3F72E79D3772E3FD37F2E9D29FE8B3CB266CADBAF6ACA5F338FFF28B98B770811CAF1B4BF396922868BB6EA9046266346F8552682BB17C875C90E5C5979EE389671E9726B119E75E701EC79D706CE9CEB85FFF9C4E8B1C788EE6E4B433CFE4A1471E63B1AE9D1280E594478F1F3B8E4F3FF998975E7C81AF043E11DF62F59A654C98308EB3CE3A834D3619A172E0684C6A6368B4D1246EB9F936962D5F495D7D0F36DF6212CB57AC9293D5B25179F45CB10E7383C7479F7CC859E79CCE6E537666ECF831EC2D0AFFD8E3CFC83E6D8AC580F5EBD7F2C083773378F0204C4E3C6DDA2FD8964F369B57407040612714EDFCEDB739E4F31E813EEF3665172AAB92E4F2695CBBA05D321A8F3CA11C3897EDC4D23AC7F120F4B4DE8C950D415101278FE36475CE8C961CAE3CD90A748D82836F27E4946E0924634ABB7A0EAAE0F0E3776787DD4781D3465B6797D24C0B2FE148E4DB1D270FAB17351304CE6CFE1B2FB5E0BFDECB712333BADA7288B223C14F83594EC48F92EA2ED0DE922E35D00A7C2C399FED1415D13204AAB915E50CA11D829C143BA5067781DDADEF1942D588CD8020A9DEB232A5C109E5A2994C5A0362115A39428A787E52D72962A87CB222CE965B8DC5FCD0402AD52501AA5D45FAD5A259AFF0E8A38F73F6BFCEE1A28B2FE794534FE7B0238FE0BCF3CEE3CACB2F9383AF44A3449F86BE12979238964B5B7BB7CE13D335100D2A961CAE55CA6ED1443B3F4299C492A28C3A1EF131C6552EDA9896333FFCE8BF79ECC9A7F858CEFAD9279FF3F0C34FF1C0630FB341146A55AA83FEA2897DFA0D64D5D2D58C183C9CB41840DFBE3D99306E242D1BD7317AF830361D379E7A95F27E9F338BAFBFFC94F52B97D2AFBE0A5BA8BD68E16CA64EFB9E758DEBE933B0AFDAD9C422959086D437905674EBA1F11854D583A57FCEE797AF7FA0A6B282F2AAB8449DB41C612CA3466EA26B2F6770EF7EF4AFAE67F9CCB9EC38693237DE7A23F9B84562603DCD569A8C17104A990DEBCB38F5EA0BB9F9FE3BC908D08A1465B0458D51282305CFB5696FEF101B2BE060D15769825932D9148E4A883D1A1AB8E6CA2B983F67AED28B3339FFFCF359B46419A1226257779A1E3D7B73F5D55773B9F679FE8517B8E3AEDB4136E1455CC68C1985296DF5EFDF1F132DCD7E2632997AF58811029BADB7C1B08CD1A3C7CA266CCC1C4C9BF63395959525E5BBB1B191679E7DAA94027CF4D10798F3989B590E39E41056AE5C291DE37266CFFE4B7390E6B1C71EE3B453CFC044F30E014E44D1B5A00858949319E174E1BCE5F85E9C480C81C18EA4B26D44A20EF250F525A4147DF5CDB21C2CD90F726275A4B4CDB191CDE7D5464BFB15B194D2283EC82F723AC2FCB9C8E0F5413B8636A19D07A783C06D239608B47F81DFA6CF285DBFAA3AC190A149ED0F5F7CF27DE0441C19AF0EFD2FFE74E6FF620F6DB63CEFC7B6F66CB868E12A2AAB60FCA6C3D5F002D94C8125528EC3C053876CD40D2C278591D915F628AD0F9204611962BBD2628B0476405183415046484280E0522876EB7316D70BD5C90C8E5FD07E3A8FF210C35EB07DA2D124855C86DA3A5F1DED21230BF0EC38DF7CF50B77DDFD206FBDFB16EFBCF7164F3FFF1CAFBEF1261FBCFF318FDCFF30D75F7935510D5EA12BC7D8E163E8D3B317B6224F794D059D3A5F4AF5DB482229342E20124185E79395521BA8AC56AEC96E177AAD5FBF9A8DCD4DF4ECD7877E7D07D2B7673F1AD7B7D3AE125C3ADBC437BF7D46576D84CE1E1534CA125A22EA6F430FBEFCFD67DADB37509BB448C4328CDD6C101F4FFD84B413525DD39BBA9ABE4444BDE7AE9CC77D4F3FCCC7DF7ECA464558CBB7F941917DFEC279254ABF42516EE4C041A455036E99BF882F9F7D9935BFFE49B5C6A51016694E751251BB638EC3E1071CC4C2BFE660AB569D6E6C252EDED1ABBE278BD6ACA5E7D0A1E0BAC46309162C5AC8CCE58B7037E9C9C88377E0A3193FF081AE9F2DA42586453011C6B72D9272C85A2F8A2B80AB4C26D865C75DD872B32D99F6FD54A6FFF433EB97AFE2B79F7EE1AD97DFE0D71FA7AADAB08ED6E6461CC762CA94DD44952FA6BFA2E1D45F7F61DEE285981F2058AB54A26085DCFDC07DFC271AFEC6C71F7F2C606EA1B3B39351024353761AAAF69AC86C7E80CF5073F30C72526D78E699A74B8ABA01D6975F7A954F3EF98CADB7DE8E030F3898871E7A904A45D32FBEFC98DDA7ECC477DF7ECB69A79CCE169B4FE6A38F3E13001C4C595952D72DAA8D1E1462BCF7E6B7B862958E0D159501E5D5395C4F361814C08ECA763D2D0E45415948529FCB282A7005D8B2DB8CEC3B2D2F296259B66C592711933436960FF204DA12580186DD213BD409B1D0917617B696B4F2EE2E693E6BC426F3B980F19B8E940FC1DA35012B56ADED2C7AD65A9DE2BFFCD355FFCB7DC851FC430C69CDEFD367A2BEB0DB6EDB50CCE7E44C36B366CC23E22684E2EAB8A2B015865896A546DAA5774B8614EAA01017D9048165B6872054B382906C761DED1DCB24666530FBFA729EA255D040CBA93550458D40507490F7C9D972C4131E871CBC0F11E5741919EB07E918CC1E00001000494441541F7ECDBCF9AB44A53790CBA70835F865D10409D7A7576D3D71BD9BEF857491BEBD07E2583E9EE7610CC3881D9E17219FC92BE2144928DFCA65D354962789C4E36A5B56658006D629C76C543DB7A9B185BDA6ECC53E7BEDCFB1279CC421871FA974E148D2CA11070E1BC400E5EF3D7B37A89F052C2760C79DB66387AD2613B11CB6D87473458FE7E9D018F9B565FC39F30F509EB5C5A66398B4F944097793394482DD31471C86793FEDCC5338E3EC33193E7CA81CA3891BAFBD86C71F7A8831030773F3C597F1F1ABAFF1F64B2F53D7B34E65A76E2AEBAA48C6136ADF1EDC7BEBEDB42C5BCD21BBEDC3B38F3CC9375F7F47B4BA8A9C6B336AC4281A376EA4B9BB9BCD76DD9EEE042C685DCD3E471E20DDE2013ADBDBE8E86C57BE9CA320432C888514C492A25E842093A32887DE6D975D31CB979F7FC5A1071DCA25175DCA62D59B3D818463D91C76C8A1BCAEAAC19DF7DCC9F73F7D8FEFBBB475B471CB6D37F3C4538FF3ACC0B65FFFFE0294246FBDF90E469936D1B86FDFBE98CA007A198171F0E0C1A5799A39732693274FC6302CB3EFA9A79ECA59679D55AAB91E2131EDC20B2E2EDD073E7BF65C95C10EE69B6F3F67CDDA65AA6B5F2D4A3D58D778970BCEBF44A5AC2B31CF505B9685393F451BF2F0CB8FB3B18B117CCF61E26643F1A269E2C99074AE53766781E6CFD86EA8BE0538B2315B730C883566B28DD24ED6978E2D162C6D7308E4C821E830B35F00FCDF05F98C852D87B6B44EAE8055F4F8F38FD9742BD0140B05B6DB7E4B7205983AED572C2BF6C362735316FFF54B3DF9AF775AB1A25763A1E86EF8FD8F597238D874E2601A7AD41004010BE62FD7091C0CA5B6943B046A98435CEB22FC875A67D5E93C21B69A6E63D91A39455A64D0589DAC6FFA4D03B118AB1012E422A58E1A63B16C9D2348E0BAE5BA8EAB7CA7882D0075ED50D474B426A4028474B65BC66D77FD9BF73FF88877DE7A93A9DF7ECFD71F7FC257A2BE1FBEFD2E6FBCF2AACE9F2190FA1868E2D2A99CF2FA3CE5B172C8CA792D8F50EAB4113372C53C19014106685359A6B358E0DB5F7F65636B07BE22ADE338BCFBF63BBCF9D65B7CFCD557BCFFF997FCFCDB6C322D796A940B856BD6104F35526B75506FA5A80E8AD4256BD8B83EC5DA5529AA6A0651D36B004EC2A3BCC665D1829FF9E9E3F708557AE85ABD9AD1FDFB51138D505B962027B6D0AE72D5C6A646868D1A498D4A4D83870EE2C4638E66F71D776040AF1ED20E5C7AF5EF2B9ADE1B7C175B54B74CE5B22D866FC239471ECFF8FE434179FC54895376590CB72C4E98CDB34EAAEFD28E0D72625BB97839BD1B6AA953ED78DCD851DC2E0A1E08608838149D90BC03B1F2B212889A14C3F33C7EFFED37E5BA2FF2ADA964183557B9B82F47EFDF6F00679F7D16471C71383FFEF803BFFDFE2B35B5D54CFD792AAB56AF28CD21026F03385515D598687CDC71C795DE9F7BEE3976DA6927E202D0B7DF7E5B209AE6AFBF6648A86B2A456AF330C7B469D31832648844B4C779EFBD774B9F7BF6EC5972D69696765E7CF14576DE6547EEBAEB364E38F1680E3C683F8C8DDE79E7BD7AB774EE24A6FDF942165FE384E8F1E71FCF90CE9211DBB3080B45D1EA9D719C8C6CB703CF30435519708A5802E6C00418146464C3966CDDB1D362100B696F5B8C6F3B047917D792DDCA918BA2A0663E42D968683C561E60ECD5324E1CB83885044E318E6104DF7DFD8B8E8B904CC61934B82F3A153FFDF43BF9C0F944A6F8DFFAB3FF5B7B719DBAE8CE5CBC78A5728F16C4064555C6972666FDBA66D62C6F147A383826CAE282916303AB344106B590E3CA24E4CA608781FA53C40EF258611B41B090EACA661291BC2257510E97D1F1453C2BA68860E91A7921A4CE65E708C22CF942874E9261A22299A3EB757517E9E828B0CFDE0773E08187B2FD3693D961BBC96CB3ED56ECBFFFFEEC242A984E67492B0D28CAD9668A41DC7BCF238A2C0E9A4F5DAF482412D1A0E5951765706231BAE4C07E79350B54CAB9E7FE47707DB5259D23DDD6C1E44D3765CF9D77A4B2324957BA9D390BE6B05675CF8A783911F539D3DA4CD0D646FBD265FCFEE55725BAD92E0AFEE9F73FF2CBBCF92C6F6964EE8A256CB1F5668C1C319478C25704F9027363C0AD37DFC81245155735E18A5882BF7EFF8345B3E670D8BEFB9157BE69A92EAA840F272F43140F34D477C3BAF5B8AECBCAB56BE892F3A3F5E67B5C8E6572FC583C4249A9B7507A12C1D54C22E44FD457D29892F027AAD5235E41C2F3D4A7727E510E6AE8AC6C91549043A32EBCCB52544A64CE1D957E70DFDDF7941E756C520A92CD1714BD92ECB8E38E52EE5FC038A2C9876D31A69933FF649F7DF6A2BEAEA674834EAFBA06E18D4BB998434A79AA67D972844ECCE38966AE3A45AB4DA434CBEFBFFFCEE1871F8EA929D7D5D53149252EF3B0C7C1071F5C9A2F47A06A4A61E647045E79E53575A9508ADE53A7FEC8B9E79DCDF43F7EE1DC73CFE1E8A38EC5969D5454444BFB40581A2FC789D0D559E089C75E26D355C0F76D468EECCFE0817DC8A8BC57C815E5F4310AC5A25C2400ABA823E5C40AE18E71623426C50DDA3E87A0308F20D784AB7D5DA514B61CB72861B028A7C7CA131A00D0F8537A05B27B0B2B88E894653409E4FF939F7B443C9BBEFD7AD22D2175DEA2650A7CD169A543FE1BFFB3FF1BFB947629C0BBED9DE9C2D4A93FA340CC8489E3B085529D1D59BEFB7EBA10CD272C46B1F10865D08190D7B16D4299C27F04AD2CB6EA57B610C955BDD32E66718216EAAB5BA9ADDE402E3D5793DC8A1BA6140CD4ACB08823342B842DCA4D9A31A52DEC34B164816439A2ADDBC8AE3C216182954B37F2E0FD4F4B6CB980238F3B8A4FBFFD84A9D37FE4DB9FBEE10719A61749081460C69FB3696EEA62C5B246562D6FD384566A3A20ADFF6734416D1270BAC300275EC6BA8DEDBCFAEAFBBA469C6226648144A39826F7816BAFE7DCE38EE6CA8BFE2507FC18A5C3146345BEFDF357BEFF6D0673662C65F15F2B19D17B3823FA0CE2E0BDF766D9DAA50CD9760C03B61985D590A4CFC86102241FBC040D2307336EB7C9A4A23066D2047EFCE13B52CD6DE4DBBAF8E1C3CFB8E5922BE915ABA04CFB26F2D0108913C96B6C44712529E0E72D9AD66E64E9F2159C7BD9A55C7AED157CF3EB8F74A84F968C372DE6135324967F83D2A159BFFD4CC2B7F0CB3C1272F281896A7A0431664FFF4B861B2190217EF2F96764548FF5A3113531A6F25D162F12C19281A6C4541E7CF07E3619B309CD1D6DA4052A03870CE55F179C4743CF1E74A5BAA9A8AE60D1A2056432297E5534DE7BCAEE542BAA87853C86371605AC659A135B2C299948B06EDD3A7E15F349A5B4BFDE4DCA63EEEEAAA8A828DDADB7DF7EFB3077EE6C0591E55C7CF1858AC88F966EA19D3EFD371CC7C3FC288289E8D75C730D4F3DF58414F04DD86E9B6DB171E4A051AAAACA69D37886125FFD88AD612892EA0858BDB2A5640BA1ECD4F2DA5562DB995CBE9B9AEA5E586105F94C8C30744AFD367DB7157C5C39A72FA7A6D04E2EB548FBCEA7AE61B1C0601E9ED58DA77D2CD9926D67B0AD34C691B102905B86FA3FE658BDDB726482B8DAD041B700259F6D67ECD821D4D4C758B37A23EB1BDBD24E2EB758BBFEB7FEECFFD65EDAC98E05BFA839ABCDDD2FF24E7AF6AAC117FD4A2952FDFEDB2C72198F40B9AC65592087D5217214174B8E2B0FD760A4E5F86D787623AEB356EF2B70EDC5549735E2848BD8B8E10B1D3707C75E83EB34912FAED3FEED44E3014198C6F5C0762D45CD6E42A9DC63C7CB01361DA2FD2190314FFF73215B6EB71B6E4D395F4EFF8EFE9B0E658B5DB6A1A65F2F9C6894CE74372919FF238F3DCBF8CD77E0F5F7BFE3C7DFE789796A785D07C7F7686F6FC7B71DFE9C3E83E38E3C8E3F7E9B491F895BBD7AF621DBDD85A08A1E65097A55945116B589CA21A64CD9113762D37FC470464EDC9C9113B664D4E84D71029B6542D57B1E79880E81D6BCA50BE931A02FD1866AFAAAD4B27CED7A32CADB7BD4F764D820F565D468A6883D0CED3B882F3FFC84D75F7C951DB7DF89430E3C18147131D13808C9290D7042AD127A777574B066F172E6FD3187EA1EF53417D2FCBA7221FFBAFD5A6E7AFA01FE5AB59848D2A7A7E8EDC0867A24FFD3ABAE9ADEF5D5D497C5C42042D62F5945AAAD9B39F317528C44D86EE7DDF8EABB1F75499FBC687846F56043434D8E5814C8459251A50515DC7CDBADAA206C21800C582051EEE65B6FA5496CE4A8638F62BBEDB69171B673FAA9A772C841070A30A298281C8809C4158D85CA181A9B1758FCF9E79F7CF0C107A2D259CC4D47E79F7F3EE62EB04422A136B812B1B6C63CFC60FE2D2A13A90D7D36143FAA3935CBD34F3F2DA61165CA94299873193662D4EB1E0D7D3464B2586CDAC488926551A2319B9C584BA8F18B463CA5629FE30B500A4181DA86042346F7C1F303329A6B9B189600CE21221BB3B5A4B5B4E2B91BF19DD5102C11A3FB8B5E0D2D5A3692CB4EC7F51613DA4B705CD9B0DF826577527A191F301F2CB547D1194B0D30DF25982D5EB806429F44C2E6D8E30F4138A19462316DEDE9CF16343DFD7F4E6076FEE7C5FEE7CDFFEFAD4B963CBA511EB678A56874770732D6FE72B0AC56F9AA5D762897E902CBC73C2861D9456CD36845E6B01021E20AD94489F3F9254462F389447F03F75B21CF9B5424D65399DC4055E57CBCC8CF72DE3F855D33952FAC509F966BE05B34803606CC1D3B2A4088C9A15DB2AC659FFD36C30EE460AEC7CAF5DD7CF1CB5F6C7072CCED5EC39DAF3CCA5AAB134F869BF75D8A6A4F737B1B37DF793F6327EDC4D2469D41A8DC9DB3B1950E44F1E8293A9DDAD0C29B4F3D4FA51B25ADBCCB712C56AD5F454E916DF98A85AC5EB64074778672DEA56CA11A68B12BC5A03EFDA8146D2CEFD39B2E815B3EE163AE9550DE3968AB89D40F1BC26A29FECD2B3792ACAA61C1DAB58C9C38114113EB672D6544BC07FDFD2AECD63443A588FFF9CBF4D28D1A45CF211DB1C9389095E3E6657C79C7216B5974178BC4A4B6F7AEAC6750EFFE14D4C7B0A182706803C1F0065EFFEB7BCEBFF31ADA3B5AD87AF4688656D7417B27AD1BD63356EDE9EDFA6C98334FF317A1D7F091EC7FC2891AAB3A6275B5AC6B6C26D39921A9F136B7911632790A0241ED4C87F2112BEED1D0A707B7DF7E2BE3371D5772C2197FFCC1FDF7DC2BE3CE71D6196770C179E7138F463020606EBC3176E1A93F994C9A8200A15391FBFE071ED07C5A2C902A6FA2AFB925B3478F1E8A82E1FF739C655998FBAEEFB9E71E45E2C7313F44609CBC5028B0A9D29CBBEFBE93A54B17739FB66F21D1D0737CF98983EF2508030D9C22AAE7790A32190A8514B69CC852DE9096B97EF1D954F241914069DB763B6D4359852FDB52D0F00BB2E340FB7AB8CA79B312FC2CBB590164A91C79AEB6FD2C7B9D47457209517BBD9675F8D13FC0F95273F2BBF69B8EE52EA4186E201433F7DD2A814A1E13ED5DDF5190CAE0451DD23AEF179F7F8F6D7B8AEA71266DD94BED84679F7D9BD0897CC7FFE065FF0FF655F42A7CB2765D27F3E63423D6C3FE07EEA546DBB4B6A558B47039C58285ABE81168708A128E2C2BD4779F4E21E2EA352BA5CC6D90C3CF54BEFA07C9E45C89151D8ACC1B34F0EB1834583987F507B6371FAC55DA6F251B5437D569342136163E08B90281433EC81093AA3878581D83FAD5E009628B699BF51BBAF194EF357676B0A1A395773FFB903113379AD7A42B000010004944415465DF030F60D6DC59740A81CA2BEB78E2A95768515E3DE3AFA572C8261108879C8C3597CDB26EED6A0D709706B686F2FA32FE983F938C9BA5AAA18C91230670DA71C770C291876BFFACA8638635AB56AB36BC09CBE62EA251258484ED4B502A525F5FCFDAC60D34A88492ECD59BF2DA1EAC5FDD885770150DAB685BD7C4C17BEC8BA75AFCCA590BE919AB21ECC8F1D60BAF1175228C1B3D5EE5B4F798BF62B9AE0F813100D7A2E040E8DAB8F1284B44A7972E5F4D477B8A4200CB57ADC4F15C2AEA2B88D797D392EFE4AC4BFE250ADC4C5E96DBB47A253BEFB00D513954A1AB9B81BDFB52F43CFE5CB4845F67CDA5B93B4DAD40A9B6572F01A4AB885C2839E97AA9DC0F3DFE28FFBAFC621E7CF1491E78E12996AF5E8E51996F565EBFF5D65B4941EEE49D77DEE20E39B71993BE7D7B63C42CA3C4DAB68DA60DE3C08520E0CB6FBFE1DF4F3CAEC85EC5F3CF3FCF69A79DC61E7BEC416565A59C440EA4FD4DF48DC56272BE022647EEDDBB7749DD36A0D0D5D5C54AD5898D339BE8FBFC0BCFF2C8BF1F62E0C0FEA5E35104ECEACAE0D891D21CD90EB802426393BA3C1A3D9E7EF2639A3676626E536DE855C57E07EE8EE5E9DADAD744ED20CCE2C9E48A414EFB07AC5EB98A6CBA85AC61BBD63C72B96972E6B544FC2ED96F23BDFB74C939E7D09DFD453EB154958165AC968099978690562A914894138D24D51E0185E6AF5B63BD6AD51AB18DD692930F1DDE0B47AC73D18234AB5775E49D68EC6BFE072FFB7FB02F96E3BEDBDE9E5BFDC5173F118DC371C71F8D6559A288597E9730E3C888535285239E47221921956E2320AB9CA98AFEBD875055564B2827F4FD361265CB4996AD025AF0CA659CF61ABCC84AA289B514831639718E81BDB6569CAC50A613C342170C23A0EB192A6469C07B486DDD6DC72D70D29D78198BF6E5EDECB3DD5E0CAE1F40A6B593DFBE9FC66FD3A672E5E597AAE4F104179C7F0E6B35211D8D9D0C567B322D59FE7DCF137CF4FE17620909D2A2C0D5FDEB39F0A48399B6783A6B721BD8F7A403D9E9C09DC9D85D983BAEA67DF335D5B1247595B57CFBCD8F34B6B5304C3922AD594ED8F940F2B3D7B2DBF0CD14DD6B6897B3CC5FBA845034B17AD02062E5D56C3E6013C695F783D56DBCF1EFE759317F19EFBDF101975E70391BD734F2DC532F10E602228E475151F7B1A79E147E3974A553329A087945224BA94046DB82884FB2A181418AB8CB172CC1EBC8B0EC9B9FE998BB145F11AFB236C9CA5413DFCCFD5D80B0843EFDFB50278059B8781176C4C349C6D4B618C9FA3A52529F03F1E7619B8CA2AAAE9E4E51F8C0B2592B41EBC473CEE2DBE93F337AFBADF8F4AF5FB8F9F10739F0A84339EEC4E368E859CF95D75CC98001FD0894839A7AB0F939204BCE646BE65C4548CC6469516182BB14856FBFFF3EBE9EFA03A64270DBEDB7B3C9C8918A4445D946405E74DB751CF5D527AD9CD97C0E83802FBFF88C3651F7C30E3D98575E7E910F3F788F58D4D7FE19950DA3C46291D27885A185EB46F1CC223B2C973E10160B7477779310C8134458BC70236FBEF1118E1B215EE6B3E73E3B525E05F94297C0CBC6B1E38AB045BA33EB08E8241289D0BFE718B25D8E98492B65654DF891659457B6483F69C5524E1C4DB4E144D62AC034EB7B17E42BE8D7631CBEEBA96F6908A204850896C6D4711C5DCB92B2FF3BFF69AF8D09122656FDFACB2CD269FBD358AC693EFF8397FD3FD897952B9F5EE6BB89393F7CFF33D22714451D060C1EA081F399F6D30C3A64CCBE0CD0A0664ACE158DFB8422C89DA29F58095DAA9AA8DB9FEE0E8FE6E6263C3F28CD71BE332DEA9BC28BBA2C5DDCA46850A77AE7B61473094D481CDB50F622146509AE26C8B13581794DBC5560CFFD7766934D07E369D27252B03F78ED53FAD70EA247556F0C322F5CB684DB1EB89DEBEEBC9117DF7D95319B8FE7BA9BAEA7410EB07163134D6DED52A797B2B1AB85E5CD6B79FFFB4FB8F6DE9BD87ACA64F6397C5F966F58CAEA75CBB14529C70F1D4C9D1321BFBE951D274E66E9FCC5A4547A09A5043B9980699F7DC3B0BE0398377B0EB366FFA549CF5350C42DF792D45535D0AFA11F1F3CF33ACFDDF110F13C6C357602BB6F3F85D34E3C8377DF7897F3FF75217DFAF4E5ACB3CF1130FE4EEFBE7DF84435D1AF7EFC1E2FE26AF2F332324D59319001E53051DFD0EB1552CD078EDD04AF42D7E95943DB867534AD5C4DA6A585BEFDFB3064F810B6983091DD26EFC88AB98B2155A43251412252567AFC6FF58A952C15A3983B63365F7CF1158B162F6583CA5E73972C61CAC1FBD37BF860726203CB1AD711E955CFDEC71CC696DB6FCF9C05F3D8EBE0FDF87DCE74CEBFF242EAFBF6A4B1BD955F7EFBB5F4CFCB18E1CB8091B107DB75B05D97FD0ED81F3F1E63D73DA670F0E187C9765C197388EFFB9897711A93031B63B76DBB34AF96659110187EFBEDB72A2DDDC560D597CF107D47AF64324E2047D7AEA57D73B902160E91882796D05552C563F108113F2EA7B721F0F85281A8A32D5B621B2129266F379654A69978C2557B7C081D2CCB299DCF8B3812FE0AB2E3327A37C831EDDE2ADFA5145D431DDF88539E40B341A1D8812521ABBD55AEDF91D07C8F961DD7EA1C31229108A64F263ABBCE7FDA5114B5FAF9E75F28147244630E3BECB82DB92EF8F6EB69385EE2EDB973DFC8F13F78A967FF83BD517F2CEFED55ABD6F1C78C3948E762D21613D4588FF6D6229F7FF2339E1BC372D5C97C0ADB0BB12316B6EB510CE3D80CA02AB60B95D15D856EBD35B095A25B3E5E590C5BC6BE61834B6DD90144C39D28662B08E4A8860E85423CB318A370C2049E5541A809C96A3D5521E3771E8F15B7288ABF2D9EB356E28DABE8DF135C9F351D1B98BD71095FCDFD990FA67FCBF7F3A773C9ED57317EABB15C77C7B59C75E5F97CF2F3379C71C5F9FCB264266F7FFB2183270CA74991AC23D32626D183AF3EFC808A62407536645C4D2F2AA4325E79EAB972E6ADF9F3D73FA8149C0F1B3884F94B16B122DD4C672CA4BA6F0323860FA545B97165CA6158655FF6DE6A57DA16AE66DFED77E1BEBBEFE1D24B2FE5D28BAFE084A34FA4A1BA07F1489288A8CE94BDF7A1EFC0013475B653D5BB07773FFA40292D28E6B2C484E64EA14099E312532A835282D6B63672A2FEDED87E74F54A921CDA93B41CAA73E92AA67EF829AB66CC25990E79F5C1A759327516D10E18DF6F34A3C44ABE7DEB03C6F4EC4B8DE3B352F4FAE377DE61E5AAE5041479F18D97690E32342AB7AC50DD7A63671B1B531D3467D36CB5CB4E5C79DB4D340CE9CB9577DCC0B9D75CCA98AD27E295C758A8E39F79E1795E5659A843ACC43CBB3C67F63C6EBDF5769E7CF249B6DD765BD6AE5BCDC6C6F5B4B62AA2C9514DC474D4B7300C31B4F9A0830E2A3D62687EB8E2975FA6C9E00BD4D6D68A3E0F64BBEDB693D358D8B65D8AB4AE00C27C2E28BFB0E4C445CD552E97976346F1236080242BC656CCFBAA56A479E5C50FC864B2628411A6ECB535753D229497274AD7C02A625EB9B48FEBD4A0D3684E12E4B2BECA553524EC9DA98AEECE82796D02D72459457A379E24950D94DA85625313A84D4E11A31A826B5753C8454AE06039595CF94321E7618795AC5ED98829AD15493362E440D94A5F6C0B66CC9C9B7102EB03D386FFC962FF4F7636FB160A99B7F3C560F98C3FFF4241906DB69B4047C74612D172D1D8BFD4E1500D8A904C54D2ADDC20A50173A351B0A3328D98728C244158A389A8168548502C0E64E3FA24A15D2BD4ED4B77671941B19ABC8C346A8E3317157E386E00568E423187996C7DC1726DF24E8A1D769B8499B0A254D672A79AC6251DD0ED515B56AF89EE523BDA885444A968A8225193A0ADAB91DBEEB989B32F389DF73F7B87519B8EA467DF3A76DC6E12659E4512D8A4475F769BB015A9B58D149B74BEE62EAA70095B3BE8912CA7B3B995E38F3E86352B57307EF4284E3FF1649C3C7434B691133DEC4AA7B02C0BA4087BAD592A029F1F3EF9821E95359C75E699AC58BF965FE7CDA160DB1248CA50E20B02A2542A531274B69CB8195D6D6DD4D4D7B24800F1D28B2F10F73D723A6FC4F3711C8788E7B18900A4BEBA46E3679177C1298F1211308E1B330AA3868F146D1D36740453BFFB89E30E399AB1FD4751EBD730F5F3A9FCFAD5CF8CECD18FE6C5CBD966CC588E39E8400E3BE000F6DE730FCCCD1E4B962EA55BE5A56E51E61E12A14A513C91C057447513313EFDF15B36DB753B4EB8F86C36DF751B7E9933838DE93602DF252DEA7FEF03F7B3EB6E53D879A75DA5609F41221265979D76E6F0830FE1588DDD538F3E5E8A9A0501537979B96CA1581ABBA79E7A0A738FB551A14D3DD98CA7F9D182EBAEBB8E783C5EEABB2BE7CDAB6DD1988F7999486C9BB18C45CD57D94F16CBCE6B094A0E1FF1E2E4D2F0F8A3AFD0DA92C1F7A325473EF6F88388273476625C265064B3DD1A440BC78D924AE70934E781ED103A2E5E2C21FB4ED0DEE63274C866A4BA62D80CA4B3A39A44F940AAEB860820E2846105B9BC27BBD3F16148AEA49407789AAF2008F1BD243F4F9D49216F138BBB1C70F03EE8447CF6E96FCAC38B2FCE5FF37033FFC3D7FFD89117AE7DBCC9B698FBD75FB33068B5C596BD1930B0826221459B68EA9A552DEAA0256735C696C0F5CA300FBDA7F2DD046E86A2D7C6C215BF13AD743530BD68D9388CAED6F17476364841F458B5711679773D91982BA70FB05C4F0313E23AA126304F687569703BB5AE20EC0DF1C8515BEE73D629C7529748622B8F59F2FB72395F40B9CA07A3FAF5A3D273E85F57C70E5B6E2E612CC784F123193CA08ECD260E1798349388865439D0214A995FB892C4AA56BC451B99F9F2A734081062AD791AFC72AAA309FAF6E845A816387187BE43FB95EAE9514DF42E5B6DCB3E5BEDC488444FA2DABFB2B21ACFF7A9175A8FEAD98B171F7D8C746B0B7BECB93B07AB44B3CBD18772F445E772F69597B241E3E6447C1C196765790576B1C0B1071D4AB1A38BAEA626FA2A0D78E3A59758327F3E05197D20253D254AE6CBA13A5A5A49AF6FC6DED04AB4A99B68264FC4B2346E1691DA320A5549EA36194A759FBEBCF9F6FB34D4F566ECF071AC5DBE915D44B5779A388986581C2B9BA59049E3DB3A56D7FFF0ADB74ADF515F2DCBA269F53A8A6D5D02399F960DCD4C9F358B42CCC39750D4EE66E9316A1023B799C801C71EC9B6537601DFC5F6236A6F51C05CE48A4B2EE55F679CC3CE5B6FCBE0DEFD18396030A79D70126FBCFE3A6BD6ACC144E64014D92C7B48F87AF7DD77D97CF3CD25A0BDC38001034A9F2DCBD2F90AB81AA78C6AD4C6318C931B07F4E598A180B04B22976559C4D5B65CD6806951B6D529FB8479731AF9F1FB19C4229598EB6CB7FD246271D997428C71B66432A13993D392C589E4C1CDE328DD6B93706AC77264C226DCB236DA32ABC8AAE449D89FF5AB07D3D6328AF5EBA3142D0F27912267AD215B6CA2A23A82E3E530C25920B610283574EC22EBD7AD62DA8F33080A517AF4AC659B6D472139805B6FBE87C073DFF91FFA706977BBF4FFFFE1FF8AF0CEFCB92B58B9B49B78024E3CF9701CB7C81A4DF61F7F2E20EA5711167D2D36415E031F8642BF18D942A72638C78A758D148201FC365D68E96C4D24BE0B1BD6F7A7B5A38181C3C7D09DED105549634B81B52DB7448D0A325C5BCE6CDB219616D364DBB27065D4846976DC7E5346CB988A126D624E19B37F5DC0969B6CA348B30D671F7D1AE71F6B74DC83000010004944415477BA3E4F60FF5D7663FFDD76631B19C92029A1BD7BD4B171F56AA67EFB23337FF895AE65EB492F5DA7652D1BE72CE2B3D7DF211E7AB8A183EFF8A257EDA246015565E58A98AD5AE75210E2BAC0318A341B162E23B5AE85FAEA0616CF5B4CAEB59B868A6A9E7DEE69C288C7BD4F3D8A2507EBB3E9287A8D1EC6CAF626662F5B442A9FC344957477370919A5F94DB04D460C232FB5D977028CE2FEFEC71F114B54485C2C68FCF2A4B35D1AB3267AD455D1B67C39313962446263D099C58D2559D3DE418DF2EC8DA2E89622D5C01123F979C65F2C5CB69242B640AA23C5076FBFC1E239724AD54E3B5A9A68ED6C61EF03F661DBDD7664D1F2A5589683A7092F13E5CF7474E0653238BA4E7BEB06FAF4EFC146BD9B874FB2619E9A9E0DD4F66E50F40AC5246A64EC19DA74ED44B24C35E61672C502BEDA11A86EEB62317CE830F6D96B6F9E79E61956AE585D72D268248EF9AD2D73EF7545450577DC71871CB99F9855A7189B22A02C369B4D6322B37162DF8B63A98D06E06CDB26168B20B328D98CEBBA027C4B4E5D29A781BBEF7C446A729BD6855408B90F387857D94F50DADFF75DDADADA70954B0B2B4BD7F33C47E394A3A6A686AC80CEA47959A9D991442D0586B0666D1FFCC80E78DE8E6CDC38884CB63FA99C4DDECA93A888D1DED12C27CE9580C7F322EA5F506207B3FE9A272D681DB61565ECB8E1C4CB60C99276099AACEF6EEB9CC6FFE2A561F99F1F95B2A2EF924BAEBCF18ABB1160B3D5E4494412314DA08BB91B2A9D76245439446C9F980DB6A2B5954B11711D36AA46D97FD0641A9BB79010732145771281339164F2600AF9ED44D36B65B4964E1B8255D0203BD88EAF9358E4040A6120A4D70008BC311317146D8ADA3B5291638F0326E12542722A3A777558B46F801D379DC2D6C3B667D2E0ADD866C496EC377927F698B42DA71E7E0247EF7F24179C7A1ED75F7113471C7CA226CD53D4CCB17ED92A3CBB801709C8887265C3224E2426C660A99F71D11F19B3CA07B66AAD337F9D41795915513188DA1E7AF76D2A12657CF2EA474CD97A0F3E7FFF73D1CB3D79E3A30FF9E2CF9F19BDC74E14EA2B497B508C3AE46316B73D720FBE0C302BA5382E8741AFE973FEA2CFD04142EF95F85E48CF21BD79FEEDD7F97DFA6C5C626223169DE9363AAD0EFA8DEA41986F63C5AC1964D6345213AF6463471AB7A2062C97E6E6661295E594F76E28DD49B6D53E02B29DB79731CD67F0E0019C72D2F1ECBCED56ECB8DD64FA0CE9CB7752A667AE5D42ACB65C0C274BBEB18DB8A255FF21033037C30CADA9A0C2CD31B84F2D42135DAF8CFE0DBD88DA361901C2E8512344611FE2A61BAFC7D278AC6F6FE69E871FE24329CFE9B000AEADC3B244A351860D1BC194DDF7E495575E65C5F255AC5EBD060B87CD36DB8CD34F3F159D52CEA0B9F01D4C5A6569AE3D39685EE98BE7694E7221B613C1186236D78D6D5B18A7B66C9F40E98C4D199994CDA71FCF64FEBC25A5FDFC689EC38EDA49E9948BEDE6E5F45905224BF31D2193B1F1DC2A7C2781A5081F77A264058C5E9820E2D5D1DCE2B2A1B99625CB8650567514D9701296BB0D3DEA4F61D9A2617477F6A1A519393E3AA769838B657BA2FA057D77C966E0E7697F12060E9EE7B1B35212651C7C2191AB10269F58D9FE722BFF8B97FDBF3886B5A2D7DDA9E0A7D52B36B2785187EA894976DB7D07022151737337DF7EFD2B9E06A02868732C70C2000A45D09F2741A7BC7220B1E8A6848C24173668B5503C1C4EC41D433C3E8878A21E138D434D7A9B688DAB89F3BDB8104C0E2D3356995AC79A094863BB16651549D28536266E39823DF6DF01F3D44A507478FCC11755825A48021FBF10A1DC891108599D6248215324E1EB9CFA5C5F55C3807E6A931327568058B688DF996288286D5145FB58224EDE81651BD7D3D8D9415E78DC26C57BE3F2B5427A8B5EBDFA28FAE4294FC6A955BEDAB46603179F7901F7DC782715D1324C5DF5A9E79F66F8B811D40FE821C02BB270EA0F34C8B96AEA6B98B76401D3A6FF46597505EB1A37B0C7C1FBF3F45BAF3171A76DB9E8EA2BD86AFB6D58B67A39058DC703F73F24030DF0A2119ABA5BE874B2740769CA4463D7894164D7B791C87B0CEA3548635CCEBAF51BF1449B2A5476DAD8DDC927D37E60CE8AA52C5FBD92FDF6DB8F4824CE3B6FBF4B5D552DB148845A95F472619E5E43FAD377707F01B1CDC299B3F9FDF75FC98ACEEEB2E5368CEA3B50F4B80FA9A6667A242B496A4E1A57ACA665CD5AE24A11028D50B3E66DE586950C1E350C2BE2B1564AFA830F3EC81B6FBC410024CB1398081888AD6DBEF9161C72C821AA29BF505A9715ABAA50CE1C6847E39466FE3DCFC350E88C043F2C4BB6E062B6C56251D1D214BED218B39F71663FE29249E7B44F8C5CC6A5B30D1E7EE849B2D93C55D549060EA963EFFDB6270CBBC9E5BB8908508B45ED6F5B786E04A32E5B964518E4749E4EA2BE87EF7AFA9CC776CAE8D37702F5F5DB93C90EC5F307D391AAD2E701D4D76EA5F563810469A53806A86CDB55BBC3D29CD9B6C7C675DDFCF4C31FC41351860DEDCF3693476B3B7CF7DD2F85543EFC5007FFAFFEFE578E6CAE94B3ECFB5B3A3ABBDF7EF3232CADD87D8F6D719C8CC036CAE79FFE40B1606BBDADC1004B9DB16C5FDF7D225E2589582DBED034D42486619130B4B42D8AEF5611F51BB4D460DB36C5204B754D999CB648477B9AA018C173A39897EB1444838A1454FB6D6F6FC5755D12498FA38FDB97D1E3FAE15A90EA2CF0CC936FA92C0691884346889D284F5210741475D68265A2BECE914FF1C843F7505F916054CFDE6C52D5C0E8CA06B6EC3D888B4F3B43B5C50C2DD96EBA4471D775B5912A14302AEC271F7D5A8AB6C9F25AB5CDC1F712DC79CBDDFCEB947338F6D0A3F0055CB672A3A71F7F8C5CAA9DF1A386536E074CE8D79721B5F5E465FC5EB148269391916559B9762D373C7837079E7622E376D996356A6F8B03F58306627E27BA674D1DF3E7CF60DAEF3F915394DE98E9A69894B1DA1EC3A4405F7DE66584CD79CAF3115C093AAB662F222771A5B67F5FBAD58EF2BA06BA5D87D5AD8AE42A9B15B232B082C7F061E3B9E7EE87F9ED271998E5535356C172D59A0B6236C79D780C3D7AD42ADA2CE4DB8FBFE485879FE26709657FFEF417737E9FC7BCA97FB271EE328629F7EE5B534F42F360C6F6D50FDE625DAA8DB32E398F9DA7EC8493CFB361E9329E7CE8DF3CF3C493A4159A2A6AAA4896C5B02C183A7428071E78204F3FF31C6BD7AF63DD8626F26AB32D07C27248A5B3A5EF49B5CD72DCD2F19EE790C97652AE73981B2C3C2F825997CBA52817B8E773215DED70DBCD8F9454620421C5B09D7F9D771249816E5E254CC7910D8439D9519A74A65DEF292CB1B120CC603B456C374B31ECA210B4EB7B9E582C42225E81EF5662CB61F30A18B6E596AE1B4B2449C6EB4AF6EDBA3EC5621E63C7C6CE0DD064D2455E7FE5730C4388FA21471EB92F15E5F0C5A733993D7BFE97CB563FF52BFFCB97FDBF3C8E3CE5B303C75BF4C71FF3D521D8669B3E6C327A20B96C81A68DDDAC5AB99E885F46AE1810DA0EB6E56980E2EA58925094A758D4EC0596E88B0FA1274730EF11E5D511ED1BD33A59B01A67448DFF206F82A8A2475A136ABE9B81C92A57F27DB734883A80A24A25113FA348B3B31CA3134706307FD6721E7FF47D95C70AF8D1248DAA8F16C510E21AF49C8C2B26CAEC390E2627DDD0D84867578A423EA0A3B993D52BD6951CB677FF41B4168BACCB67E956744E6B4934D4B37CED3A0E5024E9EA4EA90D1EF95C913E12724E3AF914D45975CB23ADC9FCE0938FA9D3FE613E47EF9A5A26C8687312B1260C1B46BEB30B0BE84A7572E135973172D2E6A4453D57AF5D4FCC8FA92C314A631A9291826AF619BBE568BE9EFA395DE96ED64A93B03C5FC69C27546E76D649E78822EFCA6F3FFECE5F3F4C2768ED62F4D0E124D5C7D6A61696AF5C438DC4BA4C183278F808962E5D4E464CE9BB69BFE2C6927CF7D34F3CFCE0A3D82AA5B4AE58CBA6834770DE49A771FB8D37B3D3F63BD021616DF1DC85AC58B084752A6DFDF2CD3406D6F7A1321A272927EA2F10DC74D4185AD6AFA7BAAA825E7D7A9229664AEF151565E4357E4D2D8DBCF6D69BAA577F415B5B1BEDCAE38DA1C71459C78D1BC711471C2186F01EED6D9DE4A4A61A7B0A434B0E942881754AAA7EA0501DD1356528C88034EF59226213E6FC79A542C5204F3E1710A8F2F1F927BFF1E3F77F60CE912CF738F78213E9D3AF5A39701765C9F2D2390B858044A29C889F28ED67A27F20F61304050C3014835CC929FD52D4D7786B2E32E9826CD9C794B65CD7C5726CCCFCE7B32E51BF4AC745D4FE1C083C4C7B2D22AC5CDEA8203795CA8A9E545445D971A7D1AA7EA060F312961B795D3BFFAFFFECFFED911B36DCD59DC5FA60C18255BCF0CCF728C029A73996A80674C3BA66EEBFEF29299119ADB60934118540EF4144631F03BD5B5AE73A1119B19C9B04B27A6DF3D01CE9B3ADE334387684408867E168808B42E434AE42AD19E830B4719DA81C36AB7D8B987CDA5594B29C2CBBEF3E99A38E3E50139CD36006BCFEEA07FCF2EB5C9DC32759568D2B2368E9EA24124950104ABA618473CEBF88889C6CB1C499D5E2EE4B2523364BE05AACBE1C75EA998CDE6E2716896EB75755B3D68FF2DBEAB56444593FFEF2737E9FF11B2F4955FEECB3CF98356FBEF2E18FB9FDB14779E89517F965C13CBAAD90F6EE0CCB2432153301F26DC64FD882EF7FFC8986CA5A5C8D459A3CEBBA9A255035D3AEB68DEE3D80EAAC83DB5AA0D815505153835D11A5FFF8417CF5F31734AE58C9AAD90B2877221433054525D3AF2437DC7E37471C7B82CA60CDD47871EAC560AAED085D52B573CA9BC78C9BC8C2E52B183A7C384B562E252B46D396E924E505D40EEA4B6FA9DB5FBCF309F9956D1C39792F86540E201030E73B339C72CA299C71C669DC75C7ADECBEFD760CEED38B21FD07525FDB80011E13551BAAABE927B63148E5AAB86666F5D2C58C1DB309B7DF731B479D742CDD769EF92B1661EEFEFAE2D34FF07D9768CCA7B3D3CC4704E3CC13264CE0D9679F95B37553A9F4A3BB2B2D3695C3D7BC15C310B338BE87613296856C2003E2597EC42ED947341227E2D92C5FDAC1BF1F7959DB1D14C41938B881099B0FC18B64D4B2222628140B8E1CD0A690F3647F0944144AC01917B0590A04F96280EDF8B2B5B86CD1D5E2E81A513CDF0139A9A3EBE425E21931CCB25C2CFCD23E45B10157012214A8D85A5BC8DA4CFB61168E5529904AB3F5E4899497C3D2852D2C98BD7C75C28ABFAB13FEAFFFECFFF5913A3067874F6572D6BA8F3EFC520E0323870FA6A2521D96372E5EB09AD52B5BF1DC388E46B128472E6A502C75D4B67D4245639D428E1BE8CD0639A66DBB849A28ADD0FAB0F4D920AD6539F8721EC78E502CB85A3CD2DDB6DE7D1CC7C75040DFB7154D5B89461C1D9B62F729931934B04EED4A69C20B3CF9F8AB6A4FB7E8938BEBC4650CAEE892851378C49C3206F51FC621871F8DA7C8B92C9BA2251AA1DF6613A85404BBF7C187F9FE975F690D0BBC39ED7B6E7FF929EE79F9597E5F34973BEEBA93138F3D89C71E7B825BE544FFBAE0126EBAE36EDEFDF40B1E79FA392EBAE67AAC44195BECB0A304A82E7EFEE34FDA14F5C78DDB144FC25DCC72193B647889BA4E9CB8A9DA15D0A81A7546395E7D434FFEF873162951C065CA75D302AA15ADAB086201DF4DFD96B9F3369D28800000100049444154E7D1D5D5C5FF8BBDFF80B3A2CEDA7DF16FA59DF7EEDC0DDDE49C44CC1173CE39078C204604014124A880822292941C145044510145450151822241726C72E8A6E3CEBBC27F55CFDCFB3FF79C733FE79EF7CCCC3BF38E65973B55FDEA17D6B3D6B39E557BA3A92A59125D9C8C22B42E4CAFE75F62D6F499D44AD49F316E02DF7CF239657B0F737CF7616A0E9DA424BB90AAF24ADC944431C4980EEEA1A8517DAA24FF2F94F116E6D7E7F476A75152509F0FC68D67FE575F70CF230FB171E736162F5DC2ABAF0DE068F971AEBFF906368BA3D2FD018C70803FE4F9C8616F7281085525F58AD8BD6BA7E4DED9341491AD41F3C6DCDDE57EAEBCF17AA2A27A1F3870806993A7F0BD08602EB3CACA0ED7ADA32A63692F51BD53A74E92372EA7ACAC0AD70654B10F17B801A923BB8E3C2E8E163956D70DDC4899319358758032058C2A3BB64519FCEADB545725C506D262973E7AF77D9A60582163D5100AF9D0755D9A50F189E82664094D917168212CB1314D0D48852285AA78C5360D1C59ABBF04159FCCB70F4551B085922B8A23CF1DF95C91F7BDF2DC90363D802ACF155C7B766DB7B6DAC2D58E74CD4B6E6E3677DE75139A0F167CB6488EF7BFF9C781099572D27FF84FFD0F9F29271EDD3765BFC7082DDDB9EB20AB7ED9425161902E0FDF29DECF245A63B1E4EB5F48C46DF17E3261326912787069863B3819218E501787947C9EC6764C6951E6CCFDBFEAE0C86B5BBC595240A5EB1EA2B51992A23E9AA91053277EC66B83C6A0AB1154C5F7D7854811F07B91866461750A0B7C3CD5FD1E22590E9AE6F0C786FD0C19F8BEE4BB1E0E1F4B909462FCF113551C927AEAF2EF7FE6A7252B456DACC5C82BA036E4677355399F2C5BCAA6ED5BA9ADAE16671023A9A62957A3941B09124153F2E66A34714C8E289D7B771F65BF887F2E435109A25A7E2ACA131C3C524655CAE4B8D0CAE28E1D70C2612A24B2EBC2342E3EF37CD6AF5CCBC5679ECD9A6F97629EACA1539BF6B8E2D9B1749423568213AACDEF074BF97DFB66C245B91CAB3A447E933C3EFCFA7356EFDA82BF20444DB492FCBC3CB48C8311B3489457734ABBF65C72D1C5346FD898B4D0543D66E28F39FCFEC50FFC38F34BE64DFF48CA63BB4447A8A179B3C6129112326F063B77EEA469EB9664372EE6FE179E2696ED25FB94E63CFBFA2BEC3C7988BC66253439B52DE75E7F192DCF3995E302FE16A7B44713A16ECFD143346BD942686A105B225549D386029810C7CA4E88BA6B519EA8E5A1271EE58A6BAEC6FDADEA3D7BF63062C408BE1247E13AA4050B16F0E8238FF0ED92AFB9FCB2CB707F0CF1AB2FBEAC7356C1A05FFA9816071E4311672F18C605B425F4395A9B2010F488CD58187A10431CFEFC8F7F60CB1F07C539085B9131DCF3C00D14958424925A28AA8D2B72B97B325D25E765F01801DCEFAA1F3D5255971ABAE9617656915CCB2F0CCAC0B2BC624761DCB5CDA41589E2D28E80D8A5DDAAB0444DF789E96958522B761D84A61912995501B3268EC566D90FEBEAA8755A748D9B6FBA820EA714B07BFB49167DF57D4DDA973593FFC34DFD3F3C9FAAA43954D74395F33FFB0645D8C6CDB774A6B87E96E4342156AF5C4FD9F138E9A482A6A9322864D26CD9DD4950EA5E6BBA8DAA6504CC71D993B89B2693A0AA3A9A3CFA7D6192427F55C2ACFB753B4306BDC9DC395FB065D37EBEF8EC072905499B7F8DF6AABBBAD2403A9340D3139C7666736EBCE5522140F25AF5F1EBEA1D0C1D3A9D8F677F2DD4FB492EBEEC6AAEBCF9161E79EA297AF5E9CDFCCF1708ED3BC40131FCC3C9344BD6FC46AD44B984D02F35904DC2F153AB8705C4799C90F79D402E692584A36613881493D1B308D76F8EE5CFA3CAD6F0E515D1EE8C7341C6E20F8650558DB6EDDB71B2B29C55AB57B36DDB36724321F6EDD845A3468DB8E8D24B58BDE6574E56571193FC7DF7DE525A356D81FBA5FFA2E2128E9F388AA33B54276B48FB550E971F46F51924A4C6BE79FB0E5E1B3A8CC7250D98316316CB84B6FFB66913A6A8F2679C7E16DF7EF783087A1FD0B35B2FEEBFED7EDAB73E4DDAAB94355AC38635EB58B36235B628F959A12C3EFD6C3E874E9EE0222953FDB27B139F2C5F4251BB16041A16618503E4B5684195AE5126396C8D5CFB8428D419A9F95BE248AB133176B93FEB13F1CB1CC5385E7992BC827CF68A4AEEFE6C51329EE07611B59AB56845229DE2801C3B7DFA7466CD9A51F7BBD41DC5D9DD77DF3DB851D2FD19A043070FB0F4FBEF457339404E760EBACCA14B633DBA2E00CBA06088B3881013FAAD6B7ED2090FDF7EFD0733A7CF47264B6C2A4DF396455C7DDD0558765CD640110B0145B5D0642EDD089F4A3A1C3F56C5D8F7A6F0F8A34FD3EDC91E3CFF5C5F162F5C2EB627C78AB3360C2FA062C97C221149D33459560D4543006CE1E6D98AA2CA31C83156DDAECABA2BF8EA1CC3DCD95F8893F113C936B8E892B348A5E0934F5C27650EDDBD7B4C4DDD89FF07FFFBCB95FF0F1A387A74FCB69A78E6B7EF97AEE5D75F4F10CC82BBEEB9112C93F2B25A26BD3F078580885E69D0D3984E0A978ED8128D15D591B971E4BD3846204E22532E51C123A7EAA4538A78C300C9B8FB1862C4F009BC396C0CFBF6EE65C49BC369D2B00D73662D1447114355FC38021C473CB5699AE8BA8AC7EB0880A3DC79F7D5B469D75026DA24250E65C9E2555202598AA664A3F9B32857D2D4062DAACD18196101898C49DAD1A948C802F90B700245D8FE62D29E124C5F1308B6C6C8EB4461738976A75D474EC33368DCA133C17AEDD0F29AE16BD09A7461094A83A6B4BAE822CE93E883308AEDEB365275E02029A9E9366E58CC86BD7F90343262385D68DCB831175C7339A535E578F3B341D7087B825C77F6C5A8074EC2DEE30C7FA91FC9CA1A998F1A148F1C12D421E8C52F2292EDD159BBFD0FBE58B9AC2E271FFBE12C7A0C1840AD08746522C49D148170F8F8F759BB65074DDB76E4F4B32FE2CE071F67EC84E98C1CFA1E8FDDFD04CD0A9BB377CB3EBE98F739EE3C5E74D9C5ACDAF41B55568C92764D890734FC92139F14634D65E7B25722FCA6C327299452D4D1B272E28E45498BE65C70E5E56C1670FE54BA9DDDE91A0EC5AA49DAB644E0932C5FBA9CCD6BD67368572905C5C53C2CA2603295E18F2D9BEBBE0CD1A44913BA757D12BFA4352A0EA160801ECF3DCBEFBFFDCAB21F7E241EAB459155F5C8FC58B24E86A6D7F5D5D51C0C358B54CCC3E10309DE786D0C19313755B369D4349B616FF5211852D14507488B7D38A898B67B80433AAEA3DA59BC35742C6B7ED9C88DD7DFC580FE4309780B19FDCE2496FFB81A45D1C99809143523574FCB6EE3C83CFC253DB4714536971DD816E22C32626B693C1E155BC69D49E86CFA7D5F1D161C2C5AB52FE69C0BB391CA1D5F2D5C964EEAFEB9FC0D36F56FD006295B996C7873ECC9533EC4309092CC2568BA2D144763FBD6831C3B1C9509576442DCABC9C005E44159A4B414F5DDC182523768AFD72B8FF2CAF1E1F7E661A6037CB7640D0FDEFF241B37FEC15D77DFCEE8F7DE125AD29AEBAEBB5A26CCE4938FBF94223C783D21A45A82572294ED2489A7A284237EB2441D7CB167775AB569240B6109101CAA2A3228A69FC6CD4EA1D51917106ED40A7F51132C5F2E69354C488C5A2F6C46F1A9E793CC2921A7DD69343DEB124EBFE216CEBDEA4EDA9D750505CD4FA7560B93C9162AEE8FA0943420D4BC255641014A4121052226353DE514224279FDD911AEB94AFA2B805AF5D30AF64969A78350DF7B45A1FDEEC71FA891BE6E3BB29F94D43303429F339A426D22C6DCB97399F8CE7B78D232CE991F1109F84540ACC6278FBE9C309A8C4F5114D2F2795E89F4B36109456D5A90DDA001B6EEC3F04AFF2C956315D5FCB07A351F7EF9056F8D7B9FB1D3673165F67CDE9D308D4552522A3B5145C7F6A78B6096C315575EC379E776E693CF3EE3C2CE17B373F71E54C9431B346E2291DFA12C96A03C9E61F3812354A66D5262D027AAAAB0055449A0568079B4B24A9C945AF7E309078F9C60F7DEFD0423B9E417D4A749C326941DABA046CA5F5E49331EEBDA0DD5D0051C0ED1588C135239A89654C6EBF360A692E8864ABFBE7D3928CE61C1E79FD7ADB947F78A977570A3A32AE3F7B8D1D2F2507EDCE4959747525D99C61FF0E2F199BCD0B38B30A61A543D23E951125D12534DF5607834091626B6E965DEC78BA43AB19DEEDDBBF1D4D38F726AA776BCF24A7F9ACB7A4E993C4B0280852EC12163C6F1FA8CBA5D555599F7349A44666F9DDDDAA0D8B8CF3DE25853E9048E3045AC30733E5C28D7F58A33F1F0529FEEA81A923E2C235A63F6DF7774CA7EFE069BFA376803C397FC329AB4D6ACDBB0833D7B5332017EA178F789D74A12935C79F1972BB052E00EDEBD9E3B58F7F77C75A1478E2C802EDED44A07C10E8144C39A9A18470FA6E8F7D22846BF3D0B5D0D3278484FEEB8EB520A8A0204C20E679FD78AF32EE8C8B2A52BD9B2711F8EE5C363044809AD7648939D954365558DF4C1A4A461AE0859579295A3606552E2851D8E1DAA012757225A3BF4AC53B0832DC96FD199920E97119428DBF0AC2B491636A6F0828B2838FF42B24EE9487EDB0E94B4E94043796C73FED934BFF06CCEB9F37A9A5D7E2E8D842E35BBEC1C1A9FD789D6E79C4EAB53DA929D9B2B65A238A6655125FDF208F82EBFF65A1AD66BC88EDF36F3FD17DF70E7FDF752D4AA29BB8F1F66FDAE1DACDAF83B27D3315C606F3EB897B892E6B4734F63C3B60DC4D3290E1F3A8EE09682064578431EAACB2A40EAC145228C5D7FFB2D34ECD09AB32EBF84EC9C02829E20A9EA24E79D7D3E8D9AB7C09B9F8BB7B8806C897C8EA8B2850D9B1015E3DB76A89471D3A752D8B0317A289B9F246AB66CDE81660D5B515E5A8E5D6313D6B30878B2D0F410191108F3F24AE451C308872817C1AD546AE015D5B56CDBB987ACAC3CA242693C725CB3064DA9A98E7352809BDBA0011F7EF2295B77ECA05DC78E1C3E729CE77BF6E6A1479F40D17D1C3C7A8C2724CD29153AAD09705C8007824102011F8F3FF2283F2D5BCEAEEDBB44E18EA1AA1E3445C7DD5249A89669787DD0FB620BA5F2BE26EB5E4BD7EE77D2B24D01BA27892929402010C18DD41294D1358F9CAA73F860154BBE5EC699679DC6E5579D25E71D47F39451DC30C8C5979E2BE268ACCE61B82CC5EB3588C56AA9A9A94217DBD5340D534A8ED80AA6D8951B851CCB165B44761B1583B9B31753559146516D29379D4BABB6D91C3C9C66FA8C8F5355197D0E7FA3ED6F02E4D2D2E9C9B4A2BD99CCA8E949933E2263C1638F5D41FDFAD9089BE0EBC53F70707F258A13441321229D4E628928A0A0615BB21852FE5195A0444B85745217016019CF3CDD935DBBF6D1B66D7BDC5B0C1389388A189DD70F19B396488EC60D375E8D4FA2CEA60DBB492614F95CAF9BE08C650A809262000174F1E8292BCAA5579C4E97C76E13233310674CD5C96A2A8EC54439CEA241416B9AB7380D5B0FE389D4A7A0596B0174271A9F71163912E1B29A35A2718736B43BAD03A79ED691D66D5BD0AC4D13DA766A4371EB86343BAD05AD4E6F4D5379AF51D3621A35A94F5141364143413593D42FCCC5ABA93410B09DDAAE238AA571EBB5B711AB4E3173F61C1A356D22603B8FD34FED44FB662DC9F38570BF5870ACB4548EA9C292B1ABE934453905224EA52572A54988672C6A544F8CAA9AFC50989A83470824D3DC280257B3C2420C49339AC2191EFA0000100049444154141593E70D728E0868D75D7A11B7098BB9FDA6EB38EFAC33E8D4F154A9A736A2458756EC3DB28FE62D9BE0600983DA4E8B162D25CDB118376122426EC8F564A1D59A34CD2E22470B9017C8222B10AA8B3E8EA2A1E91EE947946D7F6CA356F405430CD84838683150645DD6ADD9C0B48F3EAEBBCFFBF0C90A56ADDFC84F52BB764B75D512E1EF7FF051AEBDF916CAC5F1965755D3AB771F366FDD862D3DAA1527E1A80AB9E214070F7E8D8F3E9CC3EFBFFE8E822E114FC74C6B753AC9C001A3EBEE98F2183E4C999B5B6EBB82EB6EBC10AFDF241034D0344D84D714BAF4D5EB095059210E56CE1DFAC6DBB8C0EED6AD1B8647C1177050B4B40038CAA68D9B8519664BFBAA5CC74B326EA01291F7641DA2323602E018288AF4461C8FC7AB0B966D2C71DCC1400E27CBE22CFB618D38B2A45CDFE1CE7B6E414AD152275F28543B3AFED0A19987F91B6DEADFA81D8E94562C8C25CC5F172E5CC686DF6B50A4E5871EBC559622453A613363D297A46AFDE2D1927506E08A19B6ADC8003D58A6228BA2B07DDB3E7A3E3F8C4FE7FE40C78EED7973443FBA3F7D37E1B0269EED4B74352206538566A431AD048621A0548342512CBC468478D442D3BD0403616C1124D2E21DE349B99E4FC172AAB9EA9A33B8F6BAB3D094381E55A7F65815155BF77149DB4E5C75DE05DC72FDB5743ABD23CDDAB722AB5E0E058D8B68DEB63145F52314E50709682661C3242F08114F865C61067E3D466EC0A6C0E750287B8944C9028F234B9C22AC3BC4CA8F62550B18A5A4E44FC9225725A89F538F556B7E27AF5E31A79F79064BBFFD96E8A1724A576F2273B08C66DE2C3C47AAF11CAFA558F3B073F51AF2140FF1A3E5743EE752A933A7895A492C9F8D37E215679126B97337ABA6CC62528F3E7C3F791A67B4684AA6BA922C0957BF2EF89C2D8B1652FDC73A1489BE67352AE2BC76E2302206F3BE9A4D49CB4232F10A3295153C2565A6F66DDAE0FE98DF19E79D43C3468D58BD74058ED4A123B526051654EEDAC3C1EDDB89CAF1E2ABC8245398D1145ED129948C42C39C62DAE636E1C41FA52C5BF8037B771F241CC9A12A96222986D1A46D5B4259D944720B58B068093BF61FE2D99E7DB8E4AA6B04CC557591B957DF3E1C39711C5D28B6A6EBD802A1AC9C3CEEB9FF01660A987F5EB986DA6AB1035190278C9BCD8F3FFC5207A854A686F32FECC8A38FDD4126538D7BCB663C1E05B705A1C32EC884D8100E16F2CDD7CB3976B48C4B2FB99CFAF51A1193F159A68EA185F86DF566D6FFBA9354DCCB4B3D8673CFEDCFF3C0DDBDE972DF00FAF418CB5B6FCC62D117AB501D9F0428054DC6E588BD21B9B7A11AA4A53CFAEDA29502D86A82C22A2EBFAA33679D9DC7D1C348C96D6D34937426F337DCD4BF5D5BF3AC8CA50D4DA7F5E8DC399FE3F3C11D775C4928A4A1D88E50A293ECDF139332493169A1212EC01C591C572870C808F0D28C1B37863D7BF6D2B3670FFAF67B9E16AD8B69DEAA1E975D71A1807CB7E432926BA861A12D7EF18E2A2B57AC279D5268DAA8850815EBF879E56F2425124463693C1EE980A2A01B1AAA949F501378BC29BA3C72B3E4D7E7E1335454290BA5CAAA58F6F997348A6493EF0FD2AC5143591C531655C0978A53292595DAB22398B52749D59C407712E40435C21E135D8C26ACDBF805543EC973731431741D42C238FC9223E5F8544E11DAAC2B6952896AC9D5326CDAB6919A4C9CF32EB98863552789A66274EEDC99A64D9A70DB8DB7D2F9EC73D9F0CB1A167DF831D6B193B4CA2FA24D5E114D254A7B4F26D12455499C880AA52E23372B445080AC912257B3B958C079C3D9A7D3243B2873D78874BA8AF6F50AC81147621C3B407AEF3638B29709C306F24ADF6779EFBD37695C3F874652C33DBA79138D45754E1D3C48AB9C6C3A16D7A75383863C72CD35E2587C2C9FF62193070CE1C7399FF2CDEC8F39B67B2F65EE3FB016C8C6483BE4AB7E72C5A99EDAA6238539854C1A3581D5DFAFA2BAB2161C8D4AF76788F71E14472C91D0A18E6AEF3B7C840F3FFE8C37DE1A25FBDBB4EF781A679C7D1E69DB6657E93E5E1D34908C44B79A680CCDD0B144316E2F8CA6E78B7D18306090089F47983E6511B3677D89C7F04B14ADA643C726F4E8F9388E9294B577EA40A4281A628404821E1C612A9AA6934EEA5C72D1B5346E52CCC2459FD1BFDF2059235DD8520EB5558A682F5FA1281A575E75058F3FF1305DBB3D46E3C60D2510C5D824D580B56B57634979D4750C7FD91D99EF349AE81B9A66B0E58F0375CCB2B6264161512EFDFA3F85900B3EFBEC07492D0E0EDE7DECA3ADFC0D37F56FD896E49D1F2C5695D0D25F7E5EC7E64D4765E2E0F5D7FAE0F5E85495C1F0D726E20A2BEE35DDA8A9280A912C2F69AB06453579E6B9C798FDC918CEB9A0391E7F0A14D985EE3DF0C0FD74EAD491E9D33EE2BD773E62F68CE5BC31703AB3A62DE69CB32E119A54CBA8516398317D0EBB761C11F710242EC292ED986802E294E49C8A14EF4DAB967096C55D775F4DA7535A11F105B0A3710E6ED9CE97B366E34BA6F1891ADA24AF80E27016111B015121ADF3F228F27908EB8A00392D11A89A808036280EC8934C12306D0AC571144B7BB9724EAE38AE46E110AD4A8A685092475A9C48ABF3DAA015FBA90EA428536B58BCF63B0252033E527E9CFDE2A6DD52D1F7BFFCC4FABD3BA8DFBC093E8F97E2EC1CC26278798E4281448B7CC955D58335644B3DDD73527237A1A9D9410FF54BB229A9974522768280B083D2E3BBD851B68B8327F7D122E2A78506ED04F0B9E92A9C8A526EBAEA1C1CBD8696E22823E90C4756FECA9DA79F8B2DF9ED868F3F65C5C40FF871EC18D64D99C4AEB99F7086AA717191005BFA73EDE96772CF35D77344E66CCFBA4DFC30FF2BEAEB6142B536DB64DDE7CC9C2D4EF855316A9BA3C7CA382E79733C91819849EDA193E2FC548E1E3A812F122121E3AA9175726F90D9B3FF20DF2FFB4940ECE00F477083DB8A5F56D1E7E57EA8BA4E754D144D3730C4968A25D71EF0EA109E7CF239C68EFE10EC08B693A14DFB06BCD4F709BC810CBAAC950B4497ED99A6852D92722C5E8D0BB47DE2501E7AA83B3B77EC61E4A8817491E8EDFEE6799F5E6FB2F8CB5F796FD4471C3A789CE79EEF2A39FBCD9CD3B9982BAE6BC31B239EE2F385E3EBF609535FE1963B2E40F758722D0F9AFCE795FE79BC1A5555555202FB85B26309C211496DCEED445E3EECDB57C3D429B3CB15233489BFF1A6FE8DDB1366A176ADAA8AEF7DE2C917EA16E3A28BDBD3A65D13FC6298870F94F1D927DF602811A242B35015A2F15A7443911D3A9DD6167F2823204E0825AA06252D0BA720A78A97ED469BB6CD59B76E3D9FCF5F2C94A89A977AF51341AB9CC55F7FC1E9428943A100AF0D19CEDE3D47F179C368AA8138F1BA47CD08E0F5FA480BDD2A2E09F2DA1B2F71FA19CD31F42441518B776DD9C28A253F52DF9F4BB3EC42CE6ED69C0E8539B4CA09D022DB4F7DAF4A7DA1CDD97E0D8FD0A706225CB59732521B29C934C9CFA5715E364DF2F369515C4CC7D62D39B5654B1AE415D0AA65732291105B376FE6C891433490E38F0A702FBFFC5242D2460A87B4EC7EBF5C438EAF3A769C8F264EC0949A71D3AC3011DB245BE629A2EB5C7AC659240E1C27475848D5BEA368491BBFDF27799D17DB4E929317E148CD319CA04A557539BA38942B2565C832BCE48942DCA0610929D562F4FBA339F59476E4693AE69E833C72E1E59C57D880AB5BB4E5E6F6A7707E613DAE6AD29412C95F4F13C0B5177A756AD0CF2542B39BE92A6BE7CFE79C868D681ACA65DBC6AD4C9B36870FE77E414C68A696DF80FCD61D687B7667721BCAFC66E74B7FC2487685E20B10B71422852554271C94400E193D485AF371326EB2BFEC2487C43915356E82160808A86D3E5DF00577DD732FEE171C0C5D43CC054C0FEB576F2751ABE1F58424CA5A64E7787963D8CBD46F1092F9B07023B2232531F7AE31B7566CCB3C6A9A8AA6DBB891392CF3E1FEF4D0E245DF72D55557F1E147D3652E8DBA3BF47E5AB18A0B2FB8944B2FBD5CEC5241D5D242CC6BD03D7114BD12C3574B83C611D2963846C5C2B26D610B368AA24B1E6EB37BE71149977EC610969093AD8BEDDE239FC3471F7E4232AE0FD8BB77A218377FD34DFD9BB6268DED3B31FA78DC54A664EC6CC67DB008CD0383063D8F47ABC6AF597C3D7FA5446E1B1331224D9109F70B9EBD3209486D2F4620E4904C9F940977505505478E54B50CF9453A43DFEA29B5CFD799347514DDBA3FC8578B3EE68FEDAB79B4EB9D3CD7F31189E84F1010008F7D7732BB771CC2B1BDD89626D1DE4F3AE5C171FCB2181E515B6B310215F4E87B27175DD91EDB888AB863B2F58FDD7CFCC16C3C27D33490487846FD5CDAE76A34164ADE520CA5455E98902C5C839C2CD468351EC93FEB85FDD4CB0A902D35DD5C79CC12D07BBD0686A6A3AB3A7E4F98EBAFB8813DBFEE202BA6B17CCEC2BA08A644936862D4C72AAA24DA24A99428B5E5C795AC90FCAF50A2CF850D0A292641B6D4DE0D2323E4D9A4ACAA9C53A5E65CA8FBB1AA4D0C194F756D9203478ECA18753C5911D61EDC434ED346D815495A86EB0B55F450D0A8251129B16D3959CBB4E52B38F5EA6B39BA5B1C8144F7DBDB9E4D494D86D69A9F4632578D920E0D0575DEC32768EAF1D0482260EB5090B345406B2EECA899886E8F773E9FF0E183E48B12DCBBDF606EEBDE8BABBBF5E08C7B1F2574FA85149C7305B9EDCFA1E1E9E771CAC597D3A0D369949C791A8116CD09B56C436EAB53C96FD28994928B925D8C9D5588250CC8C8CBC70A04392045D6B4AE63A9461D98376DDEC6F3CFBDC8B1233524AB61E82BE3F86CD672B454887432C66967B560FCA46184736D5423855704AB94598DAD08F084E939C2CCDC32A7AA82A225C5E17979EFBDA1DC74D34D4C9FFC2523DF9C8866241835B6374F3F7F175E7F5A84AEED7CBDF02732291D431887637BC44635B1C7349613076C34CDC0161B3525DA6B1E958CA418FBF7D4F2F6F0A932EF3A7E8FC32B039F11DB851F96EE64C1FCA5BF79D3E159FC1D3619DADFBED5709EE7BDC365F14D0BBE588A38585AB5CAAEFB7A21C471D5E5179F1F22469E454A228AD713C0CCD812514CE9884D3C1EC7279E5B1510B8794D46CA36860789D0D13A4F1AC90AB17BF776264C982045F5630C1BF10A9D2FEB44384BA3759BA6BCD4BBA7D0F70A268C9B4A3A8580D7C1A5ED8AEA8857B4708BF82EFD7117CBF0C578F6C507B8E6860B8864F949C6E21CD97D8471C3DFA5B2F4284E6525857E830E4D1AD0AAB8901625F568D9B001595E0F0DA45E9CEDF35073FC1815C78F72E2D001A1637B3874783F87C5C80F1E3CC4DEBD073870E00437DD7037A95A879D9BF6480E7C214D4A1A5255594E8950EFFC9C7C0EEC2A252AC059F9F962C242413BE497E08F2608653218A98CA4F7197C8A46BD70362D0B0AF189B8D4A2A4319A6AD48DA74193E6E8A13065527BAE90C853BF69137C1995B6252DB00C2F46FD7A941B0E5FAC5E41C7B3CF205D558D7AF0049D82B9940878832E3BAA8D125620A26814C884E78B9116283AF9F2BA5028519E3C6F969527EC249F731B37E7F16B6EA2C85659F6E5223A9F772E1D4EED48303F87F6E79C4351D3A6F8855DB468773A6D3A9C45BB8EE750DCB42D8D5B75A44DA7B329286E424E6E31EDDA76A2A85E439A376F4FCB96A7D2BEFD59E4E635C4EFCFA15E61630A24728743F97804483F2E5DCB43F73CC54B6F208AE300001000494441543D078BC8F4A308A82A5EAF8F8E9D9AF3E24B8F8A566063784D6C01EDC99327C9CDCD43D30C34D91DA1F086CC83A26875F6150878108184471EBD4F44B187D82C6CA94F9F3EEC3FB08F4B2E3D9F8993C7905F1066CAD4898C7E773CA57B8FA320E7381A9AA6110E65615B86D897435A521357B83585FA39F8F876F13ACAA59EADA870F639A77061E7F61C3C9862E86BEF887D875FDD747C644C9EFCCDFFE4727FF336D9BA757C54F3FADF3870A8CCECD37728328FDC75DF7584F355519B2D12319B859F2F27A8E711ABA92514F4FEA5138E075DC9C54C05D094BF005CD56C74433E76BC986983255FAF60C8A0B7C53B57D3A861131A36CE9545B448A6AA9169A545CBC6A24C5FC31F9BB6B371C3260C8F89A354A3E8D5E89E34AE674EC44D01B5435676804030C5030F5DCF39E7B627120E609B36C70F57326ED40724AA2DA1A71E82DE20018F0F55226856C04FB386F5C911EA17F1CBFB7E3F5EAF57FAA849276D69DFC41430C5E2494E9C8C725C04AA3D872AB9E0B2EBA99048D74014DB433565F8EA05697B5A2B9AD6AFC72E29A7ACFC72314D04D4210156AA3A812E34D5A38451E23A7EA192A10458472B308F979338514671FD425CA395F040C6B4D07272D0F3652E8A8AD82FA5A823BB4AB9F8C28BC869D68095FBFFE09569EFD0FEC20ED4966E27F6EB1A1EECD09EF6883D5755891055C6A16347A84EC7499221929D4583C27A342F6C8812CD90E7CB263B94278ED721E0CF22A865D334BB31F78858D4B97109E95D1BE854E4A5A38CA951B646FB26F568DDA4318DEA35A071510B8A420DC9358A28F0D5235BCFA6414E11A74AFAD1AC41118D72F3290C6413514384C9A259412B5A96B4A3285242BB66A77245E71B642E72D0C817079990D46A07AA1140F729B4EFD494BEAF7625AF48C5E3B5EB409649DB6467D527560BA98486A606247858D2771B45C0A81224937188883693B1CBB8FA868EF4EAF33827A442F06ABF77D9B461174545F9F47BF5491EEC7223BFAFDB40EF5E03D9B3FB00A638C768AD8595F1490A1910BB2820E00D51256533F073607F350BBFF845AE1911C70AAFBCD1135D87654B56133B698EDE7968D2D7FC9D36F5EFD4AE4CFAA44F4CF41F36FCBE8B1F7F3C80A460428D5F41F33BD48AF7FF72FEF712C9D2E26DFDE2D5D2B8D1D7F57686EE9789B671B070374B3C5D22EEA0221E72D26CA64D9D219EAE1337DD7C35DB776CE1C30F674B9D2E8EA2A818BA572294CA85175C4C56245F3CE1512C3B53B7BB00B64441310C3FA1500445917E442B711D455E7E883E2F3FCD8D375D2400AFC1EF5339B8FF30BD9E7F856F16FE4CAA06A434894731F000098996BA0279913075065FDC906692FB366D508FA62505342AC9978892437E7618F15C640773B8E9BA5B69D3FA14A1582BA81581CDE3D1F97DF52A16CFFC08E34425AD23D914693A399A81CF41C069131521C872AF29C618965C3264EB046C8D8240165A46A1AABC46DACEA252E6B34A3359BB77271E612CEE6D8F59E16CCA2BAB58B46E151FFFF42DE75D73099565C70857D47267A7B32814BAD2401C979548E0462CF15118C1008AD7C0130EA27B3D98324791EC1C12A934DE4090E2E20614E79748BE9D834728B83F09379E7136BB962DC73C7C14BF30822CD52220CED727B968C8A7931B09D681FAE2B3CEE1AA0B2EE0CC96AD68515048AB7A4534CACAE1F496ADC952758A83D9946415D0A4A098D3DB9CCE35175FC71517DEC0591D2FE1B69B1EA649C35364E6FDC4858DA886CD9917B4A367BF6EE4E4EBE2385D279E221EAF41D73539CE161B4A1194B28FCBFAD6AFDBC9F12329EC4C08438BC81A5B54551FC74DE34211954EA7B765F4E851B8BFCDF5E69B6FB37AF55A4261833BEEBA9681835EA69138AB01035E119B3E4C241221290227D8A43349A9A0407E4EB1085B19FAF71B29EBE61147A3D3ABDFB3447261EFEE1453267D7C345A9B19211DFBBBFDFDDD80ECF6D8B495C76D27B0FBED77DEC7BD1BE9CCF39B73F3AD5709781CAACB4C06F71B25F3E1938949D7014BD32D92E9CA3AEFEADEE0AE1B8877CB42717218D0EF6D16494DF28AAB2EE0C5DE8FF0C8133770F1A5A7B3F8AB157CF9D9CF1249BD20C5796C3FEE4F8D9697D5D0B8610B54C587FB9EEAC8AC5A5975742821065777BB9D186B4672204C4DAE5FC3FD0F5ECACBAF3C806654A3293AA99887B75F9FC1B081530538E0D5401575D4AF67C8F64BBB02B490629063782912432F0AF9A89FE5913AAA87A6057E9A168569266AB24BCBB3349DBBAEBD9183DBF7707CEF613C199D558B7FA0B527C0B9F985B4F078A9EFD8E40A05D648E18A52C7A58415F7689C482548244D3401B24FC6571C69C089D22A5215164D1B3546F3691C4857F1ED1FABEB80A8292A250D1BB17EC776C6CC9F4DBD8EED293F56817622C61D1D2E24248FD527CBD97FFC088EA6A30ADB8827331C3B51CE9E4387382AB4BF424A6A15768A6AD5C49B974554A2752A95C21607E0C413D2170B2363D2305844A7FA6DA9EFC9A5497631114F1033992014D271D41A59CB28D9591922BE2825392AA7342EA43860A0D7D690874E524A6C610BFCE229AB0EED454BD4E2C4E2C4CB93D8312F5BD61D60C957AB0488D50240876096CEC5579DCE73BD1F22BB40C1E3973551C1214D30E441D5D364A40AE20BA605F427D9B7E7086F0D9DC4C07E13459B717035139F4FC7A5E1A61D239DB2088BE32A2AF63270C8F3D4AF5F24959637D9B26D3B897494662D0B25CF7D9641835FA641C34292C2FC8261155BA9123B49924A248955237D5C4FE509B17A7164F51A84B9E5CE7351C45E860E194D5585D367E7C99987E5D3BFDB9F4CC1DFAD6D5169A71D3C5E9518BC7DD7FECCD8719FD65DE8F127EEA77EBD1CE2B5298E89D8B270C10F6485EBC94AE8B851D32183A2665035BBEE757979255D9F7C96BD7BF6F1F8E35DB8F7FE9BF1873284B31D6EBF5368971AE6F34F7F64DEDC252C5EB85C94C14F59B46809175E78A1E45E2D492775AC745800982DDE33888A1F9F378C6118A8AA2A7D5231243AEA9E3439F91AE7776E43AF97BAD0B0513E9AA2A02B01BEFF6615CF751FC696F507C9C4553C6A406A8DB5F80C8F44DC8CEC69A1DD26BAD43C0DA1B91E5131C58EC90FEA34AD974D8E84D8B33AB6E1F20B2FA059FD46E479F3D8F9FB015A373E8DF26351492D72097AFC75D1DEEB3838120193C9387221DC9A735C4A67026D2AAA2B3879EC387E713246D4225F8FF0C79A8D4445578834AE4FA451FD3AC33A293962A5680B9FFEF00D675D7AB18C1B8215291EBFF4564AB410F5430575A0403C65341A236078C997C8EBEE7959D9047C7E716CAA002181FBC5FAC3656554C61254C4A21CA9A9C2F47B09D52FA0B04963AA1251B2F273F1883370F784087541AF873C6106419F8E4FCBE064AA50D355929B1F26537D8C5C8F43834890429F974271804DF28BC895E72D4B8AC90B4670621699182C5EB094EFBEF959D6C087D7EBC5A5C30F3E7C1BDD9FBF9F489E85AD56D769278AEAD4ADA5AB6C27E2195CE75D53959271E4090B3A95B7478EC7D0C2BCF8427F967E2734376AA2A95E74CD230EC01686544528A29027CEB767AF6728906AC5E449D3EA3E7723B36E587438A51D9AAEA0EB2A31296305646D5322767A8C30EB7FDB2DD598EF31532AF58A238C1EFF3A9A06DF7CBD8AF5EB772CDC78E0FD59FC9D37D792FFAE97387172DA87BA27B2F0D379DFB1737B8D0044E39D770612F01BA4E236733E5A2835E70398692F99B452B7609600425114013258A64320E8E1D9171F957CE67C720B3431AE2AD9A3B8C6AE695E22A1FACC9ABE8889133EE1E3B9F3717F63EAA9EE8F61590EEB7F3DC8EC99DFF1E18C2FA404B44FAEA14BCEE4505B9394C9D66471C48788E38826AB880B1BF0856D2EBCAC232FF67C90EC1C5BD8409268558CB52B77D2E78591ECDE528D9DD0F1E96169DF92F36D447E462C1F052F8EED13C315805B1A86022A7122111B831AF93449AFA75F60EF1F87252A9B14E69FC6A9D7DEC3A69A04E9DC426A1C15C754F1A93A1189D01EC5C191BE192115AFE49E7892E84692886AD33A924303CDCF897D87716BA5FB8E1CC314C7E45334A9A56FE3A75D1BA9DFA915B9395944A406FDD86957D02A1DC4155C8DAC2C1A366F2D94542122C2625E2844965C4FE04BB666101251275BD84DB6E3216204640C8630048D0A19A15D90C721CDE6D71347D820A03CA8C5D86F5550E3B33811AB44D15402BA8F68591559860F9F94C05CB6D2B14533716A790404D8F9110FF573FD04BD368DF2732011A751413D99579B78654AE62AC8A205DFB36FF7117C72FD686D35EEAD93CFF5E8C2EDF75C41309291CAC3490482181E593F717EC98485A68404F4B96412111235B9FCB0640B1BD7EF264BC63BE4B5FEE4C85C8C1E3585AFBFFA158D3CE2E2303C1E95B0F427998A114B54D0B845B6889F9D45A82CE5C8E19342D753F8FD7E52C2463401BF9826862EAF93167E5F36E56519DE1F379B74344D76C4CBCD774A0069E5E5C8BE386F0E1A6DA278DFE01FB0A9FF806B60AA9E178E1F8F95F67F79A8082B16EDDAD6E38EDBAEC7FDD180F21349264D984F32E6C5360504B68126EECCCCD81812358B25E71C3A7C00E79E7F0A8E12C511FAA92A3AAAE2C52DEC9B520279B26B17468E7C4B22F6A30C193284C18307B360C1E73CFDF4D30C7865205F7EB190F99F7D5C77C7D86B83DEE1C0BE6A7284062625DF921A06D164B92C76888008598E3002D703B7EBD48071EFBFC699E7B4225B8C2E2339E1D103511E7FB89794173E469827083D76D0C5A0C498540D4533A45F3A8AA2E24EAC8A0051F228CDB170AC143E4DA3439B767479F051AEBCE41A016900275280AF510B361C2DC7CACEC70A87211022A58011146317E34B9809CA2A8F114F4ADAA19998B51514191AE144861CCB4FF45094025F2EADA4CC74E8C041611C1E3A5F702E6D9A34A47AEB6E3A4AEE19DF758068E9E1BA7EA533168E38C8DC6098A0DF87CF67E031D4BA3D1291F7A40FC19C1C8285F5D1720B088A2AEE6DDA9AC3868FE19F7DCE136FBFC36251E5BFD8BD83693FAF60C2A2AFD87AE23055A938B69586780D4DF2B22809F8241FCEA5515E0EF9C1000DF3F339E7B48E9CDAA10D1129D5E564CB3805C4914098A3FBCBC41F06D9FEC77E167FB9549C6712459C806DD5D2E9F456BC31B437975E7E26AA1A2795A9C1F028B811D2B23268AA81D71B4402248998CA98D153E9F25077860F1BC5CB2FBFCCB3CF3DC9C6CD3F3370F04B5C71E5C54C993C935123670853CB12C7AEE282D4B155B1897C12A2191416E663E87ECA4E54A38B5A655926AAA2CBB10EAEB3509C208E38EC688DCDB4C9F339289509D7D1B46E538FFBEEBB4558208C787DAC4C83FED2A6D209ABF9076CEA3FE01AE2DDDE3BA0A8E157F7ED3E9618FBEE54BC1EE8F6F4CD34695680E284D8BEA99CB9B3BE134F9C0FB65F228C86AAEA98665240122318B6B09C4AFC0115D3D2B1AD2C392E8FE5CB7F43D513346B15A4EDA9595C7FF339948812FAFAEBC359B2E45BDAB469C1FB93873377FE7BCCF8E81D1E7FF27E89FEA54C1C3F8F9365C93A0330ED1A0211075344B1583C85AA7971141B4BA926B7BE22B5E687B8E1B6CE84A53EECE01143F131FBC3EFB9E3E63EFCBEF608B6A9A32A7E3447C7910557A4C7969992FE5942E774199F4A5AE89E2DE2544C1C47794519B7DE79BD78FD0B292CCE212D2A5376FD26041A37E5B71327D816AB65AF38A76AAF9784EC31DB12F6216D8851CDB70000100049444154E9626892CBD5CBCFA628E2C73C790245D28E0E91266457EAE4546934D4B339E7ACB3B9EBCE5B0946A354FEF21BE7784264BB4AB7883BBB8FED61D7DE6D1C3B584AE2589950D818A693A64C54F413D527C82816F20EFB6B2AD828FDFCAE742FDF8988B5269664F4B29FF8EAC051EA5D7B2BB70F7B1BCFC597A25F70098DAEBF836B9E7A818450E2989D2147728A06D9060D7C16A7D4CFA6A950EC888C21A440D0F05053594B5CB48594E370E8C431199B4D5CD28444D460F9D24DAC5BB34F8E7170E473C39BE6E22B3B3164E83352DE6A2000AE94F76D01994F0015F88B9D88434FA7FF023433E3F0C9C75FB0E49B1FB8F4B20B193D66188386BC4493E6F944845DE5D7B7E9FAF42DA2D35C21E9D23A860FF950D4EA14AA1A0622C4638630431FDF7FBB0A4DF5D1A85123F9CC41D5C0B2DCEB86C00C89EBCE2115F5F1E3B7EB58B2E827745DA5B0010C1DD983EC00FCB070133F7DBB75594429FC401AFE87FCA9FF90ABC845F61D7E7F96ED78662F9622FBF21F761188505703CE13CFED0895FBFCD3EF58B97C136646660D4568B5896E28382262D84E0A8F57C1124351641A3525C886DF774A89691B575FDB99AC3C078F2FC5FE03BB19346810BB76EDE2C9AE8F8848F1A25079F1AEDE0C11A1A637DC78254F3CF1181B366C66CB1FBBB14CF12802CE686D521C0468BA0F55D5B1843F693AA846862C1168EEBEEF1A5E1EF8342D5A15A189629A493B949727E8DEB51F7D5E1C49AC024913C049EB75E0F54B7DD3963632A90C1EA1E07E8996998C415C5209C31FA2361165C7816DEC2ADD4AE981FD1CAFA826AA1B64B5698D2222557530C4A1B4C521E9574208B9EECF46F3844848242DAFAAE244F971A18F518A24A2C6771FE6E4BA1DECFF7E0D3B972CE774A1A8BB7F5C0E12992F6AD494BC58827AD2B64F8C2D83E5CE268A50C584022724B7DE75FC384762511020EE95B256C21FE4B00DC70201961D3BC6E2D20354892ADFB9CB935CDAA51BF9A79E4BB937C23E11088F6A3EF64AA9AC569C184680A02F4861284CD3BC5C0ABC3281B595E8E9044E22C9C13D07D827FBF16395ACFF7D33BB77ED13B0F8F1FB72D8B1AB5452A2CFD9B17B1F1E8F07474F4BBEEA91D252775EE8F5101E7F1CD45ABC5E075B1C8F8A468DA43B7E4F1845D1E41C9FCC6D8A7DFB0ED6B1AFDB6EBB856EDD1FA179CB7A9C754E5B7ABED48D8B2E3E0F5DD7EAD6F691471EA35FBF57D8BE7D27AF0D7E8B653FAC219334C4E986F86CDE77FCBA76139D3B9F476E5E808CB021F7DB7A1E8F21913B412693C14CABE26C60E6B40584FC016CE23CF8D8CD1496E8ECDC16E78D01E3CD58ADF6D2AA43A312FC8336F51F749DBACB04F295A76AA2DE6F5E1D348A23C76B38FDDC088F75BD8544EA04B6AD326DCA279C947A9E6D2AB8404AA545C114CF8C2C9C6DDB288A220B61D6D19F6F97FC200BEBE5E24BCFC476E2F25E8A799F2CA0BCAC82EE4F3FCE0D375F845B3FD60CF1D632CA9428BFBAC7E2D22B4E13E66AB1F2A735D26A1E8A554824DC948C65087075D2124D2DC79436555252937414474094E6DC8B9AD167E0C3A298B643F3C7A811E377ACA078DE2D3C715F5F967EB54EC42E8857A5A995128F8E0F1C1F555526272B4DFCC16C745F3ED592CB21024FEBD33BD0F2D45614E68569D2B821E1E27AE8F58AA0B884DCF61DC96ED981A89EC5C9A84A20BB1181AC86240991D4C5E58722C4DDE8595349A7060D79E4A2CBB8AA494B5A261D568F7A9F331D3F97D46F448EE475463249B2A686786D9CB09C97535402797954E544709A37C7DBAC955CB729516F0E392D4FA34A9C8ED9A0395357FD4AF1D5D771EBC041E49FDB9984A40051C4B0A59EAF2921901CDA507CF8753F7EC547961EA45941094DF2EA93EB0DE3530DC2026C4D8069C9DAB9A2594D755C68A789627B28CA6DC4E60D7B64CD3FE6EBAF97A30BF0755F928C7A9C33CF6F44AF571EE4DC0B9B12CA4ACBFCC730ED5A1C84E9489AA2CACA057D59A4244FB56D13D736BC46849D3BF6A11B2A975D7E81ACB183A3D6A2E851B273FC549CAC65E3EFFBD9BCFE24BB779CA0DD29C5F4E9FF285E9FCE5B6FBECB73CFBE44F76E3D9939631E179CDF99BBEEBD46DC5E058A6A1308F880841C9BC11B4871F4F87E5E79F92D12B50EA619A54B979BB8F5DEABC576E09D61D365FD3D4FEC8D4FFD4D4EFA87FD8989FFC3AEC5BA7513334ED2BEEBE889F8BAF7C64E40AA0CDC73FF05DC71F75512096D8E1D2BA76F9FC1D4569BF87DD9287865D7D1C428E2F1A42C9825139B110F9860D31FBFD3BC45539A356F8CA669B8A2C68F4B5773ED755772E9E5E7C83131BC7E07457104FC167E8934AE377594346E992226910ADBCBEFBFED61CD2F3BC034B033B64C868D2ED1CBE3F1E1AA9AB6803A10D2489965D46FECE1A5971F61C43B2F4BDB199299180989B2074A2B19386024B7DDFC1CBBB697E1F766934878D8BBBB829D3B8FF1FB86BDAC5CBD9B1D7B8E612A41A21983EA944130A7016D4E399DD61D3AD2B2D399B438ED3C729BB4271D2C44CD6F805F72670490DFFDB183D5078EE2E4D7E3582AC3EEA327484974F6AA2AF1B263C40E1EA483E49F9D72F3B8B0A409A744F2C8B5343242633DAA878C187E2D3AC9483647548D9F0F1CE2A3D5AB99F1D3CFCCFB6D23CBF61FE380E62756D480D5C72B98BD722D67DF7A0FE156ED29570CB60B853F1C4D5029D12826BB69A5F1EB0AF5C419D40B8668EEDEBE995F4451281B9F005C1347AC38AA3847879A9A5AB20BF269D0A8096DDBB4A1439B6652573E8529E33FE673A934B8E0333C8AE8142704CCB512851F65C090C739E58CFAD85A25D1F8090C0F208E4BD3547C3E1F6E4EEBFE46962CB2ACED5FD657511DB2B3B3C5464CDC4D557C284E805442E5D0814A89BC23E9D9A31F83070D15ADA42733664EA6A338D2B7460CA5EFCBBDF0F9A50FF132BA3DF5302FBCD895A2FA11748F29C1C2A88BC271298BA5D349E2B11433A77F2201A39674CAA6759B263CD5BD8B7B49060E7A5FEC72EFC4AD5563A6D7BDF10FFC9FFA0FBC56DDA576944FAD8D67B4C756FCB461F78733BFC2F042EF971FA551D36CD2E9B84C7A05D3262DE0E4310BAF5A8823A282A61944222134DDC272A2B27ED13A99FF8C333B604B8EE946C6F91F2FA341715BEE7FF0767CC1942C761C4B041DC751C0D1E5B942C09F250B91A6B2B29A264D4B7055EFF91F2F6681D0299F9E8538777455936BCA75326939CF425555F1BA69D299289A9E266595D1FA943C667D32825BEFBE104F0862726C46A2EF8EDD953CF2D8ABBCD8630A9FCFFF9DEADA30272577ADA8B6D92962CED73FAC66FA478B98FBE90A96AED8CBFA2D15EC2F4B722CE6A0068A08E636A3B84927B2EAB5462B6C4C6D563EC9C68D089D7D2665A216FF5A51C9310164A85E83BA3B8ADC10904EC648C52BA93E7C006F324D9658BD2E20321326C5C5CDC8296C44418B0E54E7E6B3B0743FB3366E644D34C689482E27B30BA82828E6B7448629BF6FE0B5458BF8A5A69A7AE75E484484B32A51750F1D3C210A7F14A4569D20218CA20CCBAA21D76753E283629F437D8F428EEAE0334DDC3A734C5840CA5648CADCEB42D9A3291B59424A4B6B78EB8DB9A22F7463C3AA4398F1005EA1FD1E9FC98DB79E2F659B7E9C7F711374DF4989A4D5B802922FE02763DA28E2CC63F114B605814048D6451790F931C4800CC3C0ADEF366D568FFAF5EB337EEC0CBEFBFA7751BED73374D06CBA3FF13AAB7FDECAC5175FCC030FDFC415579FCB77DFAE60CAA4D9985682CE179FCA7BE3073275E630EEB8B733524090EBD9B2FEAA5C2F432C5A438E887FC81ACF960AC8DA5FF6109340D0B45903060FE94F561EA290EFE6DB6FD67D154D27FBF19FB0A9FF09D7E4F089A91B6B2BB41E1327CC3BB6FA975D1235E18349EFD2BA6D0334D5E0C7A5BF3167D6121251AF78551F3592875952963133E02E5A5864FE2E8FDECEED775E83E3389822246DDFBA8F73CE390F8FCF22962893A86BA00A0811D8CB21A84A809AAA0C5F2C582814338B33CE38833D7BF648BEB691F66DDB639919344DC11142E59E9392DCCE344DE99B225E1E71241131A824A18826D1382D29654A8493BB786FC2104E3D4300D8301F4D77706C8D1F96FECCA811131931F47DA18FFB3871244E4156092D1AB5C31061C54C6842776D0E1D2CA354A2EB3E119EF68B42BAFF5815A61A22AFB829B90D9BE22B2A86FC02B4468DD11B36239A5D48A9E4A6A5126D6BC2B9781B374529C8C50E05503D5EC2C12C01468863C7ABA8C5C3FE4486A3BA8F2552835FB46B0F7BD0B04B1A13CFCE2721E7DBF98554FB02D4868238C5F5B1EB15129752D4FEEA6A36EFDE4365752D05C202BC1E8FCC8323F3E6A77993FAB4695A9FE68511DC2F749464FB2892DDAF414C9C802D8293AE06F1FBB2C4990639B82FC6CEAD65BC31681A0FDDD74DEAFCF324C259A83257F9F5C3346B5348CFDE8FF0FC8B8FD0B4793EBA27836ED83842A163B1983C026E9457FD04FCD9022C8398947A54C52011CFC8DA3B72808DD7078D9B16F2F4B38F138D55F2D9679F3167F6C71C3E7494060D1AF0CEA83779E5D59EDC7DEF4D3CF5D413DC7F5F17562C5F2D6B9A20634531BCB65CDB12DF58294EBB5ADA34E5DA0EEEBF1E5190DF902307E37CFDD56AC9A19712AD4D51AF7E0EFD07F6A26DFB7CD6ADAD1087317A4BBCD67E69FBE17127E5E47FF89FFA0FBFE25F2FB8F7F8470B6B8F4706767BE4ADF4C71FFD446191CAB80FDE10BBCD219584AF16FC4CFFBE2365A10C22E17CAC8C0FDB0CA129D9024A0F2DDAD407A3468065E0FE86522A1D95C574C493267169524AA27B3A93A87B6E5A29DCB2C4CA15EBA548FF3D575D7D05CD9AB666C992EF2829C9E1A69B2F9505AB122067B0A5AEE4F36AF8C4787D1EAF001C794F917EA8780C3F555555720D5B8CCD127A5B4683C62A63C7F766F85B4F3368D0938403724D258E9649B263FD1F7C32E913668E9EC9949153D8B5763BCD728AE8D0A8014D4548B9E0F476346CDA80507E0E86884B86D0D48450D72A899829CBA665DB763492DCB7718B76E434684DC38E9D697BDD9D784E3B9F3518FC501B6355B49A5205F6C5D29C4C40C609A287EAB1AD26C1E27DA58CFD75156B31B1DBB4C42CAC4FC6172290934F5EC386185911A1F761425921749F4E7E611E3E9F979CBC6CFC92177ABD067EC3A09E50F616C5C5B46E509FC639D9646B16F95E85C2804E28AC48F44C913263121553E4E58451258F5EF1FD3E5EEC368247EF7A8547EFECC7977357A2DB4102611F19FD24F775BF92B7DE7F9E311FF4E4C28B5B08686A4948AE65A86111F2BCB2CE11BC46B6CCBF86224E291957A8AECC70F06025BFAEDD2AC2D67154CD87AAAA20CE3A9D89819AA05D87064C98F41AEE37E5468FEFC7D8892F33E6FD3E9C764EA1F4F138969D44D77D74BEF072616635949D2CC3E333049C095CA5DAEF0BE3465B8FE4EC9AA649FB1EAA2B1CA64CF88EF7DEFE5C028B9F068D0A98F1E1684E3B239F152B8EF3D413AF646ACBD27DF61D992A399A74E73FE14FFD4FB8E6FF7DC95D95E3263A56D6B84F677FC3F2659B296E1061FE8289346E524C3A6EB173CB41C68F9A466DA58D46105DF30BC86D593687605845D1E2C41395E4E486C8CEF54B7EB29E54CAC44C1B32E1017C9E1CC9B76D143BCCA2AF7E60DCD8899C75F6A9DC77DF5D54574559B9629580FA520C3D4D38E24393786CDB0286B42206E4C1CC182046E9F765118B2670D5ECECEC086EAE64D7E5CEAA78F228294A0440040000100049444154EBB0502F8773CF6BCBDC791379F4893BA857129008E648348F0BF5ADE5C8BE237CFBC5B74C7CE77D562D598175328E27E55022D1B14583C6341591AB382B876CAF9FFAD93904340F1E893AE16036E1701E858D5B1090687A42F391913CB8C9E5D7D2F49A9BF0773C9383DE303552FF88C9FB3B25626FAC49F1DBF16A764BFBFE36A7A0366A22E7362322E7470AEAA37882D88A97B444CF9405E85E748F0F4BAA0749A1B169D96DCB413A2FB9E0618212ED4AF24314453C14853D349239689C9D4BAE47C6A8485B51155D9C6CAC4265CECC9FB9FBB61744CD7F8D5F576DA1AA3251E70815DB213B27C8ADB75FC5EC791F70F33D17925FA290A15CAE9D2463C6894422E2504D3CD297542A23E05670440455A5BC77E460942103DFE599A77BF0DA6B6F8838F52223478C92FE55E16E7E7F50D6C7C41127AA7BD204420E85F5C2A85A06C3038AE248BB1E7C32576ED5E1D379F30909ED6F5CD288A8D8422010923E98C4240084C41945853A9BA6F806CBC7C2CF7F60E50F1BF0E8117C7E83DE7D9EA7414395DD7BABE9DDFB557102F6539B0F4F5CC47FE2A6FE275EBBEED23B4FBCFDE2C1D2B2E9AF0D1ACBB6AD55847360C8B01E685A12092FFCB4643DDF7EBE0A2B654B241694A98E2C58864C26258B64E317210A3D81FB5BDA5BB66C61DCE839C46BC238662E6632874CB41E6FBE3683B91F2EA0658BA652967A40DACEF0DD372B88840AB8F1E6AB241A59C424D7D43D2174358B64CC4765198C183685682508CBC6A37B44DC708D3285C7D08421485FC4386D2589E9C4F085040C7E154BAFE5E6FB2E63F898DE3CDDE76E728A3368FE5A3192280868D235163F7FFB1BF3A62C66CEB879EC59B589FA02D853B2F3682D86DCC8EFA355613DCE68D1968240160D24876DD2A405ED4E3F8D7AAD5B50D0BA351901BC192EC4CC29A6C1B957D1F1EE47A877F31DD89D2F63B3D0E5138D9B932565A226A77526AB48001C291630E688A3F293C683271001799527ECC06B44F07873641E0BF0F87328ACDF4C409027EF05C5810469DCA080C25C0F3E97FD78E3788911C0967C58255791F3A2596C5B7198FE4FBE4DCFC786F3D6C019946EABC64CA972094B805A892F27CEDD8F5DC9A8090378E0911B09852D427E87943861C39039736C145527237578CDE390B66AD10D0BCB4EC85A191C3D5CC3D02193D8BEA59C3BEEB8A38E263FF8E083AC5CB99A850BBF1687AB625B1A0A3A2E25CF48E5C1238CCA9494ABA2CC64E49BD3484643D8996CAA4E9ACC9DFD393FAD5C46C7F6ADF1983AD99E30F1782DAA4FA6C5AF10973ABEE10D62260DBEFEFC17E64C5D20F69492BEC41839EA552EBEACB9D077183EFC3DCAABA283B61DFA608A9CF99FFAA7FEA75EFDAF17F7E9C9674E5698DFB91E375A0B679C5E8F77DF7B8370964E55550D33A6CFE5B34FBE9585D7F079FCB80287A268022C93EAEA6A745DE5C69BAEE2E65BAE63E9F72BE8FA440F06BDFA26BD5E1C4097879F60FDFAF55C79F585BC3AA827F9056162F11AD6ACFD99D3CFE8281452C3C1C4270B77E2582DC998A7EE5FA470CFDDB1BD94891FCCE2E53E83A8AC88C931E2B5255A9B1908F82375C2994BC774DD4B2C111515BB56B09AC0566244F2142EBABC23EE17DE070C798EABAE3D5B0CD8160754834FD7119585E3A54759B66029237A0D61E2EBEFB275D96FD827A2F8A236A18C87C602409F189327A9619806055945B46CD69AB33A9DCBD9B29F7ECA05346D7506F55B9C4EB8D92938458DB1EB3783A2A66417B7A6B07E2B142784E684F12A59843CD96405F3C9120796EBCF27DB9B4BFD9C120AC24514E534A224BF39C5F94D282E684A132941B569DA864EED3AD246D84049961CE72B24D7A84FAA1C7E14E73AB4EF681EBAE529C60C9BC4FE1D47283F5C41C0E32514F40A08E39C7E662B9EEBF93053668EE491276FC21B8AA37B63787C1992C96AC2929B9B12FD3352E6F37ABDC2A6C4295A49340D01B625EB6C60666C66CE982DF35FCB4B2FF5E4A187EF15FADC94DBEEB89EF7DF1FCBA38F3C0E8E812A0CC31146E10258D31C7443565500FDC7E64D7CFFDD0F3CF4E0133CFBF44B747FAA075F7DF515250DB3459D9673155BFA237D0EFB70053353522255D589D52AC228F6307DCA026AAA5312D56DBA76BD9F8B2F6984A4EE625BEFF0F32F1BDFCFAB1F1ACA3FC1A6FE13F4814DC767C562B6E7EE2D7F1CF8F1A9475FC749C3391734E5F1676E2350A892561C264FFA8C5F7EDC8999D4C9A44CC9A7201CAC474E5603B0751435CD435D6EC7FD964ABD7A05ACFF7D23878FECA7D3198D98317B388F3F752312F4844EC6D8B37707A507B670E6D9EDD074904080A68650EC2C268C9DC39BC3C65022F9E0F0E1AF53BAEF30870E54E0587E7124BA3C86D1942C115AD26288F9D29F08865A200AAA9740D0900557A52F16B693403332B837159C77417B7AF5BB9711A39FE7EEFB2F231049124D1C1240195222CA609E5039B9B38A65F3563071E81446F619C52763E77262F351F6AFDEC9EACF7F64D1E44FF865FE1276FEF81B353B0EA289D3C9CD18D4F71690ADE6E04DF8A93E1CA3E2401507B71FE1A0006BCF964398518D7845862A896AD11329A8D5F0DB11F2BC4514FA8AF0677C18522AD3A33E32653615FB6A481C8D9325B976A39C86E8E2D82AF6A658F1D556DE7A790E8FDC3C80C7EF7C8309C3BF64F5F7BBA991FCD1B2206D56939D67E2099CE4B4B38B9833EF3DC9537B71F575E75158DF47227D549CDC49746F828C1915279814902AE89A1FBF3F8CA22832771A1E89A4E9741A474443B74E9C4C66D8B6FD0FCE3AAFB9D4959B63C8F9EEBF55EC3ED62B8EF097637571EAB6B4676349677401713C29B9AF3FCEA5579CCAB499A3A9573F0FF7DF9B724B9037DF7A0D23DFED43202F49C69BA42A5D5B07E28057C163A7091160E7FA32DE78752215550A81AC3CEE7FF80EBA3D739D3862183E7432AB56FEF185E60BBFBC6EDDC40CFF049BFA1FEBC3DFFEAC030726545A96F6D0964DFB7FEDF9FC24BC01B8F7E16B78F2E907495AD5787C21DE7B6F2A9FCEF906CDCE16AA98474CD4CB687512DD8D704A4616D9E4DC0B3AF2FAD0FECCF9783A333FFC80BEFDBB0BA062A87A02E4184DF5B2F2A7D5B46DD742F2E5D3B04C954C5A67D1C26FE9DBB75FDDAF453CFEF8E3BCD4EB65DC6F51559CACE2D9677A928C1B3CD6A527DF2F592DC753774D4B161D54928934969512034D600A2D734426370C8F1C67E13206576031BC199A348FF0E45377307DD648DE7CBB17D7DD78261DDA1693E5B351AD189A9540492440CA2C87B7EF67EA3B1359FAD9F76CFD652BC7B61EE1D0C6FDFCFACD2FAC9072D98AF9DFF3EBE29FD9B76E177B7FDFC5BE4D7BD9BB7E37C7761FE3E8AEA31CDC7194BD9BF77160DB216A8ED462C7543C691F8E8846990A136A558C94173DE941911C578929680903A7CAE2F08EC37CF7E9B7BC3BF85D7A3CDA931E8FBFC4E8D7C7F3DBF28D24AA4C3CC20E744BC7ABEA127D0D611ABA44C8ABA48CD88DB1EF0F61D0EB2F10C9818C5585D76F53537B521C5B4A8EF3614B8DCFF068A229C8013277998C45226E9216075D5BE570687F353595AA38C81C74A510BF371B777D4D3389C7AB53531303DB278EC066AF8CF5BB25BFE0DE48F4FDB7B22E529B4FA7146A6BE384427E5053D8920AB8B9F2DBA35E67CAB4714C9A3C96C79F78008FCF41354C6CD9B580822391594A06E8A9084BBFFA9577DE9C8CAE66891D1ADC70CBD5B83FD017974B0F7B632E5F2FFAE9375B09F5282D9D5EC53FC9A6FE93F4A3AE1BBB0F4F3EA4E2BD73C5CFEB370C7DED13E25178B4EBCDDC70DB2568BE34E5159592DFFC2891798F289BBA2CB42E51D0433A2333ACA425674E914C9FC08D78911C5316AA064FC014A30A08D02C2C5397E85AC5D2EF5671DDB537A16B3EAA4EDACCFD6811E3C74D2492EDE1CD917DB8E1E64B704B43733EFA4204ACB3E9D8B1238BBEF885AA7283B5ABB7D49DA78901A432E518BEDABAEB28AA8925A1DDA5F92E5D742C1F1E3D87ECAC0289367A1DA86D2783AD54E20B5771BAA8A88F76BB8C374777A5FF1BF771C1A50DC92D4A915FE848FB311C117F54A9C5666AE51C015AB2CCA2A23446E5BE5A4EEEA962DBEA5D2CFD7C195F4E5FC092B98BF9EDBB351CDA7650C0EAA128584483DC86757BF3E256E478F2706A1D01AA46B69285DFF4537BB4961DBFEF66EF1F07D92E8E60DDF25FF9E5BBE56CF8791DFBB7EC13301FA5F48F43242B32646A9238E9383AB5E8CA49197319258D6C89BC853CDFEBCE3AC6F364F73BC489761026932FEB9041D34DBC3E55E87202BF2F88D7932D4C4AD64AD28454D226998ACB7CA5F0787489A40A2B7ED8469F1705640FBF4AD747DEA0CFF353D9BA3E2136E070DBAD77B0EAE74D7C31FF278E1DB458B7FA28C306CDE185EEA318FDF6877CFAF1F7F2F811FD7ABF234E00F265EC0971AE19A90078BD5EE98B8566C4F18752E4D7D3706F32B12D45EC46935A779A8499405575A93444D8BCF624E3467C4695E4D6AA660B0B68C90BBD6E27B70066CCFC96059FFDB4DF4C051FD8B17FEC3EFE89B67F2A20BBF3B2EDE8B8FDD15AF3EE0F677DB569CCE8F988ED8BA8D08B5BEEBC86488E8FDA9A14A3DF99C2D75FFC88F0229212BD3C42C76CDBC694A8E8D691152D462A5381FBDC05794D4D153E6F48E89A2E35EAD5346FDA91F6ED3AB166F56FF4EF3790952B7FE6C59ECFF1DAEBAF929D1324958E49BD730E458525DC7FFFBDD4D456F1FDF73F904C58B2677081EA465EC3A34A2E9841D33489340860550CC3A87B9D4ED9B8D1269D89CBFB36BAB006555551B4146EBF7C010BDD9722946B72E685CD7979605726CF788BB746F5A3FB73F770E32D9D69D63C9B60D896F3A3D2661ABF17023E4D84361758697C8E4AA62A4AEA642DB5C72A4894D7901295B8B6BC9663FB8F7070F741766FD9C191D2C31C97D70776EEE38F759B582FE3DEB37537270E1DA35C6AD8662A85D7401C480A85288A1505119A5492C27E9204BC0E0D1A84B8E8B2F662D4F749D41DC0E8F75F61E0EBDDE4BD760423E26C942AFC4113D3AE9139896393C01486E1F57A04B016A964A60E2C7E519735D5E02FACC54B8DD4F63F98309351A3461108F8A4A2701F575D750D2E657619D2AC999F7251E72BB9EEBAEB24271E2F6A752F5EEEFB6ADDAF78346DD6906EDD1F61D8F0C13CFF7C0F2A2BA2BC3372429D38A61214471A96689F42551574C342F7A48425D4E03A5DF73D43D6CAA31B758EC44E8559F3CB1E1138674A0AE593E3E1BC8B4EE5AD912F91930BEF8EFC9CF7C7CF3E1ECF1837ED38326107FF649BFA4FD69FBAEEEC2D9FB4133572C3E7F396AD99F6FE0FA4A3F0529FFBB8F1F6CE60A44866D24CFD602E8B3F5F8E4BA574CD43464428557141A4C842591802B24C268DBB586E6921164F629A6ADD779273B34B58F2F54ADC7254BD7A850C1CD497F32F381D4D1767204AE7D2EF7E62FB8ECD3CF1E443521209F1D9679F88112439EB9CB6A4452D0F0482288A2680D249277CFCBC620B2B96FD2ED1C316F533891B95BD0238C36393CA540A6D8B22F652373657284BA72CE9AF8A4BEBE3E9248A442E5BF2E90415346A93CD55B79CC1E3CFDFC4A8492F317E6A5F5EEC773B37DE712A679C5F8F769DF2292CD1F04B9E8D52834F95B15A19C15D4C0068A2E3E0F3E8024C8DA028E0AA038A63A3CA6E88417B55558E01E93DAA9DC1EB07D54892B28FA1782A292A81F69D7238FFA2A65C7DC3A93CFDE25D0C1FD593F15306D37BC023E1DFE25D00001000494441545C7C5D07EA35F7E2CB4DA1879328465CCE8FE10F5A245265384A549EDB32FF724DCD94C85B83430A7F4043512C62F16A796DE1158027130EEBD61C62F90FEBB9F8F20EBCF6E6633CF8E895C2C2AE66D8A82E5C76752BDC9FAB9D3269360F3C7C0B7DFA3FC64DB75ECAC38FDECAE8092FF1DE072F884D9CC259E79770C5359D84DE5F2B958F3DC46A143C5A21C9B88EEB382C999F74268978275C0761781401742D0A49D48C4A502D60E5D23DA28CCFA0B20A1272EC15D79DCEA831DD8884E1B3793FF1F9A74BCB1271F5B21DFB466F9286FEE9FED47FBA1EFDB5437B8E8C3F585B9D7860F2079F6C983D7305AE41F6EED39527BBDD4FC68C624A2E3475E2C77CF2E1621231430C37474A10AEA757EA16CB2D4378DC486D81658951A91A6565656CDDB699DDBB77F2FDD2C5D2D6C3F41BF03C4D9BD713F03B38B64A79592DB3677FCC39E775C4FD0EF48E9DDBF9F1C71FB9FCCA0BA9579C859BE3D55447D154BF18824FFA11E05351D4BF921AB1C710804B79C7CC68B8343E935609F8DD7E6924937F3124B74F1E4F004D3370E95C201090CFE2205454F34A3FF58400238AAD9EC01F8E52AF81C215D79EC2333DEEA4D7CB0FF3FAF0E79830E975A64E1BC1A8775F61F0E0E7E8D3EB311EEE7223D7DF702E679FDF82566D0BA9DF3828E7FAC82BD2C82FD2EBF69246415AB52BA83BE6861B2FE0AEFBAEA0EB3377F3F2ABDD7877CC20264F7FABAEEDD786F6E0C53E0FD2E3A507B94A0CBA6DC76249576C4C2586A2A724CD71708C14493B8A26FD4E094D36451BF0480EEB3AAC9ADA0A54A1A5A6782DAF780A059FAC912ED4DA87A1E6A24AB44C4B8DDBB634BE14D5BE5E51237ABCF80CA12C8744AA4222BC833F94E0A967EEE5A69BAF61F9F2E5FCF4D3722EB8F07C19E703A25CDF4DAB3625285A421C6C06576853D434CD5B344155354AA566EFDE5414F06793C998D88E89A6A9B26BF2B95AB7BBAF1D53A9130317CE5BC6A8B7A6086B90CF3C26B7DC7D15AF0EEA865419F9ECD39F78FDB5317B0E5744AFDD7D6CDAD6BF9AE73FDD83FA4FD7A3FFA6437BCAA6ECAE89FAAE19FFDEAC6F264DF806DD8127BADEC853DDEF964544801764C1A7AB18F7CE7CAC6448A24C50C0ACC9FB8A80CC230768288A2EEFA9758B27218BA2E21CC9ED5AF0D6BB7DE97C795B746FADD0C1A8004F1550FA9939ED33395FE3AE7BAF113055B074E9527CBE10575F7DB9445587B45065AFE45DA6446EEC00A57B2A652FE7EEBBDCFAB407C70AB1615DA9F46B19DF2CFC9575AB8F60A573F0FBC2B84E405134DCA8E048CEE04628276321010245F239BF189B6325B1CD5A743525FDAFC1F0C450B56A502A090413787C51A1DB710AEB29B43F259773244A5F715D0B1E7CAC334FF7BC89FE6F74E18D77BBF1DEE43EBC3F730053E70E66CA4702D20F07326E4A6F468E7B8E2112F9BABF74230F76BD8C1B6FEBC4B99734A76DC77A141607096583EE4F484EA8E2A827F185FE0294B40055D5BD021A1DD392AE495F35438E5154143C08F941717CF28107AF2728A0C8A02A8644458DD53FEF64C6E4EFA49EFF311F8C5DC48FDF6E452522B4D722168BD5FD2493DF27AF6360E801793F8DCBA4748F2542D30594348C48645E4A2A6EA06B7E2CC96FB1BD60FB71CC109A9225CCCCE18F4D9B4926139434284255653D4D01B1F455530D14C5C105B421E84C492AE1E6C889A8C2828F96316FFAB7723E98228CDD78C7990C187237AA86807835EFBC3DE758753CEBB63D0766ACE39F7853FF89FB56D7B57D27461FCF98DE07C6BF37F3F34913BE12BA08DD44F97DE685A748494E9C4E2A7CB76495D47A87D6FDFA884A58163B8CE328A452192CD3C18D7A0951831B34ACC79871C379A1E7A375868A5A83ABAABA00F348345DF0F922366CD84097471EA0B8B848009760EDDA5F38FBEC33C9CF2F44D70D3299A4184B125D0D8A912A4C183F95A64DDA72CED917537932C9D03746F04ABFC14C9D3A934913A7F3DAA0510C7B7D0C478F5482E3957CCCC1E70DA22A62F4B681635938828C80D727EDC5D115158FE611E354C07230D3E93A36E215D0B8D45F7112D862708A2694D69BC4F089F57B6A24424AFB9E2A347F2D46388E2718430BD40A28A37825BAF9C249349FD04939066F15F82A51BCD5589C44D36A059CD578BD96F4CBC4633854D794A36A0EA9640C55B5F108BB31051886EE91E701CC9429F323BBCCB1AAEA84C4032412EE7CAB58A62E63CC9128ACF2F9678B1932689800F11BD6AEF99515CB7F61EC9889CC9C3EEF2FC007FC7E838A8A2A71983E0C4393F5F263C9BCB8CF0B8BB278FCC9073972F8385F2C582C47C3279F7CC2A7F3BE221135B03311AA2BE0D7359BF9F4D3CF68D7BE0579F911194F4C809B96317965CD3275BBAA2A75A98F2A8C20E86BC88753163167E6429231134DC4CA071FBE95FE031EC51780A5DFAFE59557DE3A5E56E55CB9EFD0E47F4A3A5D37197FFD9FFAD7C77FEA87ED87C79D74020D1F1EF3DE4763FAF79C84AC355D9EBC88D746BC8C3FA2E00271CB1FFB19356206FB77D562A7FD689A018A89ED9898124D82C100AA66617853B8C6EB0B26EB00515B5B8B2151E064592D5F7FFD35CD5BD6170A77260A7EDE1E318140D02B54EE5EC2A1001E3D8CBBB946ED583ED6ACDAC4D1A387B9E38E3B382E2AF02BFD86B17DDB6E610D5D1834A44F5DEE7DE38D37B2EEB7CD4C7AFF13A292BB197A48C081002128000EE231C46A6C47006B9115CA2393D2E5B917C5CE1600E708688A30AD20F1842263D151751F280AA6939671A4494959C6268D23F9A7AD5A12553298761A5BC66E91115661CA9E96F793649C949C9392D7192C51F94D2789A63A72AD8CF443917E45850D98725D1DBF1142733CD24715BF3704E2101549510CB9B69D4E49B90C429E50DD672EE8DC3CB42E8A6A4179AF808A130A2B7EDCC447B33E95DCF57ADE19F33233E70E65E888E73957EAEA0B3E5FCCDAD57FC8F83C75F57E9F5F1C809D249E3C29AA72799D23363308C8BD346BD68C16CDDBD4095CE9741C77CDA64DF9847E7DDE92BCF603060F788FA1AF8FA651C366922E3D42568E8EA2C5F1FA6C99BB34EEE60F7871532C43D6BAFCB8C98BCFBCCB179FFF4E2AED809EA447AF47E8D7EF0E990B7867F81C5E1F3C76B7A3E75DBAE7E0FB9BDDF3FFD977F59FBD83FF57FF76EC78ABB69E51DC67E1D72B870F787516B11442BBDAF3CE7B83C92B100F2E86F6F34F1BE8DF77041B7E2B259550252A84C4407DB82AB36DDBE8BA82E135B124B773DBD53403AFE4ABF211A3DF1B25424C155D9FEA424E6E16BBB61F61DDAF5BB9E4D20BA95F9C2D40CA486E9E96C728382ED83C7CF9C577F25901CD5B3464E207D32522C7852D3CCEB5D75DC2F91776A475BB121EEA722777DD7517BFACFC9D3D3B8F0A5055C68C9E48CF1EAFB2E0F3A56CFDE300A99457A2BC47FAE94351437FDD034263055C924B7AA57CE30F8430254227446CD30C0F86CF2FE3B0F1FA7D689A8625629625514C2A56A8860EAA2A809407B1533B23634E0B2AB051751D45E6010DB98E2A7322CEC14158808ADF63E05872ACF0649FC74F5C04C2402020A94186742641282873292900A20178942CE2551A870FC4387A28414D952D6333EAE6DD36BDE8C2587EFC61254D9A34E1D6DB6EA2A87E88DC7C0F8D9A64D3AB7777FABFD2938B2F398F366D9BB0AF7437EE0F4278BD7E0201BF8C07D96C3C9273FF451C4B4BA46DC391238748656A244FBE8BA79F799C54BA865D7B3673A2FC20B7DF791DAFBDD18F060DF3306D71E6C25C52027A5555C4198448C41061D25BD7DF9152235EF3CB3614C74741490E2F0FE82102DA1575F47ACAD4EF983BF7DB3F1C2770F3AEFD93B74947FE25FED47F895EFEB593AB0E8D4A6C299DD96FDEA75F3FD7EDC941E299E1CC731B327DD63B14D6CBAA8BAC95272DDE1A3699F973BF2715D349255574CD87250A6D325553B7F81EA1895821898A2159CC003B77EE64C3A69FE9F2D89D7586572D259C9F56FC463090CBB5D75E4D65CD1102E134A12C0B37BFB5843A6EDDBC9F03A5C7C5A8EE11857B3D1B37AEE7C187EEE7AAAB2F45F7A4716BCCA12C1BCD534BE78BCF2037A790BDBB8F8BB1EB12B54BD9BA650FD3A67CCACB2F8FE1F9E74632F48DE9A28EAF201A5305A4216AC5F2348F069A493C55257B2D8E300A5DFAEE288A801C3158558E4FE28A462E5D77771D431889839D915DC41C8FEE1706E3C3A37B05A87E7445C38D74AE73531443E607FCDE08B522E0990260C3A7E148644F65E204237ED25692B41DC3272528D30586A310F2E5F1B3D47D5F1F3091BE2F4CE095DE93E9FEF830A6BCFF955C374032614ADF12949D3CC4D9E79C4E5E5E0E017F44A22C75EB60DAD5743AB321BE702D77DE732DE25B983C710EA9B89778CCC275AC1EAF4632554D24CB4B38E2C1F088A330A33852D6F24BDE7ED9D5ED1931FA39D9BB3376520FBA3C7105DE600DE12C0D9F50755D52119721205BB4362DE32EE4D75507A456FD2E1BD6ED95F6540A4BBC8C7CEF556EB8FD2C9212B8070F9ECBB8319F2DACAA0DDEB87EF7075BE5D47F99BF7F2920FF75569D5D87E68CD9B06EE7832F3EFB467AFBE6C334681064FA8CF7B8E2AAF3F08A173F2CF5D1F9F396306BFA57941DCB0858C3684A084DF3E22EB0A22862C00E861692DCC9A14D9B564C9E328E8B2E3E478CCDC2FD5DE89F7EFA91DBEFB885FC825C61B20EAEF7F778DDF3329C2CAF62D2A42922D234A763C74E7CB36411058511CE38B39D942F8E13087A4824A3D84E520CBA06BFD45751531251D3549C8CE2FE939D0307BEC24BBD9FE79CF3CEA7B0A83E478F1F63C6AC99BCD0E3190E1EDC87A65BA064242AA9E862E99A6A08D5F54AD4D00474D29F848147C9C6AB67815060118E894BAE6765543402126143B20748D566B0A4CCE3981A8E44525B1E8557A32A3217321FAA62C81C28029802018921BB0753EAD3BA44FC9A682DA66D8A63D29046C5992451751FDF7DBB8CA95366515D9590F177A075EB963287ED24AF5C2175F9C19C387E52FA69A3280A3E9F47E6D4916B9824052DB9B9B9323607CB8982922018D2456DBF8ED5ABD6E3322ABF371B4DF5E14805C17D3C595E2B6B655376A292ECEC5CDCCD14E712086A08491135DE4B6EBE17974ABB6CCB5112926F9F40D3342C2937DAA64F1C849FAF3EFF85D7074DA0AA228DD7EBE5FCCE1D1838A407679CDD803D7BAB19D07F120B162C999E36428FED3B3A6EBF7B9D7FA5FD5F11C875F3BBE3C09C0FD72EDF7BC9130F0E2EFB7EC93E9AB782E16F3F4AB7676FA55E71B62C58868F3F5C46DF9EA3D9F8DB3174259F74D25D5C053722ABBA463A9DA68E3A5A1931E420EECD20E94C8C4953DEA37E438FD42C2FC23433844339F26861E85E0195970D1B36B0FFC04EEEB9F74E8E1FAB62EF9E839C7B611B1A360D8991E812912C5C1556421B86D7223B4F67D69C515C7BC30522824D253B3B9BB3CF6BCBA55776A44FBF87C5A0BAF2F6BBBD1939AA37175DD281BC7C1DBFDF116334B1E5FAC9584672523FBA9DCDB6758719FBD66C06F71ECF8477E75153619111C14F570275A0D69C208E69600B13B124AF0E1A5904F4089AE545B441F94C138007EB9C42229E4133746A62716AE3B638AB0055D508C82254D59A18812C34317A4B5149A46CBCFE2C8E9F38C9D809E3F1850C86BDDD87675EBA8E8143EF9312561786BCD19BFDFBF7F3C6EB2331D31ABAD0EBEAEA988C43935D4555C1BDDF5955F4BF466845C6E9E5CA2BAE222FA798516F4F60C75CD287210000100049444154F65274C9B313C2A674259780B744C42C8D653FACA520BF01F50A9B61657CD2BE81A145643CA1BAD7EE9D632E70DD35759D6F26ED904979387E08BA3E32981143670AF328C4714CAEB9FE7C468FEBC9051735E1907CFED823BDC439FD32DCF486BBEDD933F204FF829B4CEDBF60AFFFDAE5ED27A6AE4AA4C217BEFCD2F0EFA74CFE1E117F4568BA82A1C3FB4B94685E17A92A4F98F4EFFD3693277C2A162ADE5EC9A2A2322E80F3A268101755D6CD2D83212F69A193EEAD970F3C742BB7DD7995186E1A55CB9048D6120A85B02C47A25E9279F3E7D1B04911A7746A45226E515519AD8BE669B31A5D289DAB98BB39B9A23AA4A4A0190EFB49A6AA244227D8B66D1BAD5BB5C39648675A31A1746502F614120069D2B484071EBC1337F23B76869428EDA9649282BC22F6ED392EF9FF3006F61FC2CE1DBB4844132C5FBA82C71F7E9A05F3BE21935605A061366F3CC48733163165D25C517617316DFA277C386BBE3CFF8A1FBE5F55E7744C299D790D9FCCA24A2C9AA267CF971931620CA5A5E574E9F28280E65734DD8F6D21FDCFA0691E503D75D7D82D797EB4D61601F01E898836BA374ACA3A8A4D95D4E30B79EEF96E75605EB1E26722E13C766C3B50779E3BC71EA1CBAE425D777386A39196FC7FFDEF9BD9B76F3F435E1B44E34625F4EED587F7C74D65C36FBBF87DED2EE67FBC84A7BB3D4FBD7AD93CF3EC63C413B5C226743C4610F7564F5DD88A2A1E229D32F1489F752528CE2D2D695380258BD748DA32888A0A5304B05C0C8F832B420E1FFE18A261F2D9BC1FB9F1BA7B33E595D68B5B4AA7BFBC7BF79814FFA2DBBF3490DD39DF7EF89D9D7FECAFBCE69D91B3060F1BFA01951251AEB8A635E3DE7F830EA73646B115ACA48FCFE6ACE0B9AE6F70F48049D057444D3C2ED146C523028BA3A8644444F2FA543192046DDB34E2FC733BA1A969344D8E9347B77C15F087C5601D2AAACB4420791E45CF886A7D549C4280860D1B61E85EE26EBB9A82A29A98664ADAF38BC12AD28E26C71E26994CD1AA65BBBA88625B06BA3003575DC731702C0F8EAD031AF1441AAF2F88AA69949557F1D69B93D8BAF5108F3EF92093678EE49D712F3376E2709AB568C3DC8F17F1FD77CB89D540AC2A2C2595157CF3CD6A3E1731EEAB452BF8E893457C34E72B264E9A25203B2ED7F4904C45A5BF6A5DF4CBC92EE6E4891A42FE6C22FE22B66EDC2799B68AA1802A345B4470FC9E006652E3C09E04B619A649F306D86A144551B02D5580EF883352B8F0A2B368DFA10D9F48892814CC67FFDE4A11C36A711CA1D3B69C4B0245E646513470BC02A6C57C38730E454501060DEAC1A91DDA4B9D79256F0F1D4FFF5EC398316536B9D9419E7BE14E1A37F7D4390E943496ADA0191E2CA7461E6332D7B5E2C80CD2519D58859F316FCF63FC984F65EEE2B8397FC3E66166CC7E9B7BEE6B475CE6E983518B183E70D2E69A9872D9EED269A3F817DFFEE581FC97F99F676D2D9D39E8ABAF97DDF34897E793EBD61EA461239519D306D3B5FB7DB8B70D3A8E2579560DCF3F3390D9B3BEC1507224E2294283330244AF44638BB880D017F4E1085CBD2EC0C5F84C33899B77BB800B8503F299C9B9E79D21F43722569EA2A6A6824824842E91C192281A0E07B1C4F2BD5EAF744D15B004706C0397F6EDDD7B40A865050B162C64C8E0379935E3537E5DFB8728BE169A1A12D07B25528347042DBF80D8B691F7FDACFC698DF4BD92A79E7A8A8B2E3D0FC39B46F5C4C8AFE7973CBB07858585929FFE88A21894EE3B4A7656018307BFC63BA346F2C6F0D7183B7E74DDE38041FDEA40664A394E9528E6824B51349A356D21634FCA38B2712487AEAEAC95FE9A02340BBFD7236350251F3E89DFEF1775B98660205B9E7B51140724B27ABD3E7403DC7BAB5D9671C6991D314D93766D4F91F9B5C4C9AC94B1F9F11821716A36A160B6CC9BEB48FC184608436AD33649DC7C79C8EB03C4690DA5CB230FF2428FEE0C7DE355DE1B3B8CB6ED1BE22835D84E02A4D4E62AD2C83AE932EFD1DA14919038E71A85DF7F2DA5973880EF97ACC6961C391236B8F7DEEB9936ED4D9A3451D9B635499F97DEE1830FE6CDAD8DEB971F38326725FF05B6FF2240FECB4A6CDB39F7E3037BA2CDBB3E3678F1FCD99B70A9E1D33D2EE0FD197D68796A5028608580C6E1A3A94BEB72CCC3BB62B8007250F1074328AA2E86A2921103A8AC4AA26A41F1F64192A2E6C6E2D5227C8539F7FC53B9F2CACE627CA060915710A2365ACEE1C307E4DCA450F5939856BCCE801DCBCFAE9DA544457032D31EB66D29A5A4B8619D48E6E670F3E77DCD9001EFF374D7414C99F8312E5554159D6432296D99D286896DFAEA287158945BF79F4C29AA972BED27C4A8E3A0D65250CFE0C69B2F13E57CAB8864FBA53F5EDC9B443CBE2445F5833492BCBDA844A759AB089DCE684261BD809C97429348AF48E4771D55A3C6C5423F2BEA1C48BDFA051C3B7604970A5BA21D587FADEDE6E6F9499B551448E4747F5EA9A2A246E6208423404EC453D2E784CC9789E181533BB5C5CD55F3F2F244F5BF86059F7FC1BAB5DBA8ADD230B41C71A0AAA8E04162B118C78F9F1041CD91F302D26F0FAAC7A2A449846B6F3E83CBAF6DCFA967156369B56822340602214CD32214F6811A93F54AA33859184A31EBD71D61F2075FF2CAABE328DD578921CEA559B302860CEACA4B3DEE26E8810D6B4FF0E4A32F3BDFFFB8B5DFC68333EEDD737CD609FE8B6CFFA580ECAEC9FA1D538FACDFD9F0C637DF1ADBF3C59E6F3A878FA638AF732B264F1FC9635DEFC111CFAF0A2DDBF2EB6EFAF67883B7874FA6BA5AAB134612220E59968EC7E7271409934825B1A43EAB280A59D9213A9CD292E75F7892F3CE3F1D4513235233B46CD508C3A33373860031EEC3BD97D8EFA98F95CAE6A3998BE8F17C5F2937ED12C3CD66ED9A7575FFF6D06B6FF41583EBC1CC5993247AF42237279F9F7F598169A5EA006C18BA442E93ACAC5CA2350EFB4B8F88227F81D0CA24C9542D124CD17447FA162795A9E6F433DBE3C898366FDE4A55CD71692326D1CD8B6E803FE03AA7A4BCD649A56B04004939DFFE2B506DDCBBB7F2F2B34926E3288A42E7CE1750535B892D74D9D08332A51A9A6AC8E74914294B35695624E3B50580C771EF9CD32522AAD221F7D16521EE31D93961344DA15AD8CA6D775C4B38E263FCB8C944AB6DCC5480785417812A202C6225878F1EE69CF3CF903EA7C42DA6C98813B4F5147E2923295E135B4FE38A90AE738B892E60E87E6AAAE3189A47DA52A54D9D8F3FFA81616F7CC0E79F7F8FCB1022B256575D75A1309E51DC70CD05846418E346CD12FDE1A9D2E395F11B771F9D324C06F62FF4F7BFEEAAFABF3EE45FF18841F6BA9D93DE59F1D3E6D39E7C74C0BE6F166F25288BD9FDE99B9932FD0DDA75281043B5A434E3E5971F4BE9FDECBBAC58B6035DCF17B26690115AE8DE29A54809C872D220066CDA2951762B055C5E31EA7254352EC69A2410D2B8ECD22B59BE742BC3067FC4375FEEE4C76FF6F3F6B0F992ABFEC079E75CC6E9A79FC91601994B692FBFEA4C346F053945092279712EBEA22D6FBDD35772FAD7D08C0481A08E7BE752389C457565929DDB0F515B9394DCF334016EA51C630AE01C59145BFAAB4A5EAA4A5FC0D003C4A269DC28E72AF14849CA9472532C6AE2DE0EEA0A5CA04B9F35716616B6F076555550355BE6C68B29634E2462124DDB09CD8ED689628A28E066CA4FC057208E4543557589F21192E94A517B4B310C43C09C40736F304191E7A9BADDEB3504EC2A2849610C5E060C7A1E17E88F3EF234EF8C98CA375FAD937AEE3B226ACDA6E3A9EDC4499D872EE982ADC89C7A1C89FC696139AE53F31095FE830FAF2F8425CECA4CA9043C7998493FEBD79632B0DF5849A116D7FD5CAD829766CDF3E8FFCAE38C78EB3151C261E58FFBB8FB96C14C9FFEDDC448A8E4EC5DFBFF737F248FBFD3A6FE9DDAFDA76876E7E10F372E5E36A259BFBE237ABFDC671C660611B19AF1D1ACE1DC73EFCDE8865567B47B761FE0F581EFF24AEF111C3B90C44C073033069AEA4593C89211103B6424AAC96BDD112064F088F12653356445BCDCFFE01D74E9F2105BB66C63CC98D18C1CF9163FFEF80337DF7C332FF6EC210050EBA24F6E4E3D1A3468403A13C5B46A518D18A9CC49DC1B47FC219370962AFDA9AD0348526AAE1E8F8F9D3BF64A1F0CDCA8849AC4CDF55DDAEB464C5BD88323F9B7FB5C7088AEF9D05483FDFB0FD2E3855E3CFEE833F47B7930AF0F19C9D0D747E14676774C6ECAE1388E804D93F64C19975F1C9B2235EE5A42A130BAEE11C7B6864C5A15C083695A02F6A044F10CF58BF3A9573F9F6FBEFE11C13D5E4FB0EE9AA9A42350F6E1F76551555523E388929B1794F195E3FE5EF9F0B706D2AE7D4BD6AE5DCDB4E953C4111CE0FEFBEFA14FDF17282C0A0B4893B8B9AFA23878035E7C412FA638D1ACAC2C12C99444700F3E71B4AA93CBA1BD51DE19369DA183C6B169C31E107A1F126DE3969BAE64C1676F73EB4DA7A32830E1FD85F47CE9F5F2F55B0E76DB797C56D7F5BBC794F15F7453FF8B8EEBFF31ACCDBBA68F58B86487EFF61BFA977EB368B71808BCFCFA6D4C9BFB9AD414DB1308A4F06961D6AF39C48BDD4733FDFD1FD9B9B982745CC3356ADB494A948E8B5167C4A84D54551743D1F08AA06513C3BDEBEBCE7B2FE183A9AF3068D803F47AE54666CC1DCCA35DAF45D1E2D4D6D6F2C7C6BD12219A928C1B684A08AF2784BB6565FBA88D1D2395AEAEBB068A8D47C4AEBAB6EBA2A68ACFE7730F455574E903F2E84397FE624B944AFBD9BEF5208A44DBA64D9B49443409F823D4AFDF90602042F98918870E4804953D1153716C0F6E5EEB02C6CD8F357148E150163E6F0E5515293C4688268D5BB269E376394EC1E7D731ED5AA2B132744F465E6B3CFAC8931C3F9CE1F3792BA8AD11EF28D15F57C3A884A9A93225A7FF59C6A053AF380797B1185E7182118BD787BDC807535EE7FDC98345791FCC3D0F5E4A286C898388C97C78640CAACCAF4D2A1E231A2F93731D89CE55D88E1C93F172EC5086999396889A3D8E55CBF7505DA1C8BCA87577CE8D78A70743863C80DF036B7E2AE5DEDB063A133FF8724C7975BAE3AEA3533E9003FF4BFFA9FFA547F7DF0C6EF7EE31A96F7F19DAB477BF372F1F30709AB36F6F5228763D468D7E913E7DBAD1A86101118946278E56B1E0D3EF18D077240B17ACE6706912C5CC2550472F1554C523BB4E2C6E4A24106049A4D67413D588935BA072F679ADB8E0A2F614157BF1071D317C4594EA6312FD6CB66EDBC8638F3D56F74F7FBAF5DEB2A31627CB32A84E16017FAE444024BA79EBA2A34B7315D524BF302CE08C0BB575C4D0BDB2EB0230F52FAF1D5F5DA4DABA6517D9D911DAB56B2D75ED14050545F4EBD79B916F0F63D2A4098C1F3F96B7DE7A8B0E1D3AC8352CDCCDEB3370300538695CE7A1699A085E55188622ACA1B82E07767FC1D2A5E08E63E39728A988937155E9F3CE3F83ABAEBA4E98CD677CFBF52A0EEDAF2593F4D79599DCFBD3172FFE86566D1AE3E6D30E696AA327E57C158FCF12312E40FD922C799471528DA3C4E5FA19E94752C6AE62D745FF3041D129DC5AB965EA5495A758FEFDEF3CDBAD3F73672DE2F0A172EC8C492BD127DCEFA78F1DF7B4A437AD890B0D9F3EF56B9E7FBEFFD62D9B0FDEB571DFA4E7F6977F78947F83ED5F17C8FFC1C5D9B267F20F23C73FAA3EF9E4A02F860D9B8B5462B8E79E8B0FD52089000010004944415498377F24BD7B3F40A3461E6CA1BDC95A98346E213DBA8D63CC886F28DD99C6500BD0B4A0444E45C0E44751FDF2A861DBA644691B55934E393A9A1A90361489340E0E96E495617AF77F90871EBB92DC7C8319D3E7D0B7D7285E7C662CFD7A4E65DE476BA938EE95F6EB0930A55DC5C015AA1435CD9967B7C5175058F6E32AD2495DDA5571C52543F78BF1C381FDC7F979E56A4E3DAD0D86E4999694BE34A1FFBEA0893F9C42F30A55F7BBACC192BEC4A5CF16BAAE934EA7501407DD70FB98262CAAF8E1A3BBEBC0D6E9F43632C694D0DF23A453B6382E19A7ADC9F56C34D10D50E33CF2D81DDC70E3B54C9DB480977BBD57A7BCF7EBF31623478CA655EB66B8B73FFA026999838C44E780CC13B22B2818F2A88A73CAE0F5FA65AEC0CC24F0182AAE31EAAA4122962215D348457DCC99F11D3D9F7D9391C36792881A288A424E9E87A79EBB85D9F386F1E28B57A2CB89F3E62EE7AE3BBBA7DE7E7BC60BBFEECE74DC726CDAA7B21AFF367F3205FF3663FD7F0CF4FB5FDEBCE59BAFD6E6DD7843F79AEF966C1203817B1FBC80858B3F90A879178D1AD74775546A2B4C962C5CCB335D073262D854B66D394C3A690815CD92E806AA804E5575540D315A934CC64241C310E519C514C02409040D5AB42EE4CE7B2E1751EB4D3EFE6416CF3FD753EAB7AD51E5FC8FE7CEC792FAAD2360511405AFD7357653286D54406C8B4A7E06F33EFE923DBB4EC8F141A1E78EF441955DE1CB2F179216205C7CE9D9727C4CC066A2280AEE4D1319B3061774FFFF3D25EF5B20911891F5E489382107BFD4877541C3C98A63756DF8FCAA5C47E7C4B11A19491E278E64D8B1F5041BD7EFE1FBEF97493E9B92BC1EBA3C761BC3DF1C583757C52545346E524CF7A79FE08DA1AF8A4348CBB513787D1AAEE3B12C5344C218EE3C05023E01B3F397BEDA0E1ECD871408643CBAD06A3FE547143E9BBB822EF7F7E4A3195F72FC68158668151EAFC37D0FDD264E7732DD9EB945D80E6CF8FD000FDDDFCB1E3060C40715159953361FFA7834CC7307E90EEFDF6657FF6D46FA3F19E8AA2DA32ABE5B3521EBB917DEBCA5CB2303D9BC398EC70F2FF5BB9D49D30671DF8397A0E9B5A862F47632C4CA1F76F2D20B6FF1C6E0096CDCB80BDBD170C52629330B10C5203D5E01A157229F4946A2BAFBA5005DD7C4F03364CCA8B4522B40A9C2CDA92FB9A203AF0EE9CAE0A14FF2FE948144724C2CA71A454D52517954DA4E4994F48913D0B8EDF69B716BD1AF0F7E976F16ADA0BAD216601DA76FEF21AC5CB90CF79F6139E5D4E6D2575344A6B84439431C8981C72BCBABB8E075F7046E7F5C80A3FC5F76AECAB17E61017A5DBFABAB2B49A793346CD818BF2F9B195317F0D0BDBD2522BE47DF172730A8FF07CCF9F02B52A9948CA50A5FB89216ED75FA0FB997FE831FA067DFFBB8FAFAB3640E93787C192C2746345A2BCE2D85216AB4C767CBDC2449A6AAB1AC945CD3C055D453091DC3C9A7EA989F51433FE39947DFE693196BA829F34AE6EFC3E7B5B9F2DA4E7CB1F87D5E19782B258DE0E85178A5DF78BA3EF6EA6F1BD71F3D6FCFF145DD36EC9DBE8B7FD34D56FADF74E4FFCDB0771C9CFDC5A78B87285D1EED39BACFCB6359F36B29258D757AF7BD9F2F16CEE49147EFA04894D57432412A61B3EEB7ADBCD277187D7A0DE3FB25BF517512C9D9B2A9A95430D31E147C126D32022C4500E511DAE843D30C144593D79A00CC919C3A0A5A15BE508236EDEB09C06B258F9463549BACEC30B6442AB794943113141466F1D6886144B202A2C48EE5F1C71FE5E57EBD45208B73C7DDD772DF03B7E02AF08AE4D4A9540237C2BA51B0A626CA5F361B24BFADDB054AFC379B699A72BD10E12C1F955527C4919812E914E9BBC989B243141616D0A06131975C7C293D7BF694F4A32F5959115C47A56871DC9B4FB2F310E026A50D0D376AC6E335D27F5BC6ED9563C3181E05D34AA3691AEE665B3A861E241ED5243548B0F1B7230CEC3F8EC7BABCC48FDFFD2673E991E89CA1699306DC72EBB5CCFAE87DDE7CFB79720B55368808397CC47C6EBFEBA99A45DFFEF6C4AF3B9B9EB3F5D0ECB56EBBFFCEFB9F40FE6F567FDDE6F75F7877C2B3CA934F0C5CD3F3C5B1A43250DC1089D0D7F1E997C379BED76D64E5405A3E88557BF9E3B77246BDF531F7DFD957F2E92564624564E2B9C46B75518C73259F45C4A70C75651C53F244332411DC0539D84E02CD1317EA6C71BCEC00866148A4932866829951EA2295AEF9E57D4DC061D3B643FDBA1FC69B34ED4DBA3F7717FD0776E5EDD17D79F8915B49A4CAF1F93C12E52C142D2D0E41435575B2228230C7C0BD8F1B479747D951A06E57713787A428C395743ABD25679CD506CD4889C0E6A3EF80479933FF6D860C7F8CA123BBF162DF3BE87C692B29259560D90989A63AB66DA36B5EA2B549DC94222302543A2D8EC01BC1B1649C52C78E46A3D217A56E2E2C491FCCB417DB0C714284BE2FE7AFE5F9EEEFD1BFCF7496FFB85BCEF1E3F36BF882712EBDBA25733E7D93D7863D44C7337288C660E6CCE592F6F48F4E787F5197BD47D4929DFBA74D8641B63B8E7FF7FD2FABF9EF3E0BFFDDF8FFD835F3DC77C63FAB5C79E57D2B277D309F8A328992F9D0ADFBCD7CF9E56C894C4FD1B041319A6A08243CF21864C1FC1FB8FF9E67E9DFF76D56FFBC9D93273212BDBDE86A049500D87E54C52FC7EB7580B3AC0C86A1E34869251008A0281A6E7DD72B6A724A12464551505555A8AE89BB295AB2EE468C7AF573B8EAEA8B39FBDC0E75A28F5B1AF2070C01D25F1840BF579EE7B91E5D48A56BE4B4FFCBC66599250DA06E779FBBBB269F2B84C34154CD16FA7E235D1EB91FDD40CEAD15C036C4174C4A1454C4E154E3A895A4AD93D84E1A572C334D1BF9449C9A2D0C20845784AB50481C95E3C8383402BE7A24635E197F16B6E91390864946FDFCB2629B44DF77E9F1EC6B8C7BEF23295FA585A63BF8833AE11C0F37DF7E19F33E9BC27BE37A9357247D49C1E489DF71F34DDD6B870F9BF0C291F254B303C7A6CD282B1B1FE5CFEDFF9E01F5FF7EF6E793FF6106D66C9AD3F999BE7728D75FF5E4EB435FF988B2C348A455E8DEFD5A167EF3266FBDFD22CD5AE6D4514ADB317173E5CD9B4A19FEFA24BA3D3698D7074EE2F75FF78A58131583B7049469DCFC3410F00888BD2413196CCB10C0233454A2AF472316AF2014D1045C262EED35743F6E6456151D17D85E4F48DA42CED7248227E4984CDDFB998C83D7AB61F86A292A51C9C95788254EC8F504098A09A8B2EBB2BB8FEE2ECFA5FE1BAD95CF255AEB9A4F1C8C8323829BCF17C0FDBA21228A45632705D8515CDAEE52764DF5A2E0C394688B447BB73FEECF039B661AD34AE13E2AD2D7DA2A05AFD680F2E316EB7F3DCCB8510B78E4FE41BCF9FA87F2FA08278E5832E600E1DC346D3AF9E837F85E167D3F8681AF3D4803496B0E1F80A9137EE6AA4B9E3BFED6B0398FA62BF406A5473F1E7DECD8B43219C49F7FFFDD0CA8FFDDEB3F5FFE4F6660CDAE2903FA8F7840B9ED8E4706F7EA35980DEB8FE235E0FA1BDA31F793114C9F3946A2F5039434CCC2ADB32A92875696D7B26EED165E1FF42ECF3FFD0AFD5E7A93AF3E5BC1B1830992710F562A80A6E4E0986E34CB2129B9772A698AA3C892E712A56CD0340D09702492C22B058C1E8F8E9B371B42C31D47A9EBA9A2FCE5D17DCF96E8AE196952992ADC6F07B9F780FF252FAE3BF47FFA3FBFCF05654A1C4A02210838524AB32C0BC771642C69710E5EDC1B525CCAEC3206100792B625EFF56399BA38219DA0BF1E9A132693F0E06482D48866F0FDD7EBE8FBD25B3CD77D106F0C19C7774BD670F8D04971021E14611A59B961EEBBFF4EC68D7B9B391F8DE6CE3B2F2112814347E292FF8FE5EE7BBB96BEF3DEF4670ED6986D771D99366DCDEE312EC5F89F8EE1CF37E14F20FF6F58C1CA0DD3077D306B90F2C07DBDBB76B96F547AFEDC2D1C3E18A7555B0F2FF4BC92F95FBCCD8C0F8772DDF5A7D3AC593E5EA9D76604A055276C766F89317DC2529E7C60184F75798BF7DFFD82D52BF6B0677705478E46C9647414252820F6A22A3975CF4DCB114A9B41F7DAD84A1ACB91E71E15DD6360D9368EA2A26A1EA1BB0A96505ED34EA1A8BABCE793F3FD209153C123EDC97B2AF29EB4E7B820B5EA9E6BAA4D2615C56BD8783CE23CAC6A7411CC048D026C0B5522AE29F9BA1B7D753D240DF848673268727D473170BF6412ABF2B07D5305AB9795F2E1E4A5F47AE61DBA88D2FDC17B9FB041D848F549A8AD34D1A5BCD5A65D03CEBDA8156F8EEEC5B72BC6D0BBDF8D9CD5319B9A43F0DBB2329E7B7CAC73C5C55DBEFFEAAB5517FFBC7E62D32DFB268F3B706042257F6EFFCB1990E5FD5F1EF3E701FFDD0C6C3DF0E1C4595FBDE87D73D8F896F7DFDF7567AF1747B17B5735393970CE59CD4461EECDA7F326F0F1C7D3B9EAAA8B2828080B406B71F34ADBD224325548AEFD034306BE438F6786D0FDB15778B5FF3B7CBD700DC70E9824AAC3A4A321DC3BCAAC944F70E597DD2B6AAE4E2AEEC82E60340D3C5A08F71E67CB5250551D4D33005D402879B8E93E1A64D28A5C176C5B95CF04F8AA47406CC86B841E8326005504F096A94A84D5B0E5B9A68404D05975BBE664632503D21F3F6A261BDDCEE558698C6F16AC62CC3B1FD2F5F13EBCDC7B18321752EB5E24B5EE4324A2693266129F4741534C2EB8F04CDE7D7798D4E8DFE6BDF75EE4EA2B5B13094155150C7B7D3EF7DFFF5C6D972ECFBFF5EDD2B5ED771D9977E5B67DB357F0E7F6BF3503EEEAFE6F9DF0E7C1FFFF19F87DCFF8DDEBB67CD8FADDF12F2A77DDD2EBF19BAE7DB576ECBBDFB2F58F5A898C48A4F6F2CEB8C7F976F9183E5D3892675EBA89B33B371501C9100499A0F8D0323924CA436CFAA58C09233E97883D98076FEF4B8FAEEF30B4FF2C3E9BFD1B8B3EFB5DA2F75EF6EFAE255E2D204CFB05D45EAC9481DF938D4FCFC650C22896BF0EF0983E744275EF7BB52CA1BD4141AD0F5B4A634EC68B6A07EA3ED7F52CD2E90819AB10DBA92F202E1210863972C862D3BAA3FCBC7C27DF7EF11B0BE6FCC27B4367F3ECC343B8E7DA1778F2AE018C7DED53562EDE4EF99194446687683C412C59434EBEC6D91736A3DBD337307EE2CBAC5AFB2153A7F7E0D22B8BC4012163883243C4AB87EE1C90BEEECA07E64C9BFDF169CBB78E89EC2A9FD367D7D159DBF873FB0FCD80FA1F3AEBCF93FE8719D8B46FF294853FBE167961C0D5CA1DF73EF9E2C5973DCCA4A94BD9579AC2FD21BBD6EDEA8948760B93A6BCC277DF4D64FAF4B192175E4751618EECB98443026A45964372D374CAE2C0BEA3FCB4622D33267FCCFBE33F62F86B6379BA5B7FEEB9AD1B77DED695A79E18C08097DF65FCBBB3993979010B25FF5EBD622BDB361E66EFF6724A7756B06FC7490EEFAB95281FE7B8E4E6C70EC4EBDEDFF45B293F2DDDC8375FAEE1CBCF7E66D2C42F78B5DF7B3CDEA52FF7DDF32C8F3DDC8B3E2FBDC150B9E6E851539931ED13967EF70BFBF61EA98BE21EC32F74DC27B9B35774813C1A37CDE7E65BAF94B1BDC78F3FCD60C6AC213CD1ED2E2EBCB4356E2A5F76023E9AB18CDB6F7B2273D7ED8F7CFBDEBB536F98BB704760C3AE8FEEDB7578DE86FF6132FF7CE37F7B06C472FEB7CFF9F384FFC50CEC3E3877D4AF7FCC549E7CF60AE5D65B5E7CEFD96EEF30F0E54F983B7393802B8326E79F776E114306DFC3A2EF86F3F197C3183FB537AFBCFE200F3E7E19E75CDC94A2862AAA2FAAE534FC000005AC494441540A464AC0604BC43450956C39334FEAD411F6EFB1D8F06B194BBEFC834F3EFC8909A317F0FAAB53E8D3E35D7A3CFD16CF751BC6334FBE41D74706F1F8430378ECC15778E2E157EBDE1FD0673C23877EC48477E63371CC7C16CCFE9175AB760BD893246B0C11ADBC123D3D920E38D8AA86E2014F96426E231F6DCEAAC775F79DC38B43EE67D4E45E4C9B3B84B99F8E60E4DB4F70C9658D452483830761C937DB79F5E5793CF4C010AEBCA2DB476F0C9C79C6F7AB267B361FF8F4EACDFBE72E8279960CE6BFD6DF7FE268D4FFC46BFF5B5C7AE38EF1CF7FB6A48FF2E6B8BB95E1C3DEEF72D79D4F1E7FE0BEBE4CF9E04B562CDB48E98172118F143A9DD9903BEEB9985E7D1FE2FD0FFAF3C5A2C92CFFE90B860CEDC3135DEFE3922BCEE3D4535B726AA736743AB51D4D9AD4271CF193B1D29896856DDB42E7557411D8145185DDD7A9741A77735FBBEFEBA2766B9A862B946544B44AA61392075B181E9B48C8A0A030449366F5E8D8A9359D2F3E93ABAFBD8887BBDCC5AB437A33E793697CFDED6466CE798D57063EC61DF75EC2F99D5B919F934D455925AB57ED63CAE4253CF1F8EBDC72CB23B5BDFB0E7F77CEECAF0B177C3750D9B8FB8307B61D9DF6BBDB973FF7BFCF0CFC09E4BFCFBCFE4F5BDD543A61C6FA3DD3EB7DF2F59BCABBA3BF6AD7EDA9B7DFBDEFDEFE950FDEF732CF3C3586D1A316B3627929272B24024A148C64C11D779EC98B2FDDC8B8F7BBF3E19CBECC9CDD9B69B35E92C7FECCFEE4353EFC6C04133F7A8391E3FB306078375E7CE5419EE973374FF5BC83A77ADD4197EED7D3E569D9E5F1B1E76EA27BAF3BE93DF8115E7BFB3939E725397700333E1EC4EC0543F9F4AB117CB26018D367F767FCE4E77977DC53BCF4F22DDC764B27DAB4F4E2D3A0F2186C5855C6CC0F96D2FBD949DC7F7B7FEEBFF3D5D8538F0F5BF0DEDBF32E9CF5E900E5F76DD323BB0ECEE8B1FBCF9AEFFFD40EFE1E6FFE09E4BFC7ACFE7F6873F3FEC9DBB61D9CD563DDB689B9DF2C1FAE4C9CF59C3271CAA74F74EBFAF2B28B2FBA3B7DD38D2FD2FBA5D18C183E97E953BEE59B85BFB376D54E51858F908AA529C8D169DA22C829A7E473F6390DB9FCAAF6DC7ADBB9DCFFD0653CF1E4B53CF5CC4D3CF3ECADBCD0F32E5E94FD859E77D6BD7EECC9EBB8F7BE4BB8E9D6B3B8F6FA4E9C7B4E4B4EEBD448CA65D96465E9225CA5D9B7EF30BFAEDDC68F4BFF60DE9CE58C1FFB25BD7B7DC0EDB7F6E5CACB1E32BB3CF4DCC6F7DE9D3EE2EBAF57E62F5C395459B5656C6863E9A45BB71C98F2F3FF87A1FF79C8DF6106FE04F2DF6152FFA34DEEDC376DF2EE43732FDD51FA89F79B65A39431135F507ABF7AAF32ECB5CF3AF57EEE8371DD1F7FFBE8C3770E8EDE70C5B35C71610FAEEBDC8747EF7D9B179E9AC06BFD3F65CCC86F993CF61751857FE5E3195B58F0F10E167FB69F2F3ED9C5FC8F7630EFC3CDCC9EBA8129E357326AD8125E1F309F979E799FC7EF7F939BAFEACDA5E73CC6359D9FE0BE5BFAC59E7E74C4F1979E193B6DC8C0D94F4CFDE0C79C91EF7753BEF8E14D65C3DE59C6F623733B6D3DF461EFED87679EFC8F8EF5CFF3FEB633F07707F2DFB6BBFF9EADED3CFCC1C63F0E4D7C66C3FE89C5EBF64F0CAFDD375159B6E55D65EF5E22BFACDD76C3D26FD774FD74DE37FD264F9EB77CECE86907478E9878E4B5C1EF1CEDDFEFCD63BD7B0D3ED6EFE5E147060F1C79F8F5D7C61C1CF9E6F8FDEF8D9EBE7BDAE48F27CEFEF0ABEE8BBF5973FFAA9F7776FE6D6775F0972D53950DA53395CD076786FE3830ADDEC6FD131FDD7668E2E40DA5EF56FD7BCEFCBFCEA8FF04F2BFCE5AFD0F3DDD51FE56EDAEC353166D3F3C63E2D60353866D2D9D7CC9E603931B6D299D5CB2F5E0D4E2ED07A7D5DF7648F603534B84CA37D8BC6F62A34DA5939A6CDD3FA5E5D643D3BAEE383C63C2F643D3676F3D3275E5912313E3FFC305FE7CE35F6606FE04F2BFCC52FDD9D13F67E0FF7D06FE04F2FFFBDCFCF9C99F33F02F33037F02F9FF60A9FE3CF5CF19F8679981FF1F000000FFFF01BDF09D0000000649444154030036BC0548AA16F6800000000049454E44AE426082, 'Municipal Logo', 1);


-- --------------------------------------------------------

--
-- Table structure for table `ref_log_action`
--

CREATE TABLE `ref_log_action` (
  `action_ID` int(11) NOT NULL COMMENT 'Primary Key',
  `action_Name` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_log_action`
--

INSERT INTO `ref_log_action` (`action_ID`, `action_Name`) VALUES
(3, 'Delete'),
(6, 'Generate Print'),
(7, 'Generate Report'),
(1, 'Insert'),
(4, 'Transaction Cancel'),
(5, 'Transaction Insert'),
(2, 'Update');

-- --------------------------------------------------------

--
-- Table structure for table `ref_manilabay`
--

CREATE TABLE `ref_manilabay` (
  `mb_ID` int(15) NOT NULL,
  `quarter` varchar(20) NOT NULL,
  `year` int(15) NOT NULL,
  `name_barangay` varchar(30) NOT NULL,
  `population` int(20) NOT NULL,
  `household` int(20) NOT NULL,
  `tnc` int(15) NOT NULL,
  `ca` int(15) NOT NULL,
  `ch1` varchar(5) NOT NULL,
  `a1` int(15) NOT NULL,
  `a2` int(15) NOT NULL,
  `total` int(15) NOT NULL,
  `cch1` varchar(5) NOT NULL,
  `cc1` varchar(5) NOT NULL,
  `cc3` varchar(5) NOT NULL,
  `accomby` varchar(50) NOT NULL,
  `brgycaptain` varchar(50) NOT NULL,
  `date_save` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_manilabay`
--



-- --------------------------------------------------------

--
-- Table structure for table `ref_marital_status`
--

CREATE TABLE `ref_marital_status` (
  `marital_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `marital_Name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_marital_status`
--

INSERT INTO `ref_marital_status` (`marital_ID`, `marital_Name`) VALUES
(1, 'Single'),
(2, 'Married'),
(3, 'Widow/er'),
(4, 'Legally Separated'),
(5, 'Annullued');

-- --------------------------------------------------------

--
-- Table structure for table `ref_network`
--

CREATE TABLE `ref_network` (
  `network_ID` int(11) UNSIGNED NOT NULL,
  `network_Name` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_network`
--

INSERT INTO `ref_network` (`network_ID`, `network_Name`) VALUES
(1, 'Globe'),
(3, 'Smart'),
(5, 'Sun Cellular'),
(4, 'Talk N Text'),
(2, 'Touch Mobile');

-- --------------------------------------------------------

--
-- Table structure for table `ref_occupant`
--

CREATE TABLE `ref_occupant` (
  `occupant_ID` int(11) UNSIGNED NOT NULL,
  `occupant_Name` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_occupant`
--

INSERT INTO `ref_occupant` (`occupant_ID`, `occupant_Name`) VALUES
(1, 'Owner'),
(2, 'Renter');

-- --------------------------------------------------------

--
-- Table structure for table `ref_occupation`
--

CREATE TABLE `ref_occupation` (
  `occupation_ID` int(11) UNSIGNED NOT NULL,
  `occupation_Name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_occupation`
--

INSERT INTO `ref_occupation` (`occupation_ID`, `occupation_Name`) VALUES
(14, 'Barangay Official'),
(12, 'Doctor'),
(4, 'Driver'),
(10, 'Factory Worker'),
(3, 'Housekeeper'),
(6, 'Laborer'),
(11, 'Nurse'),
(9, 'OFW'),
(7, 'Pastor'),
(8, 'Retiree'),
(1, 'Student'),
(2, 'Teacher'),
(13, 'Technician'),
(5, 'Vendor');

-- --------------------------------------------------------

--
-- Table structure for table `ref_occupation_status`
--

CREATE TABLE `ref_occupation_status` (
  `occuStat_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `occuStat_Name` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_occupation_status`
--

INSERT INTO `ref_occupation_status` (`occuStat_ID`, `occuStat_Name`) VALUES
(1, 'Employed'),
(3, 'Employed Government'),
(2, 'Employed Private'),
(4, 'Overseas Filipino Worker (OFW)'),
(5, 'Self-Employed (SE)'),
(6, 'Unemployed');

-- --------------------------------------------------------

--
-- Table structure for table `ref_position`
--

CREATE TABLE `ref_position` (
  `position_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `position_Name` varchar(50) DEFAULT NULL COMMENT 'position name of officials',
  `position_Acronym` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_position`
--

INSERT INTO `ref_position` (`position_ID`, `position_Name`, `position_Acronym`) VALUES
(1, 'Barangay Resident', NULL),
(2, 'Barangay Captain', 'Capt'),
(3, 'Barangay Secretary', 'Sec'),
(4, 'Barangay Treasurer', 'Treas'),
(8, 'Barangay Health Worker', 'BHW'),
(9, 'Barangay Official in Peace and Order', NULL),
(10, 'Barangay Official', NULL),
(11, 'Barangay Official in Agriculture', NULL),
(12, 'Barangay Official in Health and Sports', NULL),
(13, 'Barangay Official in Education', NULL),
(14, 'Barangay Official in Finance', NULL),
(15, 'Barangay Official in Infrastructure', NULL),
(16, 'Barangay Official in SK Chairman', 'SK'),
(17, 'Barangay Official in Transportation', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ref_province`
--

CREATE TABLE `ref_province` (
  `province_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `province_psgcCode` varchar(100) DEFAULT NULL,
  `province_Name` varchar(100) DEFAULT NULL,
  `region_Code` varchar(100) DEFAULT NULL,
  `province_Code` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `ref_province`
--

INSERT INTO `ref_province` (`province_ID`, `province_psgcCode`, `province_Name`, `region_Code`, `province_Code`) VALUES
(1, '012800000', 'ILOCOS NORTE', '01', '0128'),
(2, '012900000', 'ILOCOS SUR', '01', '0129'),
(3, '013300000', 'LA UNION', '01', '0133'),
(4, '015500000', 'PANGASINAN', '01', '0155'),
(5, '020900000', 'BATANES', '02', '0209'),
(6, '021500000', 'CAGAYAN', '02', '0215'),
(7, '023100000', 'ISABELA', '02', '0231'),
(8, '025000000', 'NUEVA VIZCAYA', '02', '0250'),
(9, '025700000', 'QUIRINO', '02', '0257'),
(10, '030800000', 'BATAAN', '03', '0308'),
(11, '031400000', 'BULACAN', '03', '0314'),
(12, '034900000', 'NUEVA ECIJA', '03', '0349'),
(13, '035400000', 'PAMPANGA', '03', '0354'),
(14, '036900000', 'TARLAC', '03', '0369'),
(15, '037100000', 'ZAMBALES', '03', '0371'),
(16, '037700000', 'AURORA', '03', '0377'),
(17, '041000000', 'BATANGAS', '04', '0410'),
(18, '042100000', 'CAVITE', '04', '0421'),
(19, '043400000', 'LAGUNA', '04', '0434'),
(20, '045600000', 'QUEZON', '04', '0456'),
(21, '045800000', 'RIZAL', '04', '0458'),
(22, '174000000', 'MARINDUQUE', '17', '1740'),
(23, '175100000', 'OCCIDENTAL MINDORO', '17', '1751'),
(24, '175200000', 'ORIENTAL MINDORO', '17', '1752'),
(25, '175300000', 'PALAWAN', '17', '1753'),
(26, '175900000', 'ROMBLON', '17', '1759'),
(27, '050500000', 'ALBAY', '05', '0505'),
(28, '051600000', 'CAMARINES NORTE', '05', '0516'),
(29, '051700000', 'CAMARINES SUR', '05', '0517'),
(30, '052000000', 'CATANDUANES', '05', '0520'),
(31, '054100000', 'MASBATE', '05', '0541'),
(32, '056200000', 'SORSOGON', '05', '0562'),
(33, '060400000', 'AKLAN', '06', '0604'),
(34, '060600000', 'ANTIQUE', '06', '0606'),
(35, '061900000', 'CAPIZ', '06', '0619'),
(36, '063000000', 'ILOILO', '06', '0630'),
(37, '064500000', 'NEGROS OCCIDENTAL', '06', '0645'),
(38, '067900000', 'GUIMARAS', '06', '0679'),
(39, '071200000', 'BOHOL', '07', '0712'),
(40, '072200000', 'CEBU', '07', '0722'),
(41, '074600000', 'NEGROS ORIENTAL', '07', '0746'),
(42, '076100000', 'SIQUIJOR', '07', '0761'),
(43, '082600000', 'EASTERN SAMAR', '08', '0826'),
(44, '083700000', 'LEYTE', '08', '0837'),
(45, '084800000', 'NORTHERN SAMAR', '08', '0848'),
(46, '086000000', 'SAMAR (WESTERN SAMAR)', '08', '0860'),
(47, '086400000', 'SOUTHERN LEYTE', '08', '0864'),
(48, '087800000', 'BILIRAN', '08', '0878'),
(49, '097200000', 'ZAMBOANGA DEL NORTE', '09', '0972'),
(50, '097300000', 'ZAMBOANGA DEL SUR', '09', '0973'),
(51, '098300000', 'ZAMBOANGA SIBUGAY', '09', '0983'),
(52, '099700000', 'CITY OF ISABELA', '09', '0997'),
(53, '101300000', 'BUKIDNON', '10', '1013'),
(54, '101800000', 'CAMIGUIN', '10', '1018'),
(55, '103500000', 'LANAO DEL NORTE', '10', '1035'),
(56, '104200000', 'MISAMIS OCCIDENTAL', '10', '1042'),
(57, '104300000', 'MISAMIS ORIENTAL', '10', '1043'),
(58, '112300000', 'DAVAO DEL NORTE', '11', '1123'),
(59, '112400000', 'DAVAO DEL SUR', '11', '1124'),
(60, '112500000', 'DAVAO ORIENTAL', '11', '1125'),
(61, '118200000', 'COMPOSTELA VALLEY', '11', '1182'),
(62, '118600000', 'DAVAO OCCIDENTAL', '11', '1186'),
(63, '124700000', 'COTABATO (NORTH COTABATO)', '12', '1247'),
(64, '126300000', 'SOUTH COTABATO', '12', '1263'),
(65, '126500000', 'SULTAN KUDARAT', '12', '1265'),
(66, '128000000', 'SARANGANI', '12', '1280'),
(67, '129800000', 'COTABATO CITY', '12', '1298'),
(68, '133900000', 'NCR, CITY OF MANILA, FIRST DISTRICT', '13', '1339'),
(69, '133900000', 'CITY OF MANILA', '13', '1339'),
(70, '137400000', 'NCR, SECOND DISTRICT', '13', '1374'),
(71, '137500000', 'NCR, THIRD DISTRICT', '13', '1375'),
(72, '137600000', 'NCR, FOURTH DISTRICT', '13', '1376'),
(73, '140100000', 'ABRA', '14', '1401'),
(74, '141100000', 'BENGUET', '14', '1411'),
(75, '142700000', 'IFUGAO', '14', '1427'),
(76, '143200000', 'KALINGA', '14', '1432'),
(77, '144400000', 'MOUNTAIN PROVINCE', '14', '1444'),
(78, '148100000', 'APAYAO', '14', '1481'),
(79, '150700000', 'BASILAN', '15', '1507'),
(80, '153600000', 'LANAO DEL SUR', '15', '1536'),
(81, '153800000', 'MAGUINDANAO', '15', '1538'),
(82, '156600000', 'SULU', '15', '1566'),
(83, '157000000', 'TAWI-TAWI', '15', '1570'),
(84, '160200000', 'AGUSAN DEL NORTE', '16', '1602'),
(85, '160300000', 'AGUSAN DEL SUR', '16', '1603'),
(86, '166700000', 'SURIGAO DEL NORTE', '16', '1667'),
(87, '166800000', 'SURIGAO DEL SUR', '16', '1668'),
(88, '168500000', 'DINAGAT ISLANDS', '16', '1685');

-- --------------------------------------------------------

--
-- Table structure for table `ref_purok`
--

CREATE TABLE `ref_purok` (
  `purok_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `purok_psgcCode` varchar(100) NOT NULL,
  `purok_Name` varchar(100) NOT NULL,
  `region_Code` varchar(100) NOT NULL,
  `province_Code` varchar(100) NOT NULL,
  `citymun_Code` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_purok`
--

INSERT INTO `ref_purok` (`purok_ID`, `purok_psgcCode`, `purok_Name`, `region_Code`, `province_Code`, `citymun_Code`) VALUES
(1, '012934020', 'Purok 1', '01', '0129', '012934'),
(2, '012934020', 'Purok 2', '01', '0129', '012934'),
(3, '012934020', 'Purok 3', '01', '0129', '012934');

-- --------------------------------------------------------

--
-- Table structure for table `ref_purpose`
--

CREATE TABLE `ref_purpose` (
  `purpose_ID` int(11) UNSIGNED NOT NULL,
  `purpose_Name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_purpose`
--

INSERT INTO `ref_purpose` (`purpose_ID`, `purpose_Name`) VALUES
(1, 'Barangay Clearance'),
(2, 'Barangay Business Permit'),
(3, 'Barangay Permit for Cutting Trees'),
(4, 'Barangay Certificate of Indigency'),
(5, 'Barangay Cedula'),
(6, 'Financial Assistance'),
(7, 'Barangay Electrical Permit'),
(8, 'Fencing Permit'),
(9, 'Film Making Permit'),
(10, 'Transient Information'),
(11, 'Working Permit'),
(12, 'Electrical Permit'),
(13, 'Building Permit'),
(14, 'Loans');

-- --------------------------------------------------------

--
-- Table structure for table `ref_receiver`
--

CREATE TABLE `ref_receiver` (
  `receiver_ID` int(11) UNSIGNED NOT NULL,
  `receiver_Name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_receiver`
--

INSERT INTO `ref_receiver` (`receiver_ID`, `receiver_Name`) VALUES
(2, 'Barangay Kagawad Announcement'),
(1, 'General Announcement'),
(5, 'Resident Announcement');

-- --------------------------------------------------------

--
-- Table structure for table `ref_region`
--

CREATE TABLE `ref_region` (
  `region_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `region_psgcCode` varchar(100) DEFAULT NULL,
  `region_Name` varchar(100) DEFAULT NULL,
  `region_Code` varchar(100) DEFAULT NULL,
  `country_ID` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `ref_region`
--

INSERT INTO `ref_region` (`region_ID`, `region_psgcCode`, `region_Name`, `region_Code`, `country_ID`) VALUES
(1, '010000000', 'REGION I (ILOCOS REGION)', '01', 169),
(2, '020000000', 'REGION II (CAGAYAN VALLEY)', '02', 169),
(3, '030000000', 'REGION III (CENTRAL LUZON)', '03', 169),
(4, '040000000', 'REGION IV-A (CALABARZON)', '04', 169),
(5, '170000000', 'REGION IV-B (MIMAROPA)', '17', 169),
(6, '050000000', 'REGION V (BICOL REGION)', '05', 169),
(7, '060000000', 'REGION VI (WESTERN VISAYAS)', '06', 169),
(8, '070000000', 'REGION VII (CENTRAL VISAYAS)', '07', 169),
(9, '080000000', 'REGION VIII (EASTERN VISAYAS)', '08', 169),
(10, '090000000', 'REGION IX (ZAMBOANGA PENINSULA)', '09', 169),
(11, '100000000', 'REGION X (NORTHERN MINDANAO)', '10', 169),
(12, '110000000', 'REGION XI (DAVAO REGION)', '11', 169),
(13, '120000000', 'REGION XII (SOCCSKSARGEN)', '12', 169),
(14, '130000000', 'NATIONAL CAPITAL REGION (NCR)', '13', 169),
(15, '140000000', 'CORDILLERA ADMINISTRATIVE REGION (CAR)', '14', 169),
(16, '150000000', 'AUTONOMOUS REGION IN MUSLIM MINDANAO (ARMM)', '15', 169),
(17, '160000000', 'REGION XIII (Caraga)', '16', 169);

-- --------------------------------------------------------

--
-- Table structure for table `ref_relation`
--

CREATE TABLE `ref_relation` (
  `relType_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `relType_Name` varchar(25) DEFAULT NULL COMMENT 'relationship Type / Names / Descrption'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_relation`
--

INSERT INTO `ref_relation` (`relType_ID`, `relType_Name`) VALUES
(7, 'Brother'),
(6, 'Child'),
(3, 'Father'),
(2, 'Grand Father'),
(1, 'Grand Mother'),
(4, 'Mother'),
(8, 'Sister'),
(5, 'Spouse');

-- --------------------------------------------------------

--
-- Table structure for table `ref_religion`
--

CREATE TABLE `ref_religion` (
  `religion_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `religion_Name` varchar(50) DEFAULT NULL COMMENT 'Religion Name'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_religion`
--

INSERT INTO `ref_religion` (`religion_ID`, `religion_Name`) VALUES
(1, 'Ang Dating Daan'),
(2, 'Baptist'),
(3, 'Born Again'),
(4, 'Buddhism'),
(5, 'Roman Catholic'),
(6, 'Christian Protestant'),
(7, 'Iglesia Ni Kristo'),
(8, 'Islam'),
(9, 'Jehovah Witness'),
(10, '\r\n\r\nSeventh Day Adventist'),
(11, 'Other');

-- --------------------------------------------------------

--
-- Table structure for table `ref_report`
--

CREATE TABLE `ref_report` (
  `report_ID` int(11) NOT NULL COMMENT 'Primary Key',
  `report_Name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_report`
--

INSERT INTO `ref_report` (`report_ID`, `report_Name`) VALUES
(2, 'Accomplishment Report'),
(3, 'Anti Bakuna Kontra Dengue'),
(4, 'Full Disclosure'),
(5, 'Activity Report'),
(6, 'Minutes of the Meeting'),
(7, 'Monthly Clean-up'),
(8, 'Payroll Report'),
(9, 'River Clean Up Report'),
(10, 'Environmentally Critical Area'),
(11, 'Consolidated Quarterly Report'),
(12, 'Personal Attendace Monitoring'),
(13, 'Lupon Tagapamayapa'),
(14, 'Certificate of Validation');

-- --------------------------------------------------------

--
-- Table structure for table `ref_school_level`
--

CREATE TABLE `ref_school_level` (
  `slvl_ID` int(11) UNSIGNED NOT NULL,
  `slvl_Name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_school_level`
--

INSERT INTO `ref_school_level` (`slvl_ID`, `slvl_Name`) VALUES
(1, 'KINDER / DAY CARE'),
(2, 'ELEMENTARY SCHOOL'),
(3, 'HIGH SCHOOL'),
(4, 'SENIOR HIGH SCHOOL'),
(5, 'COLLEGE');

-- --------------------------------------------------------

--
-- Table structure for table `ref_suffixname`
--

CREATE TABLE `ref_suffixname` (
  `suffix_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `suffix` varchar(10) DEFAULT NULL COMMENT 'suffix name position on the last name ',
  `suffix_Name` varchar(50) DEFAULT NULL COMMENT 'suffix description'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_suffixname`
--

INSERT INTO `ref_suffixname` (`suffix_ID`, `suffix`, `suffix_Name`) VALUES
(1, 'N/A', 'Not Applicable'),
(2, 'CFRE', 'Certified Fund Raising Executive'),
(3, 'CLU', 'Chartered Life Underwriter'),
(4, 'CPA', 'Certified Public Accountant'),
(5, 'C.S.C.', 'Congregation of Holy Cross'),
(6, 'C.S.J.', 'Sisters of St. Joseph'),
(7, 'D.C.', 'Doctor of Chiropractic'),
(8, 'D.D.', 'Doctor of Divinity'),
(9, 'D.D.S.', 'Doctor of Dental Surgery'),
(10, 'D.M.D.', 'Doctor of Dental Medicine'),
(11, 'D.O.', 'Doctor of Osteopathy'),
(12, 'D.V.M.', 'Doctor of Veterinary Medicine'),
(13, 'Ed.D.', 'Doctor of Education'),
(14, 'Esq.', 'Esquire'),
(15, 'II', 'The Second'),
(16, 'III', 'The Third'),
(17, 'IV', 'The Fourth'),
(18, 'Inc.', 'Incorporated'),
(19, 'J.D.', 'Juris Doctor'),
(20, 'Jr.', 'Junior'),
(21, 'LL.D.', 'Doctor of Laws'),
(22, 'Ltd.', 'Limited'),
(23, 'M.D.', 'Doctor of Medicine'),
(24, 'O.D.', 'Doctor of Optometry'),
(25, 'O.S.B.', 'Order of St Benedict'),
(26, 'P.C.', 'Past Commander, Police Constable, Post Commander'),
(27, 'P.E.', 'Protestant Episcopal'),
(28, 'Ph.D.', 'Doctor of Philosophy'),
(29, 'Ret.', 'Retired'),
(30, 'R.G.S', 'Sisters of Our Lady of Charity of the Good Shepher'),
(31, 'R.N.', 'Registered Nurse'),
(32, 'R.N.C.', 'Registered Nurse Clinician'),
(33, 'S.H.C.J.', 'Society of Holy Child Jesus'),
(34, 'S.J.', 'Society of Jesus'),
(35, 'S.N.J.M.', 'Sisters of Holy Names of Jesus & Mary'),
(36, 'Sr.', 'Senior'),
(37, 'S.S.M.O.', 'Sister of Saint Mary Order'),
(38, 'USA', 'United States Army'),
(39, 'USAF', 'United States Air Force'),
(40, 'USAFR', 'United States Air Force Reserve'),
(41, 'USAR', 'United States Army Reserve'),
(42, 'USCG', 'United States Coast Guard'),
(43, 'USMC', 'United States Marine Corps'),
(44, 'USMCR', 'United States Marine Corps Reserve'),
(45, 'USN', 'United States Navy'),
(46, 'USNR', 'United States Navy Reserve');

-- --------------------------------------------------------

--
-- Table structure for table `ref_unit`
--

CREATE TABLE `ref_unit` (
  `unit_ID` int(11) UNSIGNED NOT NULL,
  `unit_Name` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_unit`
--

INSERT INTO `ref_unit` (`unit_ID`, `unit_Name`) VALUES
(1, 'pc'),
(2, 'set'),
(3, 'rm'),
(4, 'box');

-- --------------------------------------------------------

--
-- Table structure for table `ref_violation`
--

CREATE TABLE `ref_violation` (
  `violation_ID` int(11) UNSIGNED NOT NULL,
  `violation_Name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ref_violation`
--

INSERT INTO `ref_violation` (`violation_ID`, `violation_Name`) VALUES
(1, 'Child abuse'),
(2, 'Curfew for children below 18yrs old 10PM - 5AM'),
(3, 'Dumping of garbage must be in a proper way'),
(4, 'ESTAFA'),
(5, 'Excessive noise at night time'),
(6, 'Family Feud'),
(7, 'Letting your pet stray anywhere'),
(8, 'Oral Defamation'),
(9, 'Physical Injuries (Less & Grave)'),
(10, 'Robbery/Burglary'),
(11, 'Unable to pay house rental'),
(12, 'VIDEOKES are not allowed 10PM onwards'),
(13, 'Sexual abuse'),
(14, 'Physical abuse'),
(15, 'Psychological abuse'),
(16, 'Economic abuse');

-- --------------------------------------------------------

--
-- Table structure for table `report_accomplishsment`
--

CREATE TABLE `report_accomplishsment` (
  `accom_ID` int(20) NOT NULL,
  `name_barangay` varchar(50) NOT NULL,
  `date_save` datetime NOT NULL,
  `month` varchar(15) NOT NULL,
  `year` int(20) NOT NULL,
  `narrative` varchar(1000) NOT NULL,
  `committee` varchar(30) NOT NULL,
  `position` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `report_accomplishsment`
--



-- --------------------------------------------------------

--
-- Table structure for table `report_attendance`
--

CREATE TABLE `report_attendance` (
  `attendance_id` int(11) NOT NULL,
  `name_personnel` varchar(50) NOT NULL,
  `nature_absent` int(11) NOT NULL,
  `nature_tard` int(11) NOT NULL,
  `station` varchar(30) NOT NULL,
  `position` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `report_attendance`
--



-- --------------------------------------------------------

--
-- Table structure for table `report_attendancemonitoring`
--

CREATE TABLE `report_attendancemonitoring` (
  `attendancemonitoring_id` int(11) NOT NULL,
  `prepby` varchar(50) NOT NULL,
  `subby` varchar(50) NOT NULL,
  `notedby` varchar(50) NOT NULL,
  `quater` varchar(5) NOT NULL,
  `brgy` varchar(50) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `report_attendancemonitoring`
--



-- --------------------------------------------------------

--
-- Table structure for table `report_cov`
--

CREATE TABLE `report_cov` (
  `cov_ID` int(20) NOT NULL,
  `num_of_complain` int(20) NOT NULL,
  `name_barangay` varchar(30) NOT NULL,
  `period` date NOT NULL,
  `date_save` datetime NOT NULL,
  `barangay_captain` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `report_data`
--

CREATE TABLE `report_data` (
  `reportdata_id` int(11) NOT NULL,
  `position_ID` int(11) UNSIGNED NOT NULL,
  `report_ID` int(20) NOT NULL,
  `reportdata_date` date NOT NULL,
  `Title` varchar(100) NOT NULL,
  `reportdata_type` varchar(100) NOT NULL,
  `reportdata_use` longblob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `report_data`
--





-- --------------------------------------------------------

--
-- Table structure for table `report_list`
--

CREATE TABLE `report_list` (
  `report_ID` int(20) NOT NULL,
  `position_ID` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `report_list`
--

INSERT INTO `report_list` (`report_ID`, `position_ID`) VALUES
(12, 3),
(7, 3),
(14, 3),
(2, 3),
(2, 5),
(2, 5),
(15, 3),
(15, 9),
(15, 12),
(15, 11),
(15, 15),
(15, 14),
(15, 13),
(2, 9),
(2, 11),
(2, 12),
(2, 13),
(2, 14),
(2, 15);

-- --------------------------------------------------------

--
-- Table structure for table `resident_address`
--

CREATE TABLE `resident_address` (
  `address_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `res_ID` int(11) UNSIGNED DEFAULT NULL,
  `address_Unit_Room_Floor_num` int(11) UNSIGNED DEFAULT NULL COMMENT 'residence address building room/floor',
  `address_BuildingName` varchar(50) DEFAULT NULL COMMENT 'residence address  building name',
  `address_Lot_No` int(11) UNSIGNED DEFAULT NULL COMMENT 'residence address  lot no',
  `address_Block_No` int(11) UNSIGNED DEFAULT NULL COMMENT 'residence address block no',
  `address_Phase_No` varchar(5) DEFAULT NULL COMMENT 'residence address phase no/letter',
  `address_House_No` int(11) UNSIGNED DEFAULT NULL COMMENT 'residence address  house no',
  `address_Street_Name` varchar(100) DEFAULT NULL COMMENT 'residence address strees name',
  `address_Subdivision` varchar(100) DEFAULT NULL COMMENT 'residence address subdivision name',
  `country_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'residence address country_ID foreign key',
  `region_ID` int(11) UNSIGNED DEFAULT NULL,
  `province_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'residence address province_ID foreign key',
  `citymun_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'residence address cities_ID foreign key',
  `brgy_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'residence address barangay_ID foreign key',
  `purok_ID` int(11) UNSIGNED DEFAULT NULL,
  `addressType_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'residence address Type_ID foreign key'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resident_address`
--



-- --------------------------------------------------------

--
-- Table structure for table `resident_contact`
--

CREATE TABLE `resident_contact` (
  `contact_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `res_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'resident foreign key of res_ID',
  `country_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'foreign key of country_id  to get phone code',
  `network_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'globe/smart etc net',
  `contact_telnum` varchar(11) DEFAULT NULL COMMENT 'phone/tel num',
  `contactType_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'type of number recorded'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resident_contact`
--



-- --------------------------------------------------------

--
-- Table structure for table `resident_death`
--

CREATE TABLE `resident_death` (
  `death_ID` int(11) UNSIGNED NOT NULL,
  `res_ID` int(11) UNSIGNED DEFAULT NULL,
  `death_Cost` varchar(250) DEFAULT NULL,
  `death_Date` date DEFAULT NULL,
  `death_Date_Record` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `resident_detail`
--

CREATE TABLE `resident_detail` (
  `res_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `res_Img` longblob,
  `res_fName` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `res_mName` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `res_lName` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `position_ID` int(11) UNSIGNED DEFAULT NULL,
  `suffix_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'e.g. Jr., II',
  `res_Bday` date DEFAULT NULL,
  `marital_ID` int(11) UNSIGNED DEFAULT NULL,
  `country_ID` int(11) UNSIGNED DEFAULT NULL,
  `gender_ID` int(11) UNSIGNED DEFAULT NULL,
  `religion_ID` int(11) UNSIGNED DEFAULT NULL,
  `occupation_ID` int(11) UNSIGNED DEFAULT NULL,
  `occuStat_ID` int(11) UNSIGNED DEFAULT NULL,
  `res_Date_Record` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `occupant_ID` int(11) UNSIGNED DEFAULT NULL,
  `res_Height` int(20) DEFAULT NULL,
  `res_Weight` int(20) DEFAULT NULL,
  `Status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resident_detail`
--














-- --------------------------------------------------------

--
-- Table structure for table `resident_education_attainment`
--

CREATE TABLE `resident_education_attainment` (
  `rea_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `res_ID` int(11) UNSIGNED DEFAULT NULL,
  `rea_SchoolName` varchar(250) DEFAULT NULL,
  `slvl_ID` int(11) UNSIGNED DEFAULT NULL,
  `rea_YearStart` year(4) DEFAULT NULL,
  `rea_YearGrad` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resident_education_attainment`
--



-- --------------------------------------------------------

--
-- Table structure for table `resident_email`
--

CREATE TABLE `resident_email` (
  `email_ID` int(10) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `res_ID` int(10) UNSIGNED DEFAULT NULL COMMENT 'resident detail ID',
  `email` varchar(50) DEFAULT NULL COMMENT 'resident available email contact'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resident_email`
--



-- --------------------------------------------------------

--
-- Table structure for table `resident_family`
--

CREATE TABLE `resident_family` (
  `relation_ID` int(11) UNSIGNED NOT NULL,
  `res_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'resident detail id',
  `family_res_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'family_res_ID equivalent of res_ID , use this id to get detail on resident_detail',
  `relType_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'use this relTyp_ID for getting familiy relationship Name on ref_relation'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resident_family`
--



-- --------------------------------------------------------

--
-- Table structure for table `resident_newborn`
--

CREATE TABLE `resident_newborn` (
  `newborn_ID` int(10) UNSIGNED NOT NULL,
  `res_ID` int(11) UNSIGNED DEFAULT NULL,
  `newborn_Date_Record` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `resident_pregnant`
--

CREATE TABLE `resident_pregnant` (
  `preg_ID` int(10) UNSIGNED NOT NULL,
  `res_ID` int(11) UNSIGNED DEFAULT NULL,
  `preg_Date` date DEFAULT NULL,
  `preg_Labor` date DEFAULT NULL,
  `preg_Date_Record` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resident_pregnant`
--



-- --------------------------------------------------------

--
-- Table structure for table `resident_vaccinated`
--

CREATE TABLE `resident_vaccinated` (
  `vac_ID` int(11) UNSIGNED NOT NULL,
  `res_ID` int(11) UNSIGNED DEFAULT NULL,
  `vac_Date` date DEFAULT NULL,
  `vac_Date_Recorded` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `vac_Name` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resident_vaccinated`
--



-- --------------------------------------------------------

--
-- Table structure for table `sms`
--

CREATE TABLE `sms` (
  `id` int(255) NOT NULL,
  `contact_ID` int(11) DEFAULT NULL COMMENT 'phone/telnum',
  `ann_ID` int(11) DEFAULT NULL,
  `receiver_ID` int(11) DEFAULT NULL,
  `date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sms`
--



-- --------------------------------------------------------

--
-- Table structure for table `sms_category`
--

CREATE TABLE `sms_category` (
  `id` int(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sms_category`
--



-- --------------------------------------------------------

--
-- Table structure for table `special_projects`
--

CREATE TABLE `special_projects` (
  `proj_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `proj_Title` varchar(250) DEFAULT NULL,
  `proj_Detail` text,
  `proj_EstCost` int(11) UNSIGNED DEFAULT NULL,
  `proj_Start` date DEFAULT NULL,
  `proj_End` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `special_projects`
--



-- --------------------------------------------------------

--
-- Table structure for table `special_projects_material`
--

CREATE TABLE `special_projects_material` (
  `material_ID` int(11) UNSIGNED NOT NULL,
  `material_Name` varchar(50) DEFAULT NULL,
  `material_Quantity` int(11) UNSIGNED DEFAULT NULL,
  `unit_ID` int(11) UNSIGNED DEFAULT NULL,
  `proj_ID` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `special_projects_milestone`
--

CREATE TABLE `special_projects_milestone` (
  `milestone_ID` int(11) UNSIGNED NOT NULL,
  `proj_ID` int(11) UNSIGNED DEFAULT NULL,
  `milestone_Title` varchar(250) DEFAULT NULL,
  `milestone_Detail` text,
  `spStatus_ID` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `special_projects_milestone`
--



-- --------------------------------------------------------

--
-- Table structure for table `special_projects_report`
--

CREATE TABLE `special_projects_report` (
  `id` int(50) NOT NULL,
  `item` int(11) NOT NULL,
  `des` varchar(200) NOT NULL,
  `ucost` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `unit` varchar(11) NOT NULL,
  `tcost` int(11) NOT NULL,
  `qqty` int(11) NOT NULL,
  `qam` int(11) NOT NULL,
  `quarter` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `special_projects_report`
--



-- --------------------------------------------------------

--
-- Table structure for table `special_projects_report2`
--

CREATE TABLE `special_projects_report2` (
  `id` int(11) NOT NULL,
  `gaps` varchar(200) NOT NULL,
  `act` varchar(200) NOT NULL,
  `result` varchar(200) NOT NULL,
  `amount` varchar(200) NOT NULL,
  `source` varchar(200) NOT NULL,
  `period` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `special_projects_report2`
--



-- --------------------------------------------------------

--
-- Table structure for table `special_projects_status`
--

CREATE TABLE `special_projects_status` (
  `spStatus_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `spStatus_Name` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `special_projects_status`
--

INSERT INTO `special_projects_status` (`spStatus_ID`, `spStatus_Name`) VALUES
(1, 'Complete'),
(2, 'Ongoing');

-- --------------------------------------------------------

--
-- Table structure for table `temp_pic_holder`
--

CREATE TABLE `temp_pic_holder` (
  `pic_ID` int(11) UNSIGNED NOT NULL,
  `pic_holder` longblob,
  `pic_Name` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `temp_pic_holder`
--

INSERT INTO `temp_pic_holder` (`pic_ID`, `pic_holder`, `pic_Name`) VALUES
(0, 0xffd8ffe000104a46494600010101006000600000ffe100224578696600004d4d002a00000008000101120003000000010001000000000000ffdb0043000201010201010202020202020202030503030303030604040305070607070706070708090b0908080a0807070a0d0a0a0b0c0c0c0c07090e0f0d0c0e0b0c0c0cffdb004301020202030303060303060c0807080c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0cffc0001108014d01f403012200021101031101ffc4001f0000010501010101010100000000000000000102030405060708090a0bffc400b5100002010303020403050504040000017d01020300041105122131410613516107227114328191a1082342b1c11552d1f02433627282090a161718191a25262728292a3435363738393a434445464748494a535455565758595a636465666768696a737475767778797a838485868788898a92939495969798999aa2a3a4a5a6a7a8a9aab2b3b4b5b6b7b8b9bac2c3c4c5c6c7c8c9cad2d3d4d5d6d7d8d9dae1e2e3e4e5e6e7e8e9eaf1f2f3f4f5f6f7f8f9faffc4001f0100030101010101010101010000000000000102030405060708090a0bffc400b51100020102040403040705040400010277000102031104052131061241510761711322328108144291a1b1c109233352f0156272d10a162434e125f11718191a262728292a35363738393a434445464748494a535455565758595a636465666768696a737475767778797a82838485868788898a92939495969798999aa2a3a4a5a6a7a8a9aab2b3b4b5b6b7b8b9bac2c3c4c5c6c7c8c9cad2d3d4d5d6d7d8d9dae2e3e4e5e6e7e8e9eaf2f3f4f5f6f7f8f9faffda000c03010002110311003f00fc3955f969c0629635dc9f4a7f93cf5fd2a5ed726cd91d14f68b6ae734ca23b09c5adc294907f87f5a5c8f7fca9a6a8419e69bb28230f4ea0ad8146051466a4b4b492fef22b7897749338451ea49c0acc12bbb1d57c1bf872de3bf109699596c2cc799330e871d173ef5e93acf8e2e3c5de235f0c7873fd57dcb9ba5e55133838f6c7a719ae33c53e2c8fc03e148fc35a5c9fbe0375fdc0e0bb900941f4ffeb56d7c0168b41d12e357bc5586dda5d8b216c35c11dbfdd033f8e7f1f2f111734ea4b6e87d4e0651a49508eefe27e47b07877c2f6fe19d3a3b5b7ddb63006e27258fa9f7ef566e6ea1d3a2412b60c8c1401d49f6fa7f9e6b1edbe2869b7de169f572eb6f6316f55663f33907031eb939f5fc7b7966a5f199b59fb76b5236c5b726dac60c7cbb88cef23d71e9d3debc8a7849d59b6d1f4b5319470f0493353f684f8a2b668345d3d95a665c5c38c10beaa31f866bce7e1a58c2b7b75adea1cd9e98370079f3643f757fad73979772ea97924d231792425d989eb9abb77abb27876df4f8db6c62469a51d373741fa7f3afa1a38554a97247a9f1789c73af5fda4f65b172e6faf3e2678e2356f9a6bc942281d1457b778b3c4165f087c1302a0559946cb58c7f1119f98f39c7f3fcc579efece9a45adacfaa6bd7cc8b6fa5aaa86383866ce71e9ffd7ae57e23f8ea7f1ef88e6bb9b2b1afc90c633845ed5cf5a8aab55535f0c7f33af0f895430f2c44be297e463ea9ac5c6aba84d75248cd34cc5998f539aabd49cf7a28af4a3a2b23e72a5494ddd8e2e59557b2d368a2a919828dc714491953b4fd6a4b74dcf9ec28b91fbdfc28d8ae5d2e43e5d4b6cb993f0a654d6a3ef1a371c6f71275fdf2fe26a54837c5df70c9fc3fcff9e39461bee01e9b7352c4f862bd370c138a0e98c9a76218a2fdeedfbdbba54a23018edfe11f9fad2b0fbaff004c679ff229c66e3818f4e7a7ff00abb7e5cd31f35f70112b267e5f97923f0ee3fce78ef9aab71179639cf1c7239ab31dc30eabe98c1e060ff9f7fd7315d2efc7b906809cb4b21c96ecd12afb7f9fe54f16a631827eef7c7f9f7f7e0d2c6e50a91f36d3918f6e79fcea4f3f78c8f503af4fc7a76efd3031ecb514796da8d8a128fcf5538c7bf7fcbaff00514a0100631f7703d0f5ff00ebe7b7ae4e453259331f4e0f4fa0e9fd7fce731972d9c9ebc9e7ad0573f2e88ad7a31210b9229f1aee0b9f9463bd36e172e4fa0a993ef74e828ea62ae9b63af2dd55370236ed18f7ff003fcfe94ed3c7cbf28fe1f4effe7fc9e85f38d91edc8e31dbb9ff003f8e33e945a00377dde9e9fe7ffafd3b9a3a1af2be7b8b244af22fcccbd07e80e7f23d7b7b67854b5f24364a8e993b7a7a9c7e1d3ebd39152b2fef860aae4e738cf39eb9f61cfd3fde34327989b7ee83fa74fe5ffb21f7a4745fa107fc795dc33afdf470ff00de3c73dfaf4ebefe98abbe3c786fb548ef2df18bc8c48ea3a07c7355e4b6dfdb6b75393f4ebf4cf5f627bd43751ef8541ddfbb3b4027b7f9c67d3f2c2e5bb1ca4942c757f111d75ff86be19d557699151eca6c7f0b29e3f31fe4d6a7ecf7e3f5d2af8e9372ca8931cc248e33ce41faff00f5ab9ad1efe3d43e156ada7b3379b677515e400fa728ff00cc57330dc3da5c47342cd1c919dcaca7906b9dd2e684a9b348e2e546ac2bc4fb1c5ec644619823480ed527ae3ad4a605b9568e4c98e4528c3d4118af237f8cf04df0ff0049bd6ff8ff008a5672c3aab28e54fb30cf5fd6bd1fc2fe2087c45a35bde5bbac8b711ac8bc7e7f974ff393f335b0f2a5ef33eeb0f8c856b463d8f31b4d7e76f877e29d1242ab7fa1aba856cfefa204a7e839f5e86b8af857e2fdf05e787ef5ff00d0f5489910e00f2dfa8c7d481f8d753f1b62ff00846be3cc9711e3c8d72d90c83036b6f4dac3fefa5fcf3d6bca2ea26d2b5165563e65bca42907a609e6bdfc2d38ca9faea7c7e3f112a557fc2cab28fdfb77e7f3a6ede69eedb989f5a4af423a1f3d395e4d9225b323e78fcea4c1f4a239b791c5494f953365a15e4b6677cfcbf8d34da37fb3f9d5aa29d89b22b0b461fdda536cdfe4d58a298b9515feccdfe4d0b6ac7ad58a280e4441f63f7fd298d163238ab551c9180a5aa794a518bdcade537b5152d1545fb14322fe87f954b9c3ff009f535145fd0ff2a95ba9fc7fad2b5d58e788483f7751aa330e2a46e87fcff9ff003ef4d8a6d8bf8d11561cb57a8d74651c8ef422190f1f5a247f30d4b6cdbb3c6314c949364623643f9d309c8a9259c9caf18fe751d207a6c15a1e1bd6068178d7483fd211088491908dc73f966b3e8a5cba58232717743ae666ba959dd8b331cb31ee6b675ef144dad5bd8d8dba986d6ce31147186fbcc7ef31fafbd62508c6390329c30e9532847666d4f1134dbbee755e3df1a36a36767a45a48eba6e99108d573feb1ba963f8ff002ae64bb4c16353f2f5c7a546324fa9ab3041e5aeec7b13530a6a3b1a55c44eb4aef623913c98873cff003a84e5baf5a9679439ff0076a335a5bb1cb2dec6a47e269adfc2dfd970b3470c92f9d37fb6d8c01f41fe7df2c9c9a28a5ca9152ab29249f40a28a2a92330a0f14e8577c8ab8ce78e056e5ef81f53b2f1458e8f756925adf5f3c4891cab86fde1014faf7a1c92348d372d8cd891562ebb401f9d43783649f37d2bdc2e7f61fd7777eef56d3668d701be57565fa03c1fcc7f8e0fed01fb3fea5f09fc3fa3df5d5f437f6f74cf6c5957e6461c819c74c7207ffaeb9a38aa72972a676cb0b350bb4794c69bdbf9d4caea8edc74c54b636c0cf1ab7dcdca1f9c705803fcebd5bc45fb2a6a97de3df1069ba1f953ae9c609523770a5a39a3deb827df8fc2b57351dcca961e4e374795470b5cdc95895b68009e33b7a0c9a9d342ba5bd68cc4fb83636ff111faff005a9ad60bdf0878866b5ba8248e48f315cc2ea4123383ff00ebaf43f076931f8efc3526a56e1bedba6ed17b1e006687236cbf41d08f4fa54cab595d1d5430ea774f46798c114b35d343b72cc78518193edffd6aae599242bef8c1aed3e25f8624d0aeadb56b78fc9dd218e55e8239948e7e8c2ac7c4df87927f61699e27d3e3dd63aa968e55c63c89571f29fa8e69c6b2767dc258669b4ba1c296641f30f6e3bd58bd85ade5daf953d81f43c8c7b1aefaff00e18bcdf63bab585a6b7d4ac5752b6238dc6338963fa8193ebdfbd65fc57f0a3e83676d26dc2dbc8215703878d97cc8cffdf271f81a95888b9582584928dce4ede092ec48b1ab3796a646ff00640ea6a3b65677454cb3330098ea4f6aed7c15e09baff855fe29d5a48248f6fd96ce1665ebe73313f985e9f4ad1f007c2abab9d723db0798ba5e9a3527e3f8e521631d33e87da896222829e1252b1c1e87a43eb1ac2c1f75554bb92701540e734ed63496d2a48f7654cabbc29e368edfa57b668bf0665d07c5174b751c71dbda86f3e441c18201990f3dda43b79ad4f08fecf171e36f136a726a8ad028892711fdd0d34a998e31c670aa7eb58bc64798eb8e5f7859ee7cd774acb27f9f41524d8cd7547e195c6a5f19dbc2aaecb247a83da49227cdb76310ec3f226bb7d57f65775f8c97de1bb5bc4686cf46fed55965e3cc511ee20e3deba1d68ad0f3a9e1e6db6b65a1e552286b7fbd81d727b0ff0038fd38e68b71b24f2db866383f5e47f53fe79a9a6b47f2a38e33992521012303278fc3afea7f0f45f1bfecb9ab782fe1ddcf892f754b599ad0c225b68d0ee4590e393ec71da89548adcdd516ddec79c637156cfdec1cfaf43fcc8ff3f75ea703b74e075ce7fc8fd3d80240d11f981ee463eb9ff3ee474c8c26401d8803ebc0cff81fcfb678a16c03a8fbdd49ebfe7bfa7b75f969ad1ef4c75e303dbd3f9f6f5ffbea648f70e724f4c7d323d3d49cf5ebe9c547d7fcff009f5fd7be7e6025e6560cf6026d9f76e23d8e0f43d0ff009fafe26860b3f2d8fc7bd6b38571b58fdee9c67fcf5cff00faf2d9b776c6220edc6ee78e73551b1cb5a0eda6c47f687fb2f93b9b6862c076c918fe82bd43f672f1fb69f7eda3cec364ac64832d8c3775ebdfd2bcb6a5b1bd934dbd86e226d9242e1d48ec45635a92a94dc19581c64a8d68cee7af7ed596b9bad02f97e5f362923c9ea0ab67ff0066af1e998bcaccdd49af5af8f1e288bc57f0cbc2b7ca5774d34ecc0755f95011ebd73f9d7914adfbc35cf97c5c68a8b3af399a9d7e65d45a28a2bb4f1892d9f6be3d6ac5558ffd62fd6ad5523586c14514532c28a28a0028a28a0029b20dc94ea280211130ed454d4505f3b2baa8f2c7fbbfd0d38f5ff3efff00d6fd298aff00bafa0c7f3a7b0cfe39fe647f5a0c00f23fcfbff9fcaa1eb5331e09ff003fe79a873c504c833cd491bed46ec78c547da8cd02d828a33cd140828a28a0028a29d147e637f3a03725b580b1e9f4f6ab374040a47e39f5ebfe7ffaf4eb68b622fcc773631f9e3fa7f9ea23d4182a8e9f7473ebfe47f9ec27a9d9cbcb4ee51ce68a28a938c28a28aab005006e345496ca58b63b0cfe5cd054637763d2bf657f871ff09efc58b059e26934fd3dc5c5c7a123ee8fc5b15da69921f8a5fb6fdf5d962d0e9b70f3281f32aa42a140f619c57a07ec9be0a8fe1f7c3c8f509d57ed77d14ba8cf9c7cb1a212aa07e19af10fd9fb51d69fc69aa6b1630c92b4a8eb70c173c4872c3d7bf5ae1a952f792e87d053a0a0a106b56ff23ec5d336fd9c337cccd96248eb9ebfcff5ae1ff6a8f0b7fc259f0075c5556f334965d4939e46dfbdf86d27f2ac3b1f897ae6ddd6335bcdb53635add00327bed6e33df827b8f7abcbfb4468b24177a6f882deeac8dd426d26429b80de31d3ff00d75e753ba9f31e9d682945a3e3bb752d048ea70d807ea7aff4afb4bc14a358f14b5f42cd1b6bbe13b3b88db3cf996ee17f1c06edfe35f1ec96715aea3a85bdbb3491432ba465bab00485ff003c7f87d51fb3deb9f6df077c3eb9fbe4adf6892018c80ca5901fc54633f9577e3354a47065b4d24e2c236b1d6ff6a09e2d434fb7f326f0dfcfbe31fbe91642377e2bc71e956bc47e16b1f841ab58eb161a5c6da65cd9cba75d2ab91b8b7dd0c3a6067ad5cf8a5e169350f89be0dd4accaa5d4f6b7962df2fdf655f3173eb91bbf2ad3d2fc5ba7f8d341974bd523689aea3092ab73b1bd476c8edfe457049df43d08c145dce57556f08fc43f0fea9a6c886da3d46c218d30a4f917512901b9f5181f873cd69697f06d4fc35bcd216e209a1bbb2b5ba873f318aea3e49cfa15e3d7fa60f8b3e1ebf81fc411caa646d2ae8089e46c6d0f8f95bf0c1febd734f8fe223f80fc4da6c92c8cfa6dd6f82ed0722297b11f5183f4a98b95ad104a2debb9d6f82fe10af817fb3b49ba6f39b47bc7d52c1f1c4d6973190d1fe0c4838f4a4f187c08d33c65e068747b8dcad0246239bf8be42c541f601b1f857776d77378dfc190dbd8aacda969ca2f6c5b70dd730757873dfae47bd54d235db7d6e0f32de50cadc15e8cbec47a8c7e9597b495fcca9d38db94e1f4df8490ea9e0fb8d3dbfd1edeed2c240817eebdb472c7d3df766baed2bc2b67a14b3cd0431c725d5b5bdaca5475487eefe19e6b51080d8efd31fad73ff0011fc4b2786b401e49dd7370c22880fbccc7d2aa3293d193c915d0af79e1c5f899f102cbc35a744d7177a94f12ddec180b12c9bf67e2dd7bf151fc6df1f4df0df5ffec8d3563baf115c5db2243190de57960e58f5e801f7c0aec3e1b5fd97ec93f0a750f12de4b06a1f10bc40ad1699647e67b72ff2866c1e36fd6bccf4cf0547f0afc1be24f166a934979af269d3cef732658a4b22952109f77c510f8ec54b485fa9e33fb2badc78bfe376bbae5db7993476f34f23631ba591c73fccd7ae5cee83f68cf1e5c0f9a3d27c2091938f972d00e9cfbfff00aab9afd8c3c18da7f80ee354907fa46b173b9463928bc0fcd8935d178c6f63d2e1f8e1af23aa8996d7488189e18ac214e3f1278e7a57a35257a965d8e2a31b53bf767cd7e01d39b59f1b68366a0335c5e44b8ec46466bec1f1be86be2df879e28d2fe5325ed9390b904ee4f9d3e9d0d7cb7f00b4ab9bbf89b6735aab349a6c4d70a40c853f7573f89af7eb5f863a96af770cd79ab4d0c6cc18a46dc90460eecf53c9eb518aa8ee91ad08ae567c9570196240c0ab283b8118c63afbf5ff0039c5447e5cf6c67f0ebfe1dbd0ff00b35d67c5ef043780be246b5a333cacb6971ba277182e8c0329fd6b9f5d399b438af157fe5e3c9719fbbdc67f23f9638af42125ca8f2ea52939b2993b411d3ffad9ff000fd0e3f8695865987be31f5ffeb93fafd43d202b205c8f94819f5e14ff00eca69042aaa3a7ca3db8c71f43fe38cfa0d0c547b8cc6ff7ddfae7ff00dafd7b7f0c7711f988376dce33923f1cff00e847ff00d5c4927048f9bd3a75e0ff003ddf5e4773c31581e78ec39c7b1fe9fe47dd09b5f46654f0b44c7f2e2a3639e2afdfc585fa01f5ff003fe78e954b1cd55ce0a91e566a5c789dae7c1f6ba5b0ff008f5b97991b3d030c11f9f3f8d659e4d1de8a5a226751cb70a28a282001c558b762c9cfad57a9ed4fca7eb4e25437252714514551b051451400514514005145140051485437503f2a2802aaff00aafc6a73d47d4ff3a644710afd3fc4d3e5196fafff00abfad066968467ee7e1fe151e33531395ff3fe7bd4228264006683c51da9c91993a76a091a07268a90c0553767f4a8e81b0a28a09c0a041d6b42c6db31a9fbbce3dc1c8e7f51fad57b1b4f346efc7fcff3fc2b4bcada546368f71fd3a9e3f99f53896cecc3d16f51a91ab63fdafd32147f23dbd3e98a3a84de637d79fa568489b4153cfae3bf6fe791ef93ebc64dcffacfc2889588ba56647451451b1c2140193454d6d163e63f851a8e2aec6bc5b117fbcc6ba8f857e0a93c71e3ad274b5dd8b89879a7fba83058fd31f4ae673e6dce31c2d77df043e2969ff09bc4775aa5d594979706d0c36cb190bb58f5273eddea6b7372b513b70718aaa9c8fadbc69730f867e16789265dd1c363a3cea857f87e4daa07bf22bc8ff64af85683c0506b1733165be9e429105dacbb0819dd9e99ae4fe277ed912f8cbc1fa968763a3c36f6ba9422192595cb4800604e3181dab8df0dfed2be28f087852d747d3eee1b7b5b3042622cb1079e4ff9ff001f3e3859b8347b5531b45544dbd2c7d6fabfc2db0d7e0667f32def1981f390619bd372f46e9d4f3c5626b7f080f88646b7bf863997ce531dd8e248c71fa67b66bc37c13fb6cf893430b1ea51dbea91772cbb64ebd723fc315ec9e02fdabbc2fe3378e192e5b4fb89303cbb9c60fb061fd71cfebcb530b38ea75c3114a7f0b3c57e3cfc0bbaf85ba9c77a5bceb0d4a778d1f6819c7232071c8c8c1f7aaff093c69a8786b4f06d44d2c7a36a50ea2d1e46dc03824fe1c7e35f4a7c5bf0c47f16be136aba7da18ee6755fb5d9488e1b122e0e38cf55ed5f38feceb756b2fc419349be5db6faf5abd9e71f3249d54fe078fc6ba23273a7697432f66e9d4f77a9f4749e3dd375df0ce93e218664034bd5ade7233830f9a4c4e0fb61fe9c5686a7f0ef4dd52f6476668de3638689c0c8f5ae1d3e0dc1e25f8797b676971358ead62af613046da97262f990918ea47423bd57b46d5bc21a368fa858b5c3c3769bc994eed808fbae7d3d3e95c32b743b24eeceda4d024d4f46baf0fea4dbe3987fa3ce47523907ea302b91f1b7c23b97d2c2bc8b29580cce553a3c60631ee4035d87857e2869faba431dd7976b7ab92f0c8768c8ea54f420fa5771e2df075d691616af3c6df61d5a1125bdc2f2ac0f519e99159ca4a3ab0e57b9e6ff00053c693786c5ac0d215bed35fed56dcffac8c632a3d7b8c7bd76ff001db43b4f007ed21f68d3d961d0bc61a55beb76d18e12267052451ede62bfe39af30f8a5a64be0bd034dd46d559ae7479e64521325e3272377fc07f9576dfb43dbdc78ebe11fc3df145af98f6b65e12bdb199d7911cd14c66419cf048661f850e3add15195d599b518ddcfdee7b76ae3754797c41f1160f26192e9ac5fc8b585483ba5fe27c7a2e40fa8ed5d278cb5bff00846740bebe2caacb0aba023a3328ff001fd2bd2ff675f829a7fecb9f08354f889e3c6b56d72fad5a5b0b791b7382e32100ec4e726a25349d96e4aa4e7a187e17fd9864b4f1036b5e30921d26c34f81aee1927954dc5e6402ec89d864e3b8af9fbf6a7f88d0f8bfe1e6a56fa6cff64b4d6352874fb2847de9515b73311e9c0f4c9aedbe3ffc7fd6be3e6ad71a920922d3adad62b2b740a506c2390307bb1cff0085792e83f0d66d5fc43a96a1a8af916ba14ab0c0653bb731505f68e9b8018f6abc3c527cf20c43497223d13fe127b3f855f0c55ac6dfce8f48822b6b7c742f8f99be8083cf73f90f15f19ebdac6b3f01a1b8e63b1d4b5896f2f1d8e0dc4cc7200cf24280066bd23c73a69d4bc0ba8d95af99219a2489b03f7700242aafd7e6c93ebdbb560fed851c3e10f00782fc3166be5ac26498c6a3396554407d793bbf5aeca72f7ee72cd696437f62ed0cae97ae6acd18dd34eb6b19039dabc9fcf23f5af74dc7cbc6383c671fe7fc9ae0fe1f269bf047e1469a9ac5dc7631a422598b11ba491fe62147563d00af2cf897fb6d5e4f7525b7856d62b7b51c7da6e23dd2c9f86702aa5467524e483da429534a65ff00db5bc352278bb4bf102aee8750b55b495957eecb1e719efcaf7f6af33f86da30f11a6b1a1873e75d5a9bab518ff969165b03ea063fcf11f8abf697f13f8d3c2f368daa4d69756b248b2826001d194e41047e22b27c13e377f0578c34cd7163137d8640ec8a79718e57dbae3df07dabbe9d26a366707d6a9ca774578d770f989dca70dc60823820feb4c3d0f4ce7d3a9fc4fb0ebf81ab3e23d7ac75bf12df5dd85bbdbdbdddc19121739db9e40fccfe9f4cd052cdfde6dd8c73f786338fff005e78cfd4ea93ea632945bd064e19076eb9e7b75ebf9ff2e3e634815558e47e1d38e9cff2fcfa9c65cc37283b8f4ebebc673fd7db03e85a080bd3e5c7f9ff0039ef8ee4d51975b09326e8f1f79be9fe7d07fdf43b565cc9b24fe55acbf30eb90dc1fd3f9e7f53d09c550d423e770e84e3e9ede9f955239b110ea56a28a291c4229cd2d145001535a7f17e150d3a39361a68a8ee5aa2910e5452d51b05145140051451400514523fdc3f4a000b85ea451559bad1413276761d1f110fa67f9d38f1f874fc33fe14d4ff00543e9fe34e3d7fcfbff9ff002682418614ff009ff3ff00eba8735311bbfcfd7fcfe7ef4dfb3b0a04d3e83a2855d01a9123f2fa7eb446b88f07de9d41718915c36231efed5054d7126e1b7d0d43419cb70a7c1179d26da6aa973c55fb0b36054fe3fef7b0ff001fafa5055383932d5ada088617df1efd7f971e9cf7c8ab0a3eee3f4f4e9d3d7f2c7e14b6d1ed5e7692a71c0efebf95211924fab707b8edf4ff0011c563b9eb463cab42bddc9e5a9f4ea013df183f97ff005ba6718f336e90fe55a9aae4b7be48fa700e3f5fd6b249cb1fad691d8f3f1526e56614514551ca3a34f31bf9d68797e5da16fef11ffd6febfe7350d8db17603b753fcaa6bf980e1718e0fe83fcfd31e9537b9d54e168dd952d3f78cec075fe949772f99237ae735734ad326be9e186003cdb891523c9fe22702bd5b4cfd86fc5fa8cdb6eae745b16ce0234cef239ec00553cfb6735352ac22fde348e1ea4e3eea3c582e5beb566db4c699875619e71fe7fce457d07f12bfe09c3e2ef861fb3feade3fbe911ac74996da391442c981348101cb007a91dba77e40af79f08ff00c11235af136870c9078d74f82696de1b84135bb3291222b8071cf1b97dff009573cb1f4eda33a2865d524ed247c1ff00d9032c723a8fe1f5ff00238f53f8d324d2762eefbac791c739ff003fcc7e1f58fc50ff0082417c6bf86b712bd9e8b63e2cb552764fa35c890b29e7251b6b0ebe9f9d7936b5fb227c54f0dab35efc38f195ba46c4173a3ce5339c1c30520f5ea2a563a9bdd9d0f2f717b6a70be0bf897e26f86f7f1cfa4ea9710ed20ecdd98dbea0f18c0ebf4a834af1bcd178ba0d636886e2daf16eff007431fc59381f9ff9ebad7df0e3c45a682b71e1dd6edf6647ef2c654db8faaf15cf6aba6b58102486485cf559136951cf63f88fc3b60d546ad29681255e293dec7d77f097e36f877c77e21fb4d8de79378c009ed25057cc20e770f5e38cfb8aebbc2f670ae8371a5cbb5d34bba96d8a3f5313fcf193f837e95f05da35d689791dd5accf0cb19dc8e848c74e7f515ed5f09bf6b99b48d66e3fe12659658ee2de389a58506edf1e46e2323aa9c1fa571d6c1e9789df87c7466f967a33df3c47f09b48f115a08e6dd0c60131b47c3a31e841fe95ee5fb34ea5a7eafe069be17f8baf5b6dcc2d1695a8cb1ed689981dadd3b123bfa572dfb21eb3e03f8d1e26b3be9bc59a52adafce34fb8710ca5873f307e381d7fc83f56ebfa3780fe34d93690da96897d7b1c66689ac2ea392e6d39e1804248e7d71fd6bc7afcc9f2b3d7a1467f14753e0ff001a4779e04f19ea7e0ff16daf986ce67b5f35860cf190544a3b10c39e2ad781bc36d69f0e350f0aeef3f4f69a59a25525b117739f4dbd8fe55f4dfc5df817a36a7e1ab5d3fe224933325c4761a4789ad137490876db1ace7b8dd8193eb8ed5c47ecbdf04f55f06fc79d6bc23e25b2965874db09ada5b958cf91731483e575623d3f1cfbd11c42b5a5b99d4a6d4b4381f86f3699adfc6cd2ec75848db43d3f4f9b56bc57191288c61140ff007b1f5aabf16bc7f7df1a7e28ea5a8ea4caba3e8e8b0da59a9cc68ee99000c63e55c1fa9aade1ef0a47e20f8dd0db46d379515bcd149e50cc8d0ac873c7bedff3d2b57c25f09fc510d949a9c9e1bd6278ee7519afa602db714c37c8ac067eea81c1aa7285c51e64b42d787ff662d627f027f6afd86d74dd22c50dcc6f7d20884adb70bf2f539ce3fce29b77f07345f859e1e82d351d6adb5ed72e3f7f3c16b1e238a57f98b3b9ea470303d3f2c1f89de2fd63c51aec6be22bdbab3d2f4b45b9bafb51686241c98e30bd38eb81d6bc17e24fedad67a2b5cdaf872cfedb75ca8bc9c7eef39eaabf9f5e3a715b51c3d59ec735495387bd267b37882c7ed97fa459288a35babc17731c05531c2a58e4fa6e2bfe735f38fed67f132df51f8cf6b7168d15d43a1dbc718c1dc864cee6f6ea7f4f4af3df1c7c76f147c469a36d4b52936c11b4691c1fbb550d8c8e3d715ceda40b70177167932485c649e9fcfa57ad470fecfdf933cca98c553dca4b52f78d3c79ad7c46d6cdeead792dcca4e1573f2a0ec147615460d3bd5467af4cf1f87f9f4f51dd7863f67af1b78d006d27c17e2ad4964e8f069b3329fc42fa1ff3cd7a9780ff00e097ff001abc7d24663f074fa54729244ba94e96ea7b73925875f4ad658ba505b98ac25593bccf9c67b259a31f5da38cff009efd3af1eb4c86078e393e5e146339ebdff1afbffe1b7fc10dfc433346fe30f19e93a7c5919874d8dee24038eecaaa0f7e87ea6b93fdad7fe0997a57c0cb6beb7d1350d635599ad56eec6e2e42aa4e130658f6a0ea00cf07bd631cca939728e797492d0f89633b64607f0ad2122c83a16f5c77e7fa96fd3a038c77df03fe10687f14b59d42c354bad42d6f1504b079057900e1810413c5677c59f85cdf0abc6d75a3b3b4b0c5892d66607f7d130c86fcfd0f502bb3dac5bb18c70d38ae63916e4af56e7af73d3fcfe3c76cb0853c1f4c7a01dffae7bfe439b051a3271f29c63ffaff004e9f86076c1abb5bed4cdf36dc838ff1fcb9f71ce71cd93ea4983f2fde39e39f5c9ebf9e3f1c7ae61ba89658d9bf1faff9c8fcfea6a6efebcf1ef927fce3ff00b2a74c0b5a00de80641edffeacfe1f8e009462d6a62d1525cc7e5bd475479728d9d828a28a448526ee6969a579a6345882525c0a9aaa44487ab60e4551a418668a28a0b0a28a2800a47fb87e94b430cad00562b9a2a4f21bda8a0d3960f56313fd50fa7f8d38fde3fe7b9a6a7faa1f4ff1a9231966ff003dcd073c46afdeedfe73fe353518a282d6814138a0f345032bcf16df9bd4d46064d59b8198ea08d77b81419496a4d6f6ec1fdff9d6ac29e58dcbd7040e7ae391efdbf10476e051b71b777fb871fe7fcff43a29bb695f9949e71dc1ff00ebe0fa0e9ef5123bf0d1495c7249852178c670319febdbf2fca98ef966feee09c9e847f51cf4fa74e70e6e50e3eee011fddc0f7edebfe348e32c76ff007b1f8ff9cff3c1eb50743b94755727767dce3f01ff00eafc2b36af6aadcfe03bff009fafe3dfad51ad56c79788f8829f026f7fa734cab9a7c5923e5dddf18ebe9fe4d0c8a71bcac4f66581fe5f5e3fae3ffd64545a810aea0739007e1dbf4c7ffaaaf4083fd9db8c0ff3eb8e839e3f5a7a8fef2fa31b97e63d7b7f9ff3d314a3ab3ba51b451db7c02d29755f8bde1985f6b47f6af35d31d76aeefe9faf19afd60fd91fe03c62c20f136b56fe65e5c1df6d13afcb129e871ebfe15f9d9ff04e9f86ff00f0b0bf6a2d3e365dd69a5d9cd732e7a01b7007e6457ec8f836cd6d34781546d58e355503ee818e82bc0ccaa34cfa5cb70ed52bb3ccbfe0a0de156f12ff00c13f7e2b59c637b45a6417c70339f22ea2909fc1549fa5767f052ea3bcf08e8b2c7b5a2b8d0f4e9972dc10d0267f4c8fc6baad6bc236ff0010bc2facf86eed59ad7c45a7dc69d22a9da4f9b1b28c1f5c915e67fb1b5e4dab7c03f05ef52b79a7696748bd1bbfd54d692185cb73c63603f4c578f1ad68f29ec461a69b9eb0ce47ccacd9c8e73c9fa9fc2a45bf7cafef64f7cf4e9ffebe6be79f8e1ff051ef057c29f1449e1bf0dd8eabf11bc57192af63a2a89208987679467918e4007fc388b3f8dbfb5a7c699616f0afc3ff000df83f4f99810d7ca6699077041ddebd36e6b5a781af37a231af528d257ad248faf64d4660a55ae10a3750c46dfc8fd7a5713f107e127c3af8810f93e24f0cf8475689830ff4ab687cc00f070c3907dfeb5f3eea1fb0dfedabf1442c979e33f0cc11caa0793f6395633c7bc3df3f439ac893fe099ffb4b7839da4d6f47f87fe30b353b9b0d70929e00ebb570707033f5ebd3ad6575a2b98f3e59ae5cfdd723e5afdbe3f60cb7f825fb44e9d67e1592ce1f0878ca5074c95e7dd159cac79859892460f427b5781fc5afd9efc59f04b556b1f1368377a5c88df249b77432633cab8e08afb9fe287c17f09f89b40b8f06fc40f0e78f3e1a7881a50da75d25d1bed2e49baabef7c90091ce08c7a738ae6be11683e33f10780a566b56f115ce913c963a85adb032ca154e15cc2dcb2b01d4574d3c5d4a71b4f4b7726585a35bdfa4ef7ec7c1b6c7ec277c12346df74b23633ebdff00cfbd769f013e217893e1dfc41b76f0e6b973a3dd6a2cb0492c47d0ee1c7afa7bd7d5ff000f3c1df0cfc6de3fd43c39e28f05dbc926b5aa47287588d9dd41d991597031d4ed03b9afa93c1dfb0e7c0cfd9c74a8f5c6d1e3856dee44d1dc5fce6e1d58021554719ea38c7381457cc21cad5b56561e956835cb2d11c87c05f13eb9f117e18e8fe02bcd4351d6b506ba8355f115fdcc9e6456b1c7379b1c3927ef1c2f4c63240cf5afaab51f115be99243757d70b0b6a172b6d16fe5a46392107d2be7ff00841f15be1bfc1bf09df35d6b17177aaeb5a8cda9deccb6622f359c80912e7a2a800007f2a77c33f883a97ed55f1fa0d7574ebeb5f05f8360924b10d1b46b7977200a083df6aeefcebc1a9ef4f999ee4e7cfac8d9f887e29d0be0d7ed65e17f3f48d374fd375ed067b45bd588463ed5e696058e31c8c8af947fe0a69f10fc59f04be38dfdf782b5ed7b43d2f50314b796b0cecb14570635c48a01e8c3d3d3f3fbe7e21fc16f0efc68f0dc363e20b34ba108262911f6c96ec7bab0e98e2bcc3e237ec21a5fc54f085b69faa6a4cf7b6711b54bb65f33cd8d7ee6f1d78e9d4ff4ada8d4509de7b1c724d41a8ee7e4278f3e26f89fe28ea135cf88bc41a96af25c14690dc4a5b7951819ac4f0dfc34d6bc6d7ad6fa26997daadc2004a5b42d295e839c74ff00f57e1fa5f7dff043bf0ceaf6f672a78b750b1bcfb428b9823b70d0491eee7693ca9dbf515cdfc57b09fe03f88b52f87bf0eec2e37e9c5aca16b5b71f689c2eccbcaea3272cc3ad7b6b34a6b4a678f2cbe555deb33e3bd1bf630f14daf8834db3f11dac9e1b86f657563738f3d5157713e58e7d813debebcfd97fe04683f0905bea9a57c25d6fc63228046ada8e234419c657cc011467dbb7bd759f0d3e0578db59d711743bab55f127d9e3179ad5c5b7db24b794f2d1c20e406ff6b1c1cd7bf58ffc11bf5af8cd14775e34f1378c3567c860b79aa9b78573d76468bc741c13db156a8e27131d36ee73cf1583c1bb3dfb23a0d0fe2e4a96676f87648da351e5c306a56b23bf1caaaabe78e7a7e15a9a5fc59d3e6b759353b2d5b409266f2d5753b7f28120e319191dbbe3d2b2ad3fe0df8f03c1648229a4b79941c489ac5cef5fd31c638e39ae63c71ff04e8f889fb3f5a7fc533e2cd79aca3c936bad1fed3d3ae3fde21432291b474ee33cd4cb23ab6ba2a3c41846ecefeb63d7a0bf82f6d926b768e48e41b814395e73dffcff008f17f1dfe197fc2d7f01c96b16d1aa69e7ed162e47391f7973db207ffaabcc7e1cfc5aff00855fe388748f1a6993f856e2e62104334336ed1ef64dd9dd1b1fbac7fba7a7a57bf5a5d477291491c8ad9018156c8f5e31fd3d6bc9a94654dd9a3d5e68548f3d369a67e3dfc62f87f3fc03f8f963e208ade4b6d2efae8c771185dbf6676277a119e9ce47d2bbcfda5be111f889e05fb4dbaf9dab68f11b9b474e7ed76ec41da0fd2bedff00db0ff646d37e3f7836fa6b7b556d49a36f3230389300e1d71fc43a7f2af95ff66f82f2fcde7c30f1032db78bbc35b9f479665d82fedf9263e7a9c035dd4f19cd6975460a83778b3e1094609f93e6e8770e841e87bff8554b852877fde209c73d483dfb7ff597b76f67fdad7e09c9f0cbc6b25e5bdabdb69da93125318fb3cb9f997f1ea2bc7ae51513b600e33faff9e9f957b546a73c548f17114f95b5d8ac4663e7f1e3af5ffebfebd3f86423cd8371cf5e7ea7e9fe4e481d454630c08e3af248e3b67afe3ff7cfd72d89dc4854f1c020771cf1fcbf03ff007cd6c73dca3a826d5c7be4fb5571d2afea2a3676e1781e9fe7fce7a9a56c3cc247f9eb5679f563a8d145490c7fbee4718a7471ee9db238ff00ebd1627d9b21a29d2a8590814da466156617f3579f5aad525b36188a11517a9628a28aa360a28a2800a28a463f29fa5002d1506f6f5345069ecc44ff00543e9fe352c7f79bfcf7351463f74bf4ff001a9a31866ff3dcd06111d9c5141e68a0b0a28e828a008ee5bf77f8d36d933f353ae46507d6961c08d7fcf3411f6896d9b7dc01fddeff00aff9fe62b43cedaa01f4ce3d31d0fe878c76ce01e2aad9267e6eeac0ff009fd7fcf22462b1baa6efde1006075e9fa76ebdf1e9cc4b73b695d46e4c66c751efe983cf4fc8faf7ebc65cfc2e71d30a46318f6fe58faf19e9511538c80707a1031f4fe9fa7f74d3cbac8a42e3ee818c7f2f40476e7e9c1cc9aabf533b54ff0003f53fe7fce315488c5686afb48ea08edf9ff9ff003c9a709e7737dde95aad8f3eb2f7ec460735a7671ed8f6b2e57be7f0fe99fe7db8a8912cb3654ee39c818ad48d15615076f4c633d78e7f53d7df8f5a99335c3d3d6e488ec90f7e0fcdc1e0e339feb8f7fc2aa0b7326a10b056c7df04f4c0ff00eb63ff00d58a9e66ff0045661b5b92707df27f91ebf8e48adcd7b48363a278667dbf35e594cec71f782cadcfe5fe78acf9ac777b3e74ae7d6bff00046cf0ecd75e3ef1d6ac147976f6505987f42f21247b70b5fa8ba32f9766abc9fafe55f9d7ff00045bb455f0978e2e3fe7a6ad671138f4473d7f1edfa77fd16d3180b555c61b93f5e6be6f327ef1f5d858a54158b505c3daccb247bbcc8cee5c752457c73fb4a78dfc65a4fed13e30f80ff0e8496e9e24bf1af5fea71481a4d2e0bb857ed110e30099371ebc6fafb0e7d6ed7c2fa75e6ad7ad1c763a55bc9773b3bed554442dc9ed9e9f8d7cb9fb017c2fd622f8e3a5fc5ed7daf2693e275c4d06a514f1965b059d83d981d71811904741b863a62b1cb6846ad5f79684e2b12e8d2badfa1f4f7ec2ff00f04c5f0bfc11f0659bdd5a7997d20124eec332dc31cee677ea727b1ffebd7d85a1f862c7c3964b1d9da5bdac4a30ab1a85fa7f9f6f6a4f0b59349671e1642ca36b614f15178e7e23786be16daf9be28f12683e1f46e76ea17f1c0efcf21558866638e8064fe15f6dee4123f3cc446bd7acdceedb395fda3bf6abf02fec95e1782fbc61a8dc2df6a0ac6c34bb480cd777b8cf451c28f76207eb5e05e0ff00f82d67c36f116bd6f67adf87bc59e1ab7bbb85862b9b911cf08ddf759fcb24ae72739e847e7f357ede92789bf696fdb3bc5dab785f48d47c49e1fb186c74ed12f6384c76821106e72af2614e5c9cfd07b578cfc3aff82767c5ed5744d5a2f13788bc3b670ea926e851d9ee24b68c9276a8450a081df7763e95f2f8bceeac6b38d2b597e27dae5d90e0561632c45dca5f81fad7f147e0ef83bf69ef064f14d6d6b746f225920b858c6e2586e1db9cff00435f9b3f17be16eb3fb297c5193fb36e923d5f47537134206d6d4f4e2f8271fc4cac7a8ec6bdf7e195afc59f01f84f49d1e1f8a252df49b18acd45be876c03844c6e62e09e8393915f3bfed2fac7fc343fc6796ce6d43c61f10359b3b51a6c97915d476f670a17566dc5170a06d1ce47f2a78ccca957a2e315ef773970394d4c2d7e683f73b1edd2f86bc0fe3b3a4f8b352d3f49b9bcb611dddb5d888094965c0cede58f27f5af08fdacf56f16f8e75fdf67a0ea10e8f67fbab369136c7b8f594afe7d739f6a863bcf0ffecc725ce9be0e89afb52ba0a6679ee5aea3d3d8632a84f5e71c0af36f18fc69d43c5b76d25febd717b70c4e6259fee11d7e55e17b76af1a1193773dca9251564759f067c25a0785658f58d43416d735ab75cc979abdd2adac4d93f722f6c7a67fae27c5afda7bc41e2eb7b8b1d575eb7d1f479251e4e9da5ee8005538f9d97e66ce3e9e98e2b88d2f578754d4bfd3b52568514bc82ddb7ac6b938e49c6ef7cfa56b68df1dbe1ef80256583e1b59f882666fde5dea77cd23cbd7040c607e007eb5d51a7adec73c6a35a264bf0e3e30ea5e04d562d43c2dacc92b2bef9eca7ba7923ba1fc430c786ee08ee2bed1f83ff1e74bf893a25b4eb716f0deccabe6dab4b99236c74e7ad7c769f187e06f8ee1dbab780f54f0bdf0e971a45de029fa74fd3b55ef00788be13f893e213688baa78d74eba8e5daad334415a3dbc36e539ef9c62b3a94efbab1a46ac9bb5ee7df16f7597dc9b59a32180cfe59af9db56f851aaf8025bebc925b7ff84e3e276b1269fa684f9dad6df21a471feea0e0fa8ad7f86bf183e19f80a7b9b1b6f14489716cfb659351ba277718dc0b1db8cf7ef9aab75e17f106bff1e743f1c786fe2278335b9342bc927b2b1d4d1956189e1d8c8a6327a900e76e783eb59d0a6b9d39ec5568de2edbd8fb83f66bfd9f749f847e0fb1b7b7b78ee2e911419cae5a4638cb7d735c9fed99ff00051ed07f64ef15c7e16d27449bc61e298d77df449762de0b0e01019f0496c10703fc6bccdff6bafda03c31f6792c7c2ff0b75b861d8e3c8bab88f3dcf5001f5edc77af81bf698d17e28f8d7c47e35d5fc49a2c3a3ea1e34d46eaf2496079311094f015c8c6d518007d3ae057d262333a6a8f2e1dfbc7cfe0b258ac47b4c5eb13f443e04ffc160b45f89df112c3c31ae7846e3c3b75aa37976b762f05c412c9cfcb9da083f5f6afadf4cf1043aa41e605f90e410cbd7db9ebe95fcfafc33b5d77e1958f876de537b7d3697a8c172d7d1ca26644594337cb9cf033fe735faedfb3b7fc140fe18fc4a31e9abe234d27504c6db7d553ec8efc7382ff0029e9edc135a65998cea49c2b5b4ea4e7994e194554c22f54751fb52fec57e1bf8dbe0bbc856c215f3632c610a308707e74cfdd6f71e95f0bfc31f16eb9fb34fc5fff00855fe2e6924b3b9cc9e1ed4653b8ca83930b9fef2e40c1f51dabf53b46d66d754b359ad6786ea1601d5e19030c7d47635f22ff00c151bf67fb3f89fa35a47a6225af8a0c2da8e913aafcd0dcc2ca4a83fedaa85c0fe678f53158386263ef6eb667839762eae0eb2fe57b95ed2ed670926f231e9dc67ffaff00a5795fed11fb21697f192fb4ff00106912c7a178d345944b63a8ae00948c6524c1ce1b073e9fcf23e047ed0da878b3c23a66b1ad69b1e8fa4cda789a4bc9e6e0cea4a489b31d432b715dc597ed29e01bdba5b75f18e84d75303fba372ab21edd0e3bf5fe75f13520e9bb33eee3152b496c78efc61fd9d2cbf6b1f87f7da2ea76b6fa478d2c632b7112825249803b5c671d4f7f7afcb0f8b7f09f5cf82be39bff000df882ca6b1d474f90a9122604801e197d41afdd35874bf135ec3aadb4905c4d1aec59a361ca8e80e3af4cf3dcd7ce1ff0550fd911bf68ef830be28d0ed7cef18784232e5231992fedb3f32fa92a06457460f172a52e591cb8ac3a9a6dee7e47c56f90319507a64fb7afe07f207a543344219f7f3d8fd3bf4ed8e9fe706e4c3ecf7415836d6c865618c3700e47d7f99efc54778a44bbbb673cfb738fd0febdf15f49177d51f3d28d8ab751f0b9cf42369e3b7f863f4efd285baec9d87b56984062dbf780e3df38fe7dbea7eb9cf85332f6f4ce78ad2272548750847cededc0a9205dc19bf1fad35be50d53594605bb16f4c7bf439c7f9efe99cd0a29bdca53f12b5329f3ff00ad34ca97b9c92dc29f0388db9a6629c22623ee9a10d5f72ca9dc33ebcd2d362188d734eaa360a28a2800a47e50fd29686e54d0057a29de537a5141bf321d07dd8ffdd3fd2a4a8e0e517fdde2a4a0e7419a28a281851451400c9f989a9106c655feed4879a31cd02b7526b698448ddb9c83f81ff3f8fd2abcd26fbbff003d29d504bb849b803f5c505b9be5b1af71759b6e9bba939cfd3f0ce7f2fa8aa70dc62e1893f78e4fa8ff003fe7b546f23795b73c0e6abc0ec673e86a546c54aab6d324d4a4fdf10c30d9391ef4d997cb802838feb5244be6dc73f754e3ae2a3bb0bbbd6a8ce5afbc3b4d5dd76bc679fceb4e41b88fbd9380d9efd3f5e40ebd0f5ea465581c5c0ada2bb769c1ce063f2ff3c71dfdc5448df0b7e5d08641b6d98fe7ce3a7ff5ff005cfae2bd73e28f8492dbf678f86fab247fbc8a292de6e3ef0918bae7d3a1af2bdbe55a48147dd0d8e735f4d78a3c387c41fb1ac712aef934ed32daf93fd9d982d8ff0080b1ff00eb572579d9a3d7c2d2e6563b8ff8260fc52ff8541f097c59a95d431be9abac44d248c7e632088e11475e6be97f137edcfe2cbad7ec7c3fa0f84dae352bfb74b8289f37d96271f29720f048c7e66be64ff825dfc2cd2fe2b785af64d4f5168f4ff0ef89ad753bab32a04772860751e6127180d83f857d95e23fda4fc1bf0b6f7521e1bd26df53d52e981bab845f2e2f9460296ea40f41c57cfe36eea348fa4c2dd52462788bc11f19bf68bf84377e1ed6ff00b3fc37a7ea4e82536d7645d4c80e4ef20746c722a969dfb257c68f0af875b4cd17e266bd636b198dede28b597f2e378ffd5e06de318c0c1f6f5ae37e23ff00c14535ad1f4b79ff00b4b4ad3d49c2c5671acb313900f524e3df8ef5c01fdb8fe2478bf57924d26fb581616ad992e5d308d91d0e0633c8c0ebebc6056187f6b18be576b0ab72cbde9bd8fa7e0f00fed29a869ed6f7df1b7c551c370b89561d61a3273f31c1450e39f7e6b73e1afec73e1df086a09ab6bb25e78bb5e4e4df6af3b5d321249f977e71d7f9d7c937bfb757c44f096acaf2ebb34ea81b368615926762063208f940f4aadabffc1553e2b41a347f64d1e2b29378517b7766a63039e9f2f24fa5394eb4fedfe2453a7496acfd20b78da240912b2af002a74e381d3d31fa56678dfc6fa47c36d09b50f106a56ba4d9c79024b99026e3d4803a9f5e33fad7e5ddd7ed77f1bfc71a934d6fe28d6a69ae97c966b38951573c9550a36a0fa55ed17f63ff001f7c65d523b8d66e3c41a95c6e5676bd2fe5c6bfc5ba4738fe951f574b49334f6b4d6c7bc7ed1bff000506d2758bfd4349d0bc4c64d2641e58b7b0b62935de3a8321e8bd3a60fd73cf8878bbf6cdd5342f0dae93a2d87f675beed8d0c04a2c8a791923e6666c9cf6e7bd43ad7ec992683a88d334fd674fbebe2cde6ff6721b8921ebc6fe99ed81f9d7b0fc10ff0082745c5d5e43a86a91cd671020892e8eeb861c7dd03853f5aafdd41dccaa549cfe14786fc37f0b7c42f8fdac5bc70c5fd936eaaf2498f95634c64c8e7d873cd627c48d4743f0cc32685e17d4a4bc8614922bdbdfba6e24241214f5201fc307f0afb23f6b5f883e17fd9a7e0aeabe07d0589d6b53b511ddc90905ada23d771ebb8fa7bd7c65f05fc0da7eb17b35e4c22fb35b8020b570376724976fcbbfad7451a9cfef5b431ad4dc3e2dced3c17e0682c7c1b0db4d0b0172a92ccacdc9e071c5737f113c2326892c370a63fb3ccfb1515705491dfd7a57a8471fc87e5cf1d076f7ae47c79a64de34bdfb2e9b24371f61cbccb1b8255bb29fc856d1959e86124da393f8730477be298a19234915d18e186ee9cf3f8547f1d7c3cfe14b9b7f1269d68d246e161bf453c2a64618739e07f91573e1c59cda778d36de5bcda7c91c4db05c26cde4f1c67f1e9e95e9173610dfe9f2dacc8248661b5d187de1fe7bd5ce7a9318e878af88bc297d1e87fda16d24ba9695361966126f6b66201d8df43fcfafae0d978a750f0fde40cb75711b42389125281876e7f5c1af66f857e1fd4be0e7c45792cfcbd47c377f1335cd94ca1a3233ca91ebe98ed5ed9e28fd827c3bf1c3488fc45e09bd5d33ed484c9a74a37c5bfba03d40cf6358cb1118bb1b4799aba67cd1f0ff00e3f78cfc276d149a6f893539d76b30b66b824ae3d149e9db8ea31c57a041ff000525f1d78564b5fb7c36dac58cc36c905e479665cf239e463fce69be2afd87fc4be1b30d9dc785f549d151d4cd0c6d2c3818e432e5949f4e95a367f0275db85d3ed6ff00c3baa6a563629b5527d39d640a0e768914061dfa1e2b3f6d4e5ba2e52a8763e12fda4be0c7c7031c3ad69f3783f597e37db0db1331f4c023bf4c574ba5fecebe0df89fe77fc237f10f49d452125648a7841950fbe48f7f6fad7923fec51a1f8af55487ccd77c2772656710df5ab3427278f9f03a7f4aa1af7fc138be22682653a6b43ad4526e7825b4986e3923dff0c73d2a79a1ba60f96d7923e9ef03fec83e26f01cab7de1cf8a9e26d0fcb71b469d70eb096cf3f26e2a7f11f95749e20f859f19359d5a3bc9be335ddc4f09db1bdee9692b42a78c03f4f6e727bd7c27ab7c3bf8c5f07f4fb18afa1f156936a26f3612b2b881486c8e41c67bfa1e2b7be1e7edbdf19bc23a9c765a9dcea12daa4f88e7b9b70c5d78c6f246707d474ae9a588aab484cc274e84f492d4fa7bc31fb0a788345b6b7887c54d6618e1324862364b340eeee59898c900024f6fea6b9af8a7fb1bdebe9cb2f89b4b83588e3906358f0f46b15dc0993cc909fbdefb7b533c0dfb667c48936ff6b7862178a4ff0056e22d8ad96f9402b9ce477af4cf0bfed936d04f1c3e20d1b52d08c9c19a44261279ef8ae4ab1a9cdccdff00c13aa2a2bdde88c4f855f07f56f87ba4417fe09f1336bd6308c369f77f2c8c075183d1bdb8af6df87fe365d760f38c725bdc4242dc5b4bf794ff00129cf63d2b85f1ef8174ff008bd6d16b9e09d7a3d1bc516d9920b8b671e4de647fab917a73c726b99f017ed3ba9f87bc42de1ff1c69cda5ea1bc2b4fb70b2363ae7d0fe3d6b3f79abbdca71bee7c01ff000543fd9793f672fda56ea6d3d7fe29df157fc4d74d603e542c4878ff00e027a7f5af9baed37007fbb9ff003fa7f9e08fd63ff82b5781b4df8a1fb20dbea0ade76b1e1fd485de9f220dc5e2656f35063af001fc2bf272497ce452bfc40e0fa7ff005faf4e7f98fa1cbea39d349ee8f0f1f4d29b6ba94d46d90aff000f4e9c7f17ff005ff0cf420015506db96cff007bbf1f9d5a99fca4c8e33dfd38ff003f903fddc558d59fb7cddbdebd389e3d497443586e3fad5ac6db765ec33d71cfa7b7a7f9c525aa98d09f7c8fe9fe7ebe8417ddfee6118e01e3f0e7fcfe3f5c970e4e55732e5ff587eb4da748db9c914da3a9c12dcb30a8f2c71f98a7d006d14551bf40a28a2800a28a2800a28a2800a28a28023b71845fa5494d83fd4afd29d400638a28a2800a28a2800a28a2800a08c8a28a0064df2c2d5591b61156a71988d55a0ca7b96a2e14938f98e6aab1dc4fd7bd5903744ab9c645432c4633f5a072d87d8b6d9c1f4e6b6fe5f2cff75540380391cf3f4efdfe9591a369379adea71db58dbcd7570f92b1c485d980049c01e8013f856a5ab7fa3ac8de99e7bfafbe78cfbfe3c67268ecc2c6496a8965cf91206eea49c64faff9fe95f66fc12d3e3d5fe0f689a7cd810ea5a20b67e320ee523fc2be2e74c165e30c85093f4f41fcbebd3bfd87fb3beaca7e0cf876f2697ca8adaccee918fdd11b30fa7f8d70631da28f6b0376d9e6dfb286b537c3dd77c71a0de5e496b6b6e51a58cbedf31a19180fa93e95e976da95f78c751be975c99b45f0c5aa8b88d532935da038ea4e72720e00af03f8bdab7dbbe3edf6ad6f0b59d9ead2e62c39c4d851939e3a919fad7d21fb2f7ecb9adfed2baad9de6a178c34fb7386593958a21fc3f526bcfc4b8a4a6f43d2a1524ff76ba173e0f7eceba4fc42d666d512dfecba2dabb3bcef9919c0ce36e47718c0c57a7d97c1df1d7c77b7d3ed7c25a0ff00c227e0f86ef0279dc4324aa0f32b21e493d3eb5f4c7c27fd9b74ef025b69eb2af9b0697b8dba07f95dc8c6f6038e07407a57a9c10e536a8f957a0f4ff38af1aa556e4e57f23d0504bdd4783f81ff00e09fbe0bf0dd8b497f1cbaaeab338966bd9be66638c6173f747d2bd0ae3f664f036a1a1c9a6cde1bd3e5b728a9865f9881cf2dc673d7df9f735de2c7b70769ebdbf2ff003fe4534c9edc7d3a8ff3dbb1ae7f8b5ec57b38adcc7d17e1a787fc370247a7e81a3e9f1c2b88d60b444f2c631d876ff1fc23d6bc01a7f8893cbbe92f2685bef41e76d898770546063dbbfe3c6d8973f5e0ff00f5ff00cfe7483a01edd327a75ab0e55d0cbf0d7c3ed07c25f2e99a558d86ee098e150dd31c9c67f3f4eb5a91a2f98bbbeef068e1bd76f6cf51d3fcff00851b7770460af078ff00278c50d5d583a9f9effb7be897f37c4ed7449a5cf0c1a95f971b603b1e24002927a1cfa5723e0df03daf8561b86823db7176e1e4623e619e8a3dabf4bb51b682f6d245bc5824b78c33c9e680ca0773cf5af867e3d78d341d77e386ad06816b0db59c71f0b0a617007de3e9babae8d6b2e4e872d6a5f699c2f88fceb85d2f49b46d97fe22bf8ec2175fbd1ab11bdff019afb63e087ecebe13f849e1efb1e97a5c1fbb27cdba9d43cd72ddd998fe3f4af98ff657f8597bf18fe393f8a3c89c7877c32a6d6d5981c4f3f5771d3fd91f857db5a38486d58ac88cb9f988605436791f5cf14aad4d7434a74d38dcf39f8d5fb27784fe37e9535ac96d1e93a932e6deeed1423238e54e318ebfd6be2dd2d6f34dbcd4b47d4936ea9e1fbb6b2bb3823791f75f07fbc39afd222c53e6dbd0e7e98ff22be30fdb9bc29ff0acbf680ff849bcbf2f43f1959c714d2853b63ba4e0127a73eb5387a97959915a9ae5ba3cf3779304926d2428c01d89c8c0ff003ed5f5a7ecadf0d6ebc07e0145ba9bcc975093ed3b01e101ed5f226a9a845a6e9525c4ec3c9840958f50aa0f3f97ff005febf797c39d6adb56f0e69b716f32c90c96b1b232f705462af1527a114373a98e3f2f38e99e9e94ef9837078ee281c515ca7510dd58c779feb15641fdd71b97a63a5436fa6c3651fee618e28f242ed1800f7fff00555c2702aa1d72d174efb433ee874f1335db20cf96474c8f5aa8ea673b44835ef0dd8f8a74b7b3d46d2def2d6e14831cabbd413df9efd791cd799f8d7f640f0af8eacad629adfecf77687689d0643a67a38ee31c67ad7a9d8de25e59c72aeedac8083e831dff003fd7eb5289514eee3e518e3fc28774ee2e54d6a7c9a7e1a5f7c1b48fc33addc25e58ea2f3259c89c3439242727b7f223d2b9cf871e3fd4bc21ac49e11f12c69a86873092d23bab98ccc6300120e79e57079f4c74afadfc7de02d2fe24e95f63d52d565585fcc824ce1e27c75cf5c73cf6e2bccbc19f0824d0fc4771a0eacb35dc1a78fb4e9b7018b47246e0821bdc138c7d288d6925cb3575bdfb14e9c52b2dcf145f0e6a1a0e913eb5e17ba9a39b497f2efede093855c92b22f62a4541e35f8cf2fc59f0a259f886da19352d3ce6cef917e771800a35777a5fc37d47e015cdd59acacd0c6c2c679df26196d676cc45b8e763fca73c80dd6b87f8f9f0d21f87fe2f86e2cf6369bab2b3c6c9ca473281be3fc0fe98ada32f7adafcedfa184a2d453672a7c477daec3a7e937b797575a7c2ce1609642cabbd769e0f1d31f4afcefbb4582f2e1149db0ccea0b0c9c2b3609fc07e7e98afd04b41f66befb412185bc724bd3fbaa5b8fcbbd7e7cdfc8d7172f2fdd323349c76cb67fc3fc9c8fa0c06ecf1f1fb2655b84fdcff10dbdbf21ff00b29ffbe7dc536d938538e17b9eff00e791fe1c911de48c7f75b3ee0193ed8ff0c7f9c626b16692d579523033edd40ff0fcbd307d4e878fc9795c76dfd0f7e7fcf7fccfbe21bd65116df41d7dbfc9cff9c0b0a37e3fdae9ef9fff005ff3ebce6aea1c03db82483d41ff00f563ff00d74e2151be533fa0a7470990537193f8d58b7528bc83d69a3cf51bbb1251451546c14514500145145001451450021dddb1f9514b4500361ff52bf4a753216f917e99a7d001451450014514500145145001451450023f2a7e9558c4ca32455aa0f341328dca9bcfe5d2baff00823f0d25f8d3f14749f0fc727931de4c3cf9323f771e465bf0cd725709e5b7ca0f4af6dfd8c1e2d013c5baf488b24da7d9c715b8ce1bcc77c003eb815957938d37236c1d2e7aaa2cf7af8fba7fc2afd99bf6a9f8477de1d934d5b5d263365e248605caa1c6cdf270012cb2364f1d3f1af97fe31f8674ef09fc56d7b4fd22f21d43478ef1a5b19a33f2bc2c7727e40e31d88af6cfda2bc336da57c16b7d29ac63bcf106a1722f669b0be62953ba427be39c7e55e4df11b44b5d7b46b4f1068ba7bc764b1886e9ade16f25081c127a67839fc3debcfc3d4bea7d3622d6e48ad373881a649ab5ec3044555e66d8327a93d2be9dfd94a68f5ff82d269776fe5ff67c9716538ff9e40aeec9fa0cff00f5ebe605bc96c1a3b8870ad6ecb220e79c1c8afa8be17e9f1db78f6fac6d61db63e3cb18b51b02a7e5f388db22fea78fafd2ab197e432c0c7dee6472faff00c00d53c51f07dfc7d690ac965a35dc11c4256c17479368555ef9ea7a600eb5fa7dfb2168da3e9bf083419f4692392d352b65b932a26ddcc724af4ec78c56f7c15f843a1f863c01a0e8ed631496ba5986e3cb61f23c8a08cb0e87a9ac3f875e116f811f17756f08c16f71ff0008eeacd26b3a1ca01f2edb71fdedbf4c0dac7207a57ce62311cfeecba1ef61e8c63aadcf605e78a72a9038ee31c1a62738615346377bf43fe4d70ce5d51ac63d1899e3d78c7ebfe7fcf34d2a54fe3ebfe7daa66b7c465fe6e067a7f9f4ff00f5544c778c1f5e3fcff9fe5529b29c46743f964548581e3f0ff0fe74cc67f2a43c9fd31557247336f7cfe24d318e694fcd8c64b67038af0dfdadbf6a083e1369971a5e9d70bfda091e6e675e45b823851eac7fcfbd455d9327a147f6ccfda421f03f86a6d074d99bedd703fd2248cfccabfdc1ee6be6bf80df0d57c79f10a3d1277b86d4352b73aa6aceabb843086dab1eefc71585f6a9359964f10eb9248ad21f362595bfd586ce18ff00b47df9aa31fc5fd43c1de288b5af0c4dad59ea4b079525c4164658a5881ddf302a548cff005aeef67c8bcce6954e6767b1ef5fb6f7c6aff8539e17b3f863e0976d2d9ac44fab5c5a66392d91f215030e8cc39e7d6b23fe097fab5e5b783fc4ba15deaba8ea0fa1ea50dc4725c4e59992707afd08fc01efc5788d87c7383c5dac6a17dacea0f7dac6ab399af6e248d50b9036edda3a0000e31c62bb0f815f1c347fd9ebc73ae6ab0c1fda7a6eb9651c735b4128496292372411bb8e8c7fc9ad396d4acb565c6aa553cb63db3fe0a7df1275cd2fe0c785fc29e1bd5af34ad43c557b2dcdc4f6accb325ac2a0632a7382c71f87b5727fb1ff008e87ed1bf0db58f877e369ae3569f48851a1b9b993cc94c4c4e1c13dc1ef5c4fc6dfdac2c7e3afc40875a3a75c6936ba4691fd916904932cd23ee94c8f21da0019ce31935c1e8bfb404df0c7c6abacf849a1b5d625b67b399e5b55985c2921b0539e847f3ef4538fb9664d4ad69e9b1b571e19bef02fc46f1478075591afadf4b8584372c4166819f600c3dbfcfb7b87ec43f1ce4d167ff84135cb8db7ba727fa1c92367ed10827041efd857ce375f12f5ebcf146a1e21f13d95e49a87884a3cf7cd60f6eaea3a2a80bb428f418ad6bcd424d62d2d35cd16610ea9a4bfda2d6443f348072d19e39c8c8e6aa71524a2dea6319f2bbf43f4b6c6eccf12b6e0723a75c7f9ff00eb71563ed0bebfa5789fecaffb42dafc5df095b4c640b78235de84fdec8e723d8d7b244ff68e4f61d477e6bcdaa9c5d8eed1ea894cbba4e0f51815cb7893e0be83e2cd4dae2e61ba5333896648ae192395874deb9c1ed5d385dae3d8fad3c74e9d077e723fc8ff00f5d4d397726512b4022b38bcb8c346aa0051e800a6286cf5e3b54971febffdde073d7fcff4a6f4fa7bfe153ed3a3239463a33b71f853b0c0eef4e01f4a09e3af6ff1ff000a53c7f855a95f44472f5656d5b46b7d76ca7b7bb1e647751189949ce7d3f5e6bc7fe3bfc279f57f869e2b5dfe649632c5aad82eedc5081b6551c606704fa57b518f7a91d1b8dbc6707fcff9eb55e6863d4124b6986e86e23685c018c860455477b84b6b1f9e3abde795e1cd5261fc1a6dd4839c7485ebe0a4c1b35ddd3683c76afbebe24680de14d3fc6da2b9dd75a6d86a3181d4902290838c7a76af84bc2be199fc6bade99a3dab2acfa94a90866e880f563ec2be972f97bad9e2e2acda4cfb4bf605fd8ef41f1b7ecc9e22f166b11ccda85f697a9cf036d53e5ac50c8108241ee3f5ed543c75fb0878763f809e03bf8ef6dedf54d5f4686e5da2204892ba16fde01f51f89fad54f8ff00fb59cde12f0e69bf0bbe1cde476da769f662c2eaf947eecab2e1f19e093ce7e8473d6b95d52cbe207c344b5b8875e8fc59a5a6d492de68764a9185180a47603b544b9efccd9d5254d5923e75f14785ae3c1fe27bdd2efa30b7766e639063861ebf8e3b5737acbed9368e3b0f71fe7f5cd7be7ed93a74573a8785bc450c687fb66ce48a465232cc983cfbe0e2bc02f0fda2e18f057b139e7d3f4af530f2e68dcf07191b7ba430ae49ce0d4b474a2ba4f3d051451400514514005145140051451400514514011c23e44ff76a4a6c1fea57e94ea0028a28a0028a28a0028a28a0028a28a0028a28a002bddbf633d0e2d6b4bd5a367da2df53b4b99531c4889b8a83f46e7f0af0b88e09fa7ae3ebfa57d21fb0bd805f06f882ef6e0c97d1c40fa8084ff5ae5c67f099e865b1fdf26687c67d7e4d73f6909bc3f1c8df6996cedec6100e4234a774840e9c03fa7b54eb693783eefc45f0db4165d43496264fb4c90891c89106f8d4600c8209f6f6af41bef86fa0f87bc75aa78fe48ae2e354116f8ccb2e52290a08d481f90ff0a9fc21f0b60d22cec669bf79ab43335ddc4c1ff89d4ee04f4da33fcbe95e4fb64b447bdc8db3e3cf18f846f3c19aedc69f7d0cb0b231f2cba6df3133c115f407ec8d737de3ff000a78763d3e38ee3c41e09d63cfb28dfacb17de31fb83c8c7ae29bfb4ceb7e13f8a3e01be5b0d52d6f3c49e19910c6b1e77491b300ea0e39c7b7a7e5e7bfb28fc4cbaf82bf1eb499a4f32dd24bb8d254718d8e186d247e5f5aeaa8e55293bad4cb0f6a7552be87ecd7c28f13c3e2ef0c5aea50ab469791ab3c67fe58c9dd0fa608239aeb9496dbc2b797bb6e47dd2c3071f5af3af84760b16a775a8584cbfd97ab05ba68148db14c7862becc307db27f0f4589b31f239c73c57cad46d3d773e8651b3ba24247af7ff003fe7dff3108193d3fcff009fce984feeff00cff9ff00f5d3e6b7fb3087f8bcc8849d71d6b1e51730f690038e9dbe9fe7fc698fb71f2f7eb9ff003fe7f3a44395ff003fe7ff00d7f9a37f43fe7fcfff005e975b1419ff001ff3fe7f2a6b1c1fd29ccdb4fe34c43e6cea9cfccdb727dbb7e1fe34f9ac4ee709fb407c64b7f843e0e9248d95b58bd1e559c47d4e72c7e9ebeb5f04f89a66f883e319efb50b833e95a2bb4d7723827ed975827049eaabdabd23f6b0f8a575e31f89dac5c5b13379177fd8fa5479f95581c3b8edc60e7d0547fb35fc0b1f13fc6915acfb5bc29e147f32e5c3edfed0bb2776c3ebea7f2f4c76d3f723ce7349b9cb911d7fecd7fb2cc7f132dad7c51e2eb599b4e6f9ec34a97e5128c82b2c83bf4e057d63a668f65a4592c36f6f6d0c4b185da918552a063b76c579f7c73f8f7a2fecd9e056bebcb66bed41e12d67a55ae5a49540c8e0676a01d4d7cfdf0f3f6a7f8c7fb4f78ca2b4f0bdd699e1cd2e55579e4b7d392e8c41ba202e0ee7e0761d07ad5d3a753113b2468e30a71729bb289f4a7c44fd9abe1ffc548a4fedaf08e877372f9cdd436eb05d027a1f31304e33debc67c4dff04aaf03ea377249a56bbe2ad255882b0f9f15c4718f45dc9bbb7524f35cefc5df883fb497c07f8c3a6f86afafadf575f122993469ee7438a18e745c972c131cae79afa73e1f7c17f8ff00e2ef07c97d1a780ef2fa44df6b6d2c735b34f807e5e3b9edeb9fcb7fecec446e8e296330d68cb996a783f86bfe0957e01d19da5d4b5af156b1ce7cb9678a28cafa1d881bf5af62f87bfb357807e13c0aba0f85f4bb4917fe5bbc026b83ebf3b02d5c9fece173f1d3f6b9d02e2facc785fc036697b7163be4b07bc995a0936395dcc0750464e46474eb5e47f19be0f7c7ff000d7ed4f17c3b9bc5be22d5b5cd562fb7e9f7d138b683ecb9024711a6146d1c71fd49a9781aee3cd2d8ba78ac33a9ecf995cfadb50d1a1d5f4d6b4bbb6b7bab564f2da19e359118639183918af983e3cfec551783a4bcf147816368ed1019af7451f76303abc5c7d72bef59bf12a7f8c5fb15ea5a7c9acf8af56f1468ba948b0226a90e248e4ff9e41b279217823b8e99af76f813f1e74ff8bbe1b37f6225b6b884aa5d5acb19125bc847420f63ebe959623055284ad2f23a29ca956873d3775a9f137c26f1a37c2af881f6ab09196d2e2437b0478c6132049191c72bc1c7bd7dfbe07f1247e25d06dafa17dd1dd2091187bff874af923f6f2f83107c33f17e97e2ad1e0f2348d5ae0ccf1aa9d905d63f7cbdf01e32c71eab5eb3fb12f88cea7f0ee4b5925129d36e5923c7388d8ee5e7fce7358546a4b9919c7dd972b3ded1d76af23f5e94a1d47f17f3ff003fe7f0aad04b94f7fe7d29e1f27bd7273337d0497fd6311df078ff00f57b7f9e2936e3a628c65bff00adf4f6ff003fc85fd6aa31bea4c9d853f5efeb499da7dff9519e7d69030cd5c62910ddc33b47ddce7a7f9fcaa187699f74876c6a773b13d077a92593039c73f87f9ff3f8f9a7ed3bf13d7e1efc3bb886190aea5ace6de151f7910fdf6ffbe73f955c7566723e44f8a5e335f1d7c51f899af3151a7ccb750aede576adbc81cfe3b857cc1f013e0bdc5e5cdbc93ef8669a013bc8460dac27a0cf50cfc7e75ebfaadc8b2f833346d2156d7a4963dc7ef79723b176fc231fad63fc13f899a1dcf8724965d534fb5bbbebd951639275490c31e1221cff00b3fcebdbc3c9c61a1e7d48a72d4eaafb438f4eb6b7d36c3c3f6f7f6adcb8628b907ae723258fbf7fcab9fd7bc4d1e956da6cd60ccba75c5c1222272609a3389223f876f6af44b6bb569e19a17465dc0a3a90cad8fa71ff00eaaf09f1ab369de2ef88964d2663d17c410ea71a6725126186c7fdf43f11ef5ad38dc552da6857fdae3466b7f817e151fc36bad5c451329ce62957728fc3047e75f38c872ed8f5afa6bf680864d7bf64bd1ef1d5bccb1b9b7b99063ee825d391f88af99678fca94aff007783f5af5307f058f13308fbf71b45145761e785145140051451400514514005145140051451400d87fd4afd29d4d87fd52fd29d4005145140051451400514514005145140051451400aadb7d7a7635f5a7ec6b611dbfc11b47451baf2fee1dcff007b6ed51fcabe4c8f925738dc31d702be9cfd8d3c5aabf083548376db8d0ee27b9191c0063dc0fe6b5c78ebba7a1e9e57fc6d4f58d56f9bc60daa6976e62686c6fac239ceec646f2ee3d3a28cfd6a6f8ad06abad78724d27418e49b5af135eae9b6ab18f9e30d92eded8506b8ff00d9db5099bc19a1dc5def9350f15adf5fcd230e1bc9718fd18915f487ec7365a36a5fb48ff696b17da7c31f843459ef23825930eb2beddcfb4fa461bfefa3d6be7aa49d3763e969d3e667e7efc42f84d6fa2786e3bfd2636867d3df6cec64e2650e01273e8c33f97b57ad7ed23fb30ea9e35d36f3c5de19d3ee6e2e349584ea51c0bbb6029b84980339e393edf8d53f135b47e27bb5d22d4ee6d7b54291053cf9666decdf40beb5f63fec7faf0d0be30ea96acdfe87addaf97e53fcd1cc63238c1f6fc2ba678c9c69a924634f0e9cda4735ff0004dffdafe3f14f822cb46d6ae02dc5b7fa333bb72add0039e99ff3cd7dc3617c2e2056e09e0f1dff00cff9ef5f097eda1fb0d6a5f06752d4be2b7c2d8e17d31809f5dd1198288f2dcba1cf1c9c9c7bd75bfb16fedd30f89ad6db45d799edae940086593900e300fa8f4c76ebd6bcdc4414e2ea53fb8f4e9cb95724f73ec5b8e6d1b1dc1e7f0fff005d5a9af16ffce9a16f3ad45bc6a922fddcf1dc71d6b3f4dd561bf8d25468e456c3641cee1fe7fcf5ae53c25f06e2f086af2dc47ae6b97162647961b096e09b6b62cc5b85f639eb5c3cd629c6e76aadf28fa52b1cff003a6226d4c372471f973fe7fce5e79359f5b9630f5acdd4f588344790eefde2dacf708323fe59a16ebdbb63f3ad261fcf1f8d707e3fd7e36f1cb68e5bf7abe1ad46f2520e1635f2f0093db39ff22a9ead13b5cf82eeb54b8d4fc4925c5bc6f79789fe8f6719e7cdbebb624647fb2a73f8d7db3f0bbc29a1fecb1f0124b8d4265fb1f862ce4d4b54ba72337139f98e4fa963815f2ffec35e148fc61f1934dbcba8da48f43d29bc48f9e54cf74e618339f48d188f4afa27f6c3f04cff0015fe15e85e05b5bdb7d3ff00e12cbfb87b8925236b456d6ed29ce7f87794049aec8479a7182f2318de29cd9e81fb037c0587f684b96f1ff8d7ce9af3c587fd1e103e5b1b297ee46320e0ec2338abbff04e0fd8fb4bf81d1f8c8ed86e3fb33c6faa69f672abeff3208a5c46738032013d3b8af9f6c7fe0aad6bfb397ec19e249345bed393e2369d2c3e1fb1b48e5576b675015e651ce546c241f5f5eff287c01ff82dc7c5ff00d9f3e1c5f685629a1eaf35c5c49770dddfda891e192566691b008dc496279cf20761cfd8c62a9c6318743e75c65554a7395b9b647ed37c7af875a7f8dfe3cfc266bcb8b75bcd1ed355bc86dd99773c4de5a1603ae3391e9d6bd8bc293db786a48ef2e248ed74fd354dc5c4f27ca90a2025893f4c8fa9afe663e3bffc142fe30fed17f132cfc59e20f196a49ace996a6cace5b2db682de22c58aa88c28e49ef93c0e7bd47e3aff8284fc6df895f0ee1f0a6b5f11bc4f7ba046a636b3fb5ed5957bef2305b3ee4d6ded37d0e2fecda6ec9cf6feb43f7dff61cf10d8ebff00f46d56cecd628358bed42ff002130cc65ba95831ea324367fc8adff008bfe2ed374efda9fe1ae9ed6ba7dc6b175a0eaaf24cd06f9e2b70f1e06ef4273fad7f3ddf017fe0a17f183f6695b28fc2be32d4adec6c06d8ecae1c4f6e17b8d8f903b74c702bd0751ff0082c7fc64d5ff00691d3fe255d5d69726ada7e9c74c16ff00665585e163961c72096f4a54e6a31e566b53014a5514e32e87ec1ffc1447e1fe89f16d3e0ae97a86e56b8f1dd94d843932a44923b2e3d3a83c77af23fdacbc3de1ff00d9bbf680d3bc49a606b3d2fc473db689ab45bff77e6cbbbc8948f5ca919ee0fd71f9e7f15bfe0b7df163e29fc5ef05789ee6cf43d3ad7c0f70d7167a7da41fbb91981566766c92c41233fcabdb3e247ed123fe0a34da5da2ea96da5c3a7db1f116a4e97091e6e9633f67854363241c93c606d3c74a2b4215a3252ec14684e838ba72ebf81f487ed2de0887e29fece7e30d29a232dee9d6726a766475135b8dfc0ff69415c75c35781ffc13ebc56175cd7348f319842b04910cfde89d599187fc04fe98f5c7d2ff000aee93c51e08865322cb26b5a2485d81c82d25bb07fccd7c6bfb1e5ccda2fc52f87f7c2393c9f16f8625b177c601b8b42401f5da7f4f6af89e56b9a2f63ea1495d347de302ab46add4e315300a476acfd1a7f3edd5bfd9dc7fcff9fe55783ed6fc7fafff005c571548d99a46c3f60f41f952390133ed9fc29a660cbd3ef7ff005bfc69bbf70fcbfa7ff5aa15c6da0127f9ff003f4ff3d82fb7ef67f2effe7fcfac7e66c3edc1fe47fa7e9f8d377f98ca38fcbfcfa56aaecc9b22d5f55b6d1ac26babc9561b5b58ccb23938000e7fcfd6be14fda33e2ddf7c53d6f52be05ffd29bec7a64238f291ced2ff0091c935eabfb5e7c7e5d61e5f0ce9b71b74fb7245ecebd2761d107af3fafe9ca7c2bf81b0dafc3fd63e21f8b219235b5b575d1f4fde576e78573ee4e08cfb74aeba49475918caf2d11e13e32f0aaf8cb51fec3b37296f6296de1fb231b6d26e2e24589d87fba8739e7bfbd76d7df093e197c36b83a0e93e06d0f59b5d1d9ede7bfd483c9717b28e1c8656031c63a7f8552f0a5f37c3e8348bc923f3664bf49e76ebb24924c06e7fba5baf5ab70a36e68cb79923396f7724ee24fe66bd08ca56b239f956e503a4e9fe1df127d8b4a85adf49bab7fb6da42ce5da0c10b24593c900f23d8d799697a0c7abfed39f14e3ba8d66b5992dd19186558305c7f2fd057551fc43d3bc41f1425d2ec59ae57c33a5dcdcdcca8d98d59d917603ed819c66ae597871ad3e276bfa946bb62d674eb26ce3a49112a47e231fad6b4e6e29a66328dd27d8a7f193418752f80de2cb148a38e3b7d2fcd8d54602f94cacb815f124eecf27cdc9c0e7d78ff3ff00d6e95f6c7c79f1245e19f827e23b995915ae2dfec712ff00799d87183f8fe55f145d7fae6fa9e339c726bd3cbdb699e56676d2c47451457a4790145145001451450014514500145145002170bd48a2992cfe5b631fad1413cc8745fea97e829d4d8b88d7e94ea0a0a28a2800a28a2800a28a2800a28a2800a28a28000715e8dfb2ef8e93c21f1164b1ba9563d37c416ef633973f2a960769fcebce680ccacaca76b290ca47622b3a90e68b89b50aae9cd491fa0df0e7c0034ff8256b74bfbcd43c03711c92468c0efb3983c7291f4cab67fd9fad73f3e9f63adf8abc53a7b5ddc5b6a0d710dcc375061247b67b751c7f79090723e95c8fec67fb592daea36f65a9796d78b09b3b8493eedfc0c36943fe7dbdebbbf8b7f0cd1b58b5bcd0ee57cf68c9d324271e7423936edcf0cbdbd87bd7cd54a72a555a9ffc03ec29d55529295339893e015d8977db6bf711dfca4dbc578b08516516d39600773c735a1fb377897c41f0bbc677ba4eab7d2df5ff008375086e63b973febed6520127273f89fd7151683f1a0dbda4d6da9d8cf0ead6a4ac9037041f5fa547e06babbf187c4bf106a570bfbbb8d1c5939c7f1ab8651ef800fe74fecd9929da575b9fa7fa38d3bc61e19961beb78afb4dd5600b2c522fcb2230e73f98fcb8ef5f9e1fb577ec7571fb33eb136ada7c6b6ba05f6a052cbca98b35b862586d73c8c7a1f5ea6bee5fd9a75efedff83be1f99b05bec811ff00de5e0fe35bbf18be0e685f1dfc0771e1df105bac90b1f360b855cc969228cab807af4e457892ad28cee8f57e35ef1f2d7ec69fb5ec965a8c1e19f11dc79d048562b5bf27e5ce3eebfa1f7f7afb2b4fbaf3e2ddb976b7209eff008d7e78fc7dfd96bc59f02ed354bcbab5b7bc30dec57161a95b46156f63247cae80e3202e7a7e7cd7d95fb37fc4f87e2c7c32d3b5580fcd245e5cc9b48d8ea30dc75a75f925efc7a8a37d9ee7a716fdd9fef01cf18ff3d7f5fcc0307fa52593ee86f199776db7017bf3919fea6918acb17cbc6d3861ef8fff0057e1f5c573eb18ea5eeec39416982fb9ce7a018af8d7c7ff001e2e2ebe29fc56bfb1f9a49fc237b6b65211958d432c2bcfbb49dbf2e95f4bfc72f1937c3df841e20d5d5b12436c6288e3abbfca3f2cf6ff00f5fc39a34cb69a378ca39181db6da5d81250f2f24b25c3f3ee231f5c67e9b518df56655276563d63f619b68edbc71f113f8bec765a0d829c0f9635824638f62c4febd7ad4bff000537f1669be12d0fc1f7dab69736a90c3a2ebac9125d7d9c79afe4468e7b9c12781d4fd0e25fd8d7c392699f11fc7371b8e2f349d06e081db70b9f5f6c7ff5ebc47fe0b9b34716bff09e2f33e7fecad41d932790d7000cfd76fd7fa776157ef9772252b519367c14ea00e8df3618867df93d8e7d79ebd7ad251457d71f2b76c15768e28a28a0404669be5ae29d41381406a34c6a7aa83f5af46fd9262b693e3f68d6975a24daf59ea0b2c535945204693e438c678c83cd79db74f4f7152596a175a45fc379657135ade5ab6f8a689ca3c6dd882282a32773f663f602d69f58f837e14865b39ac65b596f74b30cac3ccb758a778951ff00da0028af2efd9cfc31fda3fb2f784f5bb6599b54f877aaddea36f1c582f22299239a2e7b1524fe149ff049af88373e27f809a24b7d3c973711ebd7627919b733bbb2b64fae77673ea715db7ec433c5a26bbe2cf0bcff00eaf45f145fdb3a37fcf279dc631e9b5bf107bd7c7e323efb8a3eaa31b462cf63f0f78a2cf52d2f4bba85b31ea9189a021baa91bbf4adf73c9fc7fcff009ed9af9cfe0cf8a9b41f01dd69d3349e7f80bc5f75a43076f9d6dccecb1eeff80b0afa22dc2bc9d7a80463b8ebfe7ffad5c32beeca959ec38f1ffd7fc7fc3f5341ebf9f5fc7fc3f53416c9cfbfe5fe7fcf7a8e53b0fe591ebfe7fcf7a95a99bd01c6e9085fbdd3d2bc27f6bcfda523f877a14ba3d84eab793002e65561b901c6d5519fbc738ae83f6bbfda5acff671f00348a56ebc4dab7c9a658c7cbf7cc84738518eff00fd6af927f62bf086affb47fc6abdf1878926fb7699a3cbb7cb9a2dd13dd3027e5ff74ff9f5eda5877c9cefa1949fbdca7b27ecd9fb35cbe246b4f1378a2de68bcb7335969f9e9d089241c73df06ba8fdb67c4fe469da0f85ed9b06f4fda6e55071e5a9f97207b8fe55ee9a4daa8556f958b1c703031d31fa57c67f1e7c71ff0009efc69d6752565fb3d9cdf63807fb119c13f9d44759dc6ed1563c29fc6979e32f18ea5a2dc6c1a26a5f68b18a48e3c35a489f71f77fbcb9fe559c9e14f8a5a8d8ae86fab68f6da7ecd92ea916efb54aa074faf41c7a1e7b5767e0ad2a1d2d7548cc7fbf8f549e460c3a87f9d4e7dc356addf88ec7482c66ba8d707eeeef98f1e9ebfe7e9ebd395be14706eae6b7ec95f03b45f0f45f11b4bb6485ae93c1a6612c8a1a69dfce24b93ff011c0fd3ad73baf78a61f0e6876accc8da85dc43ecb06ec34cd8f4f4cd759fb25789d8fc4bf1478caf1a487c37a6f87e5d3994f02f6576caa67be0e6be75f89fe249be0e5edd6bda9ea5fda1e2cd5778d32c376e8f4ab72c704f6c81f4f5a51a6e756cf71c9a842e73ffb66fc4bfed4d52d3c2b6b346f1696a2e2f9939579c8fb839edcff00915e132c9e63672c7af27eb52df6a12ea17724d33b4d34ae5de46e4b9f7a82be870f45538d8f99c557f692d028a28adce50a28a2800a28a2800a28a2800a28a2802bdd7facfc28a2ebfd67e1450632dc9a2e225fa53a9b0ffaa5fa0a7506c1451450014514500145145001451450014514500145145004914b25aceb35bc8629a3c323ab156538ec7fcfe35f547eceff00185be2d7826e346ba9047ad69c9e640491cba81b19727b9183edf857ca7dab53c1de2bbbf01f892cf57b190acf6b2062aa7efae7953ec6b9713878d48ebba3d0c0e31d19d9ecf73ebef1de90fe3ef06dbf88ade1f275ad2d19678864f99b0e244c773dc7ff005eb8bf83bfb4c68fa16b72787eebfd4dfdef9f05e2fdd0ce00daf9ec0fd7fc3bef09fc48d3db41d2fc416f0c7fd91abce64be2bff2c1dd40391e991e9d2b8a93fe09b1e3cd53f688d021d1f489af7c31e22d423bab4d52de4492dd21ddbcee653f2e07ae2bc7a51a6af0a9a1eed573694e92bdcfbf7f612f1ec1ad781efac566132d95c978d81fe07cf4f6cff2afa2203e647edd31f97f9fcbbe0d7c3bfb10799f0b3e357883c2775228fb3ddcd6f1007878cb33211ebce466bee0d35b7dbab1dbf372727d47f9fc01af9dc4c6cee8f6a8fc29197e3cf0158fc4bf0eb69b788a645fde5bc8cc711c98e09c751cff009cd7ce7fb3878267f0dfc66beb2835a5d1b53d34ba6aba2c8a4c77233859a319ee307f1afaa1a1624f55efd7d3ff00d7f993ed5e37fb5e7825663a578a74dc693e28d3498e0d4631b6398005bcb98e40c3631cfeb5cf1bb7a1d31ec7a178c345d6355d2ad5b44d521d3f50b3b95954ca8648a5519055875c1ff273527823c277da069727f68ea5f6fbeba99a699d46d8d4b74541d8638acff83be2dbef1b781f4cd4b50b37b3bab88434aa0e55dba12a4718c8aeb5cee4603a63b0fa7f423af4fd41ccd6e67ca78c7edd3a91b5f829696e9f7750d5a089ff00da51ce0fe5dba7e95f28c368b7de0cd59ade390dc6b1e308ac54ecea21b38c28f7e653f8d7d75fb69686daafc0992755f9b4bd4adee58f60bbb693edd6be5ef0eea969e0df821a3f892fbf7967a4fc4dbe7b90c0b6e5fdc2a6e0064f0074fe55d54a5eee863522db47d23f03fc311e93e33f88925bc8c62b6bcd33448f2bdad2ca30c07d1ddebe16ff0082cff8c9bc49fb61d8f87e1ccebe16d0adecbcb8d7912480ccc3afab8cfb7e35fa33f00bc37f62f0fc725c49ba6d62fe7d6ef5dc1420cadbf073fdd5c0ff0080d7c563f6751fb407c78f14fc4cd7a4db0788f5279ace246dc4dbafc8983d81541cf7ebd2bb300d2a9cef73b30f9754c57eea9edd4f8b3c35fb3ff893c5526d861f2ce400aa8d231fc00fe75d8dc7ec37e3682c7ed1f63ba2a002736adcff0033e9ce3bd7e86f85fc0fa5f846c16df4cb1b7b58d475551b98fae7af35a3f3019fc6bdd7889b3e930fc0b8650fdedee7e49f8b7c03ac7812665d4ad59554ed32283b47d78c8358b15c2ca3aaeef40735fa8df18bf676d13e30e9932c90c56fa84830b3041b64cf50e3bfd7af35f0e7c69fd90b50f05f8beea10b0dbaa300b1aba85618e4ae58123a718cf27a56f47109e933e5b3be12ab86973d0d6278d1b9d83ef2f4e09618ed8fcf35b5e12f03ea5e2f97f72bf67b7ef34aa718f51ebdabd53e00fec4b75f14ef649dee23f2619191f3c0520f23af27be057d99f0c7f657f0cfc3eb38fceb58f51b98c603ca3e54fa0a9a98ae902325e13af88f7aae913e0a6fd9ef50169e625e6ee324b5b32a7e75c87893c1da9785415bbb560ac0e248c6e4fcff0011f8d7eb2c3a058dbc1e5a59daac7fdd112edfcb15c77c42fd9b3c2bf10b4f991ac61d3eea4e5668570b9ff697a1fcab38e2a4be23e8311c0d0e5bd37a9c1ffc11df5884fc17d52d77379fa6ebc6765eea1a34c103f022bda74785fc01fb7d78d2ce32cb0f8823b7d6e0f9481fbc897763fe06add3b935e51fb0b7c16bcf80df1b3c59e1c994476bacd82ea366c0fc9218a4556c7d15c9c7b57b8fed2368be12f8f7f0afc604116fa82dc787ee9b0739c8921cff00df4e3279fcabc3c772f3f323c5ad869d14a94fa1c27c54b19bc25f1e7e2fe8b189122f13e971f882d39e1a56456247fc0e361fe4d7be7c0ff1baf8fbe1be8dab2b2bc93da47e6153d1c0c1fcce7fcf5f2df8dba18bdfdb1be1feddbbb5cf09cd04c08c82229a45e477ff00583ad3ff00616d4e74f09eb5a3c8df268fa94912e7df27fce3d6b879af1b9c324d688fa06390055ef803a7e1fe1fe7b43a85d269b6735ccc4086d2332b93d30a39fe552274e7f03e9ef5c2fed35e288fc27f013c5179249e579902db2b676f323851fceb38ef627a6a7e7dfed6fe3fb8f1c7896eb544924bdf12f882f56d6c554e5ed61270a883f87231ff00d7afb57f644f8036ff0004be1469da3a999ae362dd5e3b9c969dc65bfcff00f5abe64fd89fe1841f14ff00688d475bd50acd6be1351e44607c8d719c29f4e3ad7df1a75bb410ae460b7241ed5dd56b351e544538daf2664fc47f12af82fe1debba96028b0b2924439da37e0e3f522be138ee560d3fcfb893c98f634f712b7f0ff131e7ea6beaafdb6fc4074df82d0d8a36d7d72fa3808ee635cb1e3f0af817f6c7f12cde1cf83124366ccb26a57696b332f1e5c7b49c67b6718fc2ab074d4aa24cc3112e58f3156dbe330f14cfac5d698863b7bfb9db1ca46d62b126ccfa0ce2b2bc2b70bf113c53269f6172d2470e4dddd8f9a38fd81eec7a7f915f3b689aaeb17491e8da6dc5c9174f8482238c935f5cfc11f85fff000ac3c156b66cbfe9d3b79b74df7b73b0e9f8671f857b989a71a513ccc2621d67b1d6eb3e27b5f87fe0491ee246b7d074788cbe483832c98e09ec589ed8af893e20f8e2efe2378baf357bb66f3af1da419fe04e70a07618ff003dcfaffeda1f1305cea16be15b5999a1b3fdfdf15e37c8465509f61fe7a8af032307d7deba7034125cef738f32c45dfb35b0514515e89e4051451400514514005145140051451400507914514011cd0b48d918e9453cb63d7f2a2825c5090ffa95fa53a9b0ff00aa5fa0a75050514514005145140051451400514514005145140051451400514500e0d007b9fec67e3c54bbd47c2b79b25b5be432c31c872a4e0ee5c7bf5fc2bec1f81bf136f3e0769ba9db68fe77d9af60648a37b9765b576041650738e0d7e6c683e22b9f0bebb67a95a332dc59481d483c9c76fcabed3f845f1674ff00893e1e86f2d654fb494027833f344ddf8f4af0f32c336ee7d265b8abd3e4bea8ed7c33e206f027c6bf0a6b4ceecb7521b4ba909c6e63f32e4fa9cb727d6bf427c337eb7b688ca38603d8e33fe7f9d7e70fc415fb5780b50995d566d3f6de472336d019181fcfa8e3d7f3fb73f663f8910fc47f85da2ea70c8b27daad558b03dc0f6fa57cee228b51bb3dea3535b1eb08e653d17e6fe7807fcfe1ef59be34f0569ff127c27a8787b5419b0d56192d9c8eb1ee040607b639391d318eb57ad9bcc4cf7c671ea463fc73fe4e660ddd59be6fd73dff00cf4c7a66bcdd4ee8b3c4ff0064cf0e6b7f0df43d5bc27acea0d7d2f84f537b5b6f317e636ac4189f9ea0823f11ec6bdb361545ec579fa7f9cf6f4f4af35f8f8baaf82efedfc6da27d98ad9c5141ad24800f3adc4aa37e719f9431fc057a1dbc8b31668df7a70ca7a6437239fc4ff00f5a88ddad424d943c5fe1387c6de12d5b46b8ff57a95b345f46fe1fc881f88af8b7c39e139351fd997e28e8b756b24d71e15f1e59eab771c6373a5bb7d9da561dc7c8921c7b57dcb1b379a3d8f7e83fc9edfe479845e06b4f0d7ed35e268cc2b268bf123c3b1dc5cc381b3cfb690c5271ee92a9efdeb6854e52524f425fda0f5fd5342f807e30d43c2f6e6f2ea4b5096ed1b60a5bc9805d40eea873f87b5795787edace2d16ca3d3d95ac628238e1233d0281dff005af54f833a8cde13b9d73c19a918e49fc33379316f6cfdbac241fb96f5fbbf29f42bed5c4fc47f8651fc1af12bdc59cfff0014d6b77216ce3dbf359cec398f8fe12738c7e95dd83a8a335cc7d170fe2a14f11cb2ea55117967b9f7ff003fe7fa4724595eff00fd7ff3fe79e14dc7f0b70d9a576c9fc7fcff009ffeb03ef68cfd1b46ae8ae616656ea383c8ed5e55a8fec95a2ea735c5e349249aa4adbfcc9794240e33d4f4038cfafae6bd7621cff87f9ff3fa972c4a22f5f97d28e530a9858555ef9c7fc26f87ebf0dbc19169de5c0926f677f2461727f015d3819c63f0e3f3a5e14f6ff39f7a3763bf4f7ffebfb7f9e2a429518d38f2c46b26d51ef4da37714a06681b307c6be214f017893c1fe2c919628347d5d2c6f24794a27d9eec794db8f4c060a7fce2bbbfdb174e8f5bf815a7c90ccbf68d2fc63a335b156ddbda59bca3d339e1ff001af2bf89bf0e2eff0068dd734ff8796bba3d39a68f54d6ae15b1e5431b7cb183eac48ff0f4f6ef893f0eede7d3bc1fe19d3f74305c7882cb51705c1296f659704f3fdedbf9d7958c9538eacfcff88a51788b20d7fc1c2f7f6b8f0d6a5248af0f87bc31a86f4c72be65c02a4fe4d587fb1bf868e9df0ef50d41d76beb5abdd5ca923f87cc217fafe15bd33dc5f7c4cf8a1aa224816df4eb6d26c98a9024cc6d2391ff00027c6471c575df0f3c1e3c1de0bd1f4d5000b1b7553c60ee3f313f89af3954d0f96953d4d2913cb18ebeff0095793feda566dad7c159b4dc8f25a75bfb87182cb1c07781cff79b68fad7b049185db9e42f3f5ae6fe21780a2f1edb59d8cdc5aadca4b7391feb510ef119f6240c8f6a952b19f2ea70ff00b27fc0987e107c2bb58e4855754d6986a7a833801c3c986da7e8081debd51c2805476e3915238111ee3774c761dbfa7f9151f94cd22af77c63f1abbdc55257d11f367edc7af2def8cbc39a2ab73650bddc83d19f2a323e9cd715fb2b781fc33f1e3c2ff10341f146956faa68d7b7b084695b6b4690e41742082bf303c8acbfdadfe245bb7c4af1c6bccfbadb43b630c7b4f04c6847eac7a7b5798fecfdf1aa3bbf02c737876fa4b76bab436b7e0fde123125c9f739273dc57a34684bd9f3a392a4e3cdcacd39fe0c7c39f873e2dbeff842b43682dede56896f2eae0dc4d360f504fdd1d3802a978e7c6b6df0fbc17a8eb970cabf63426252d8f3243c28fccff3ad4b5205b88a3dcb80705b8f7af98ff6bbf8c96de30d4e1f0ee9b379963a6b96b975fbb34c38fc40fea7dabbb094ea549da471626a46941b4791eb9acdc6b9abdc5f5e48d2dddd48d2ca49ee7a83fcbe83f2a34e77de7269b5f4b18a4ac8f97949c9dd8514514c90a28a2800a28a2800a28a2800a28a2800a0f4a28a00639c9ff5817da8a8ae57127e145066e489a1ff0054bf4a75362188d7e94ea0d028a28a0028a28a0028a28a0028a28a0028a28a0028a28a0029c91f980fb7ad36a48db09ce0f3d0f4ff0027fc39a0a8efa8df298fd38e6ae687e21d47c2f7ab75a6de4f633a8c878db693fe38ff001aaec72dc9ddcfa8ebd3e9d3bf3413c9fbd8ebcf7247f51d79fcea5d9ab32e3eebbc59d46b5f187c51e38863d3758d7efe6b39992364771b146ee7207bfafd6bf433fe0959e2ebef0de93abf827529f371e1e9f7420b7fac85f9561fa7f9c57e6248731372dc723eb5f7afecf9f10e3f02fc56f01f8a1b6ac7e26d262d3aef71eaeab9527b67e523fc2bc8cd29c553b247bf93d69d4a8dc9ec7e9969d71e6c6a79f987ebfe455ecefc7fb591d7afe3f97d47d39c3f0b6a2ba9e9504f1e0ac8a194f4ebcd6ec6bb9547e78edcff004e71e95f1753467d4c7b15b56d061f18787f53d126c04d66ce5b2271c8322103af7c9079e87f0ae5fe05eb936bdf0abc3d7170dbee3ec22d6e0639f360263618faa9e3fc9ecacdfecd7714cbf7a39013f9ff00faff0013f85707f0753fb2755f1a68eb1ac31e8be2ab9489067fd54ca93af5ff007cff0091508bbe8776cbbb39f6cfd7f973fe1f4a8a5d22de7b88277855ae2d51e38a4eea1f1b87e83f2a9947cabd718007b7b8fe5fe346fc8faff9fcfb7a7f2a2f6d03ccf3df8d5027833c61e13f1c056558671a06ac546775ace71139e47dc976fae031eb5bde37f042fc46f879ac787e5c7da2ee0716d21e3cb9d466361cf0738fcfb62ae7c48f0db78c3e1af8974b8d8b4f79a74c60c1fbb2c6a5e33f8328aa9f0c7c5fff00095782f41d76305db50b082f0b71b836df9ff97f2aaa6e49dd154eea4a4ba1f3f786f51935af0f5b4f3285b841e4dcaffcf3993e5914fd181ff3c569fde42defdbfcff009f7efe65f183c5dff0cf5fb6c7893c337d349fd8be2c64d7f4bdcd958ccf9f3117e9229e31dfdebd1a0979560df29ee0f515f51869de08fd3729c6aad4bcd165460fe3dfb7f9e3fcf34edd95dbf873dbeb4c0eb8fe1e98e4f14be62e7ef76fef5751eca22910a0dd9fc09ff3eff99a6e71dfa7f9f5f61fe7156197d7b1c9f6ff003f95412615f1efebd2a5a264ac4551dddf47a5d94d7529db15ba191bdf1d87b9a5b9ba8ecade49a6916286252ceec70140ef5e29e2cf8b49f1b3e31f863c0fa3976d26ff00538d2f274e3cf44cb363fd9c29e7bd6727647978ec642853bc8fab3f669f87ada47863edb750b0d5bc4d37db2e0b1c3a23604687d368c1c7f3ab7e0fbe93c79f14bc55af2c6a74db191343d25b706f33cacf9f271c72e71ff01abbe38f1e2fc2af847e22f11471fef34db168b4f83a6e9dff0077047f8b15ff00f552fc18f003fc3af86de1fd164647b9d3ec95af24c7335cc99791cfb9624d7cee23de9ea7e638cacead6736cebcc6a6168dbe657fbd9fe2fad1249e5aff009f4a75473f2bfee9e6b04714b61ce32739f41c76ac5d2bc5ebab78c75ad2e38dbfe24d2450cb2e7e56775dc40fa0c56d599f36ea18c9fbce01f7f5ff003fe4f07f05545ce8bad6a876b49adebf7d76589ce156668947d02c6053eb6279958edbefdc469b725db68e3afd3f2acff146b51e87e1ad6358936ac3a642f2649c7214e3fc29dafeab71a4e8377796d6cd7d73671b4a902fde948e703b67d2bc2fe377c5ad4fc5df043c4577fd83aa78774d1025aa0bc7024ba9a471d140ed83f9d74538a7a33093ea8f86ff006c2f1ccba6fc1774695bed9e28d43749ea53e676cfe6bcff008d7cdfe08f897ac7c37bf926d1ee840b37de8ca0647ea00c7e7c8eff00afa47edbfae4977e3eb1d2232df67d0ed11241d9657e48e9e9ebff00ebf11afb2c0d18aa0933e5b1d889aaeec7a47893f6a9f187887477b06be821824c891a081637907a6e1c81f4c7e15e732cad34acedcb312c4fa9a6d15dd1a718fc28f3aa569cfe2770a28a2a8cc28a28a0028a28a0028a28a0028a28a0028a28a002863b4668a47fb8df4a00ad75265c7d28a73c60e323b51407b16c9a1ff54bf414ea6c4731afd29d40051451400514514005145140051451400514514005145140051451400e8ce1c7f3f4a97a73e9dfd3bf1fcc74ee39a8a33871fcfd2a5e87fdd3827d3e9fcc74ee39a4691d863a304fe1dbd7fc3f3fe95f577c2f91bc5bfb31e8f70bbdae347c5ca95c6e56824c9c7d5735f29bfcd0febc0e9ebec3ff00d42be9efd8a3575bdf8592d8c8a4adbea0f0c8b9fbc92203d3df07af15c19845ba773d3cae56abf23f483f640f888be31f86f6c3cdcc9627cb27fd86f990fe58af6d84b2d9a49c9fdef96327db3fe7d6be17fd83fc72fe14f1dc9a0cd295594bd812dc65a325e33f8af1f87d31f7069975bfc3fbb006dbfe707a028315f175e1ef6a7d853a89c6e8b2d26f1f2e59b19193dfa8ff001fcbb038e2f4c12e93fb4078bed58ab41e22b0b2d6edbe5eaf1af9137fe82a4fd7f3ec262d6e595d48650b9cf7241ffeb7d79f535c4fc6dbd5f0addf843c5ccfb63d1b521a65f939c7d92e884c9e3242bed6fccf15c691bad4ef0fc8f9fe1fe1e33b875ff3f8d398e59874cfb75edcff009e7b557b31c346db709c027fbb9273f8f1522b6d6c1dddcfd38ff3f99ee714edd0398b5a5c8a356b666dbb5db6907ba9e0fe9c7d2bcc3f6788974bf86b0e92db964f0dea57fa3b2b1e9e54efb73edb0a91ed5e8f23f96cac47dd39fa7393fe7db35e5be11f108d13f695f8a1e1778e38e39a5b2f12588527e78e681526c7a7ef17271d734e31771dcf15ff0082ad7c201e28d3fc09e2cb542b7da7c371a579ebf781244b1a93cffb607bf5af12f833fb5d9d1b465b1d7ede69bece3caf323c192261d430ff000afb3ff6cdd064f16fec95e2e6b5b792eafbc3e22d6ed154f25a160481f5427f3c579aff00c1347f650f85ff00b5f7ecfd71aa78b344336a1ad6a573326a5673b437968bb99405e48e303ef29fcb8af7b2cbcfdc3ae9e6cb0305513d7a9c8e97fb49f82f5303fe27096ec4671346531ed9ad28be367842587cc5f1169bb47ac98356fc49ff0004914f07fedf1a6fc3b9b56d52f7c0faa68727886cef76aa5dcd0a38468cb05dbb9588078ef5b9fb53ff00c1137fe14ffc12f1378fbc1de30bcd6ed7c3b08d425d2751b348e64b718df8915b0fb41ce4aaf07a57a1ece6af75b6e7a71e37a7eea6d6bb1c75f7ed11e0eb28f9d7eda5dbda3cbff2ae7bc43fb60784f49b66fb18bed466c70ab1f96a7a776ff035affb10ff00c12aee3f6a7f87763e2bd67c4b73e1fd36fae25482daded16595d636da58b960141e46706a1ff82a8ffc13e7c3ff00b14c3e00bef07de6b1aa5af8bad6f45c45aa4c8c629adca67698d07044830083d3eb4acdc39f5b0ea7185ea2a37f799e03f14fe3d6b1f139c2cee2d2c5385b68ce17fe05eb5b5ff04f69e1f15fed3f71790ab4d0f86aca4cbe303cc7f978fa0ce7e9f5afb4bf631ff82627c39d07e0be83e38f8a9a4bdf5f47026a772b35fba5ac7c075431e003818eb9ae07f64af07786b51f8abf15bc55e1bd36cec749d77c4d27f64c76d1048d2d40217681db3cfe359e2af1c3f3c9597e67cee2b38fad621d2bddadcf45f8cf62be32f10fc39f0590a61bed54f88f525247fc7a592e501eff0034ec9f5c1f4af4db295a65691b6ee95cb67a71db15c2e8969fdb7fb45f8cf5465678f41d2ec3c356ecd82119835ccfb7bf3e6460ff00bb5e811a62350474001af99949b7a12e49e887039155f7830dc673f79546454ec7627d07ad646a1e33d1f4ad384d73a9e9f6f0e93334da8079d5644500151b49c927b7f8d5d28dcc2a32ddeeb30787b43d4352b97db1697693df4a49c6d11a337f4ae5be075b1b6f845e17fdd792d2e9f1dd329727065fde1273fef5617ed0dae4be29fd9c752d3f4bc1bbf1c98744b357f91b6dc4803b63afcb1863f857a169d68ba6cab0c6cbe4daa476a80740a802e07e23f4a1a571c6378dc91dbd3e5f6cd783fedcde268edb46f0ce8ecdb52e2e9f50b80c7e5f2e21c13f89af79ba258ab28c2b0cd7c49ff0545f1ac9a4eafa9a5bbe6e63d32df49b650c47ef6e24f988c743b73f957461d5e6918d48daf73e1cf8f77d26a3a4daea574a166f156a175a98c8c130ab7971fe833fe707c9e4186ea0e79e2bd67f6c081741f8a36ba0216f2fc39a45b58b67a072a1db8e8396cf1fd335e4d236e6e3a67d2bedf0b1b5347c6e3a49d46368a28ae938c28a28a0028a28a0028a28a0028a28a0028a28a0028a28a00291d77ae2968a00ab302243453aebfd67e1450632dc9a2ff54bf414ea6c3fea97e829d41b0514514005145140051451400514514005145140051451400539519fa0a6d4917dc39ff0fccff2fa74a071d46a02a7f03ce7d45484e093e9ce7d067b7e6083c77a1ce073fc391c0c63fce7f0e78a1bf0ebe9f28ff24e703ae7b5496b408b72920e781c73f77ffd5cff009e6be82fd87f5712e97e20b1f9731cd0ce17d07238fc6be7d2493f4ec7b7a67e878e7b1af64fd8aef043e3cd5a13b8fdaac4b839feebaf5fcfafd6b9718af459db97cad591f482ebcfe04f8a1a7ead6efb7edc17e63dae2204afe6b91ffd7cd7df5a37c5ed26dbc176779797915958eb5246f1dc4cdb2289f673b9bb0f7e9fd3e01f1b68abe26f0f47642e3c89a49d5ed5c2e7f7a012a3f1c62bd93f61bfdab34bd7b456f0aebcabf68b798c4f0dca8611c99ee1bb67a7a7ad7c8d5a6e51e647d4d196bca7d63e1af89569e3bf126b5fd9f776ba8e9d62f0dbc37709dd1ce7cb01b0dd0f3c71ff00d7ad7d7741b7f1b785356d0ef0e6df5ab592d5c7f1062a4ab0fa30073d6a3d112d6cf4f8d2ce0b786df960912854c91e838f7ab91bef04fcaadbc11d9571cff2c9ff00f5d79b53b9e946e99ce7c1bbfd42ebe1f68bfdb092c7aa416e2d2e4c802f9b2c6761603df6823eb5d6ac8a09c37af3f4ff003fe78ae4fe2f25c5a7c34bcd42d64786e34531ea0157ab22302ca7ea3775ef9fa5741637d1df5ac334327991dc224b1b7f7830cff5fe759c65729e858999548cf6e781d3b71fe7ae3f0f99ff006b7f18bfc1efdac3c1be3007166da62d9ea58ff9696cd26d39ff0074ed3f4afa4d9770dbb72db4631fe3fe7f91af9c3f6f7d0a4bed53c2f79243bec65b39f4f989195e58301f5e335ad38fbda1329687d09e1bd42d6ee2d8de4dc59dd44c8c1be659a2707f9835f32fc15b2f117ec61fb465e787741d620b1d3f50b87bcd3ec2f97165a846ec5b62b63e56e48fafd6b4bf62bf8dada8dac9e0bd6597fb5b4351f619893fe976bd075e4b2f4fc2bdd3e227c37d0fe2c6831d9eb569f68fb3b6eb79d0ed9ad1872191ba83d3ebe9c56fed2ad097353dcc6508d68f2c96837e2b7eddb2787fe2cfc2ff00106b1e12f1469eda5c777a0ea9225a9b9b5586eb610cb2a672a1e307900e3d38af5af8bffb697c35bbfd9cfc5f676be2ff000ede5d788f40bfd360b76ba45949785d47c870c3923b75c74c5792f81746d53c25a7b595d5f8d42da3e2de43feb36740ae3a647ae2b51f4ab42eacd6565b939526d93233cfa57a34f3caabe249dcf26ae4b45d9c5b470bff0004dafdb5fc1be04fd983c0ba5eb335dc3a9c7a73bcd6f69672dc3cb29998b6ddab819c8eb8e82bcfff00e0a33e2cf1c7ed73f15fe1f78834fd3ffe117f877f0fd679b1afc82d5afa49245cfeec65bf800c11ce7e95ef1a88b8b1d376e956561f6c881118914468493df68cf61c578f788bf668f127c59d585d78c7c551bc31fdcb2b08cac310f41bba9e3afd7d689673374fd925a336fecd8aabedf767cabfb4a7c71f885fb65eab63e059bc4d7ba95bacea64b5d397ecf676b0a31c290bf7db81d7a601e2bec5fd95be09afc2af0669ba4e3126e532a8ce01adaf863f003c2bf08e161a3e976f1cd21dd24ee81a590fa938a87f68df8b4bf04fe126aba943b5b57ba85ad34c889c1695c6dc8e9f74735cb5b1d52b2e59743a68e1e14af2b6aca7fb3fea4be24d0fc41abaeedbad789f50b80e7ac91c4fe4a1fa6138af4443d7d8fa579afecc3a29f0e7c0ff000cd91dbfb9b2deedfdf77f9cb7e2589af4a8d704fe59ae1e5b6e6fcd763986e5ae175bfd9e7c27e22f17c9af6a1a62cd7ec518b3487612bd32bd0d772edb71f5c573be3fd766b1834bb3b529f6ad5aed2240d9e231f33b7e007e66857e80c8afbc1afab78df47bc98c234dd123692087ae6e1b0a1bf05ce3eb5bd0c6ac547f17527bfafe7d3f0cfbd34b6d1cec655e3a75e9fe1448ed186dadfec927bff9c11fe453eb72a36b11c6db0e0fddfbc476e2bf38ff00687f10afed05fb70dbe8b67b65b4d36f8dedd9ddc6e5f9635cfb019e3fc6bec8fdb0be3bd9fecfff0005f53d4ee2644b9b881e3823dd867254ff00fabf1af85ff630d2ef3ec7e36f881aa1dd79269b75aaef7196506364887e2cc08fa0af5b054f47525f2386b49e88f9cff6b9f165af8e7f68ff00196ab672adc5adc5fb470301fc118083f0e073ed5e6756ee999add5a462cf212ee7d4939c9fcbaff003aa95f5f46368247c7e3257aad8514515a9ca145145001451450014514500145145001451450014514500141a28a00af75feb3f0a2ac51410e17771146147d296914e547d29682c28a28a0028a28a0028a28a0028a28a0028a28a0028a28a0028a28a0028a555dcd8ff22944249edee7d3fcf5e281d98a1c6c55fc79e9dff9f1e9fd6bd37f646d41acfe35c3179842dd59cc8723927191fcb35e669190ebf5ea0f43fd7b74aeb7e026b3fd83f1a7c3b7195556b911139c001c63fa9158e215e9b474e1656a916cfb0bc5570f6de0dfb7c791369f34176bcfdcdb2a939fc0d72df1c7e195f1d70f8bbc2a5adfc456396b8813817d18e78f7c7e75da496035cd0ef2c47cdf6889e201b920f4fd314ff0aea5fda5e1bd3ef198f99242bbd8f50e3e56cfe20d7cafb4e495cfaa6ae8f47fd863fe0a2363e32b78b40f124e6cf508488f64b90c8c383dbfc8fc457dad63a9c57d6cb35bbac8adcab020823fc9afc98fda03f6789fc4b7abe21f0a62cfc416df34d0467ca6b9efb8631cf1fa57a7fec2bff0526bcf0ceb50f833e21f996b346e208aea51b70d9c6d719e2a711838d587b4a3bf546d471128be4a9f79fa4d6662d4dbecf71b4dbdd2982404e37ab2907f9ff9e6b82fd9df50ba8fe1adae977df2ea1e19bab8d0ee771dc7303b08dfd798f69f7ae8f45f135bead691dcdb48b2c7201223a7218119cd791f83bc71ff0008cfeda3f13fc3370eab0eb4b67ae58296c299042ab2851ee003c578becedf11e92ee7bd955087a771df8e0ff87f9e95cefc48f02dafc4cf05df68774ab8ba526090ff00cb2719da7d3f2ad8b5bf59615600952320f4cf4ff03fa7a54e572aadfc430dc7f9fa7d3f2a9d986e7e7c7c43f09ebbf0c3c60af6d3369fe25f0fb9304b8ff5ebfd54f5ff00f566bdfbf671fdb9f41f8b11dae97adcd0f87fc4d18f2a4b5b96d893bf0328c4631ed5e87fb427c0c8fe31f87bccb2558fc4564a7ecefb79940fe06f5cf3f4af823e25784747b8d664b4d4d64b3d66df3e62471319236ce0640e7fcfe5df87946aae492d4e3a9cd095e3d4fd33865fb644b22b798add0839cf7feb4edfb0e76f7e9e95f98da46a5e35f8630c6da17c42d734e863c98adcdec8d1e338c796c4afe9e95d0bfed6bf1a3422817c651ceacb950d650c8c323f8895f7fe54a5868deca452ac7e8b6ec52c4ad336d4058fa28cd7e775c7eda7f18becaca7c61a6edea5c69d12b7a609d9ebe9589e2dfda63e2578b90d8defc44d5312800c1a4b7945baff0012018ce7a16c7e7c11c25fa932c425b1f787c65fda57c23f02f4d90eada8c371ab1cac1a65b9f32e256e7a81f747b9af9534cd4fc4dfb5e7c5c86f356dd0a97dd0daaf3169b071d474dc71df9af25f0a7862c74bbd4692492f355b872cd2cae666dfeacdfcfe9eb5f717ecc7f0cecfc1fe0e49a29239f50bc5f32e655f9b1d70b903b7a52a918c2365b85394aa3d763d2fc2fa2c7a1e956f6b0afee6de311203e80607f2abec76fe7f423fcff9f6456f2411b5bdb9ff003fe7eb482612a31e9b4fad73735d9bcacf6122df248aa172738503d6b85d16effe135f8bdae6a4b233697e1945d2ac471b24b82333b8fa642f7fd38e87e24f8dadfe18fc3ad6b5e9994b6996dfba4276f9b3be163407d4b15ac8f853e188fc11f0ef4bd35a3ff488d1ae6f0ee2c5ee253bdc9279ce481f851d4708bea7565d517fdac01c76ff003fa7f2e7fe237c49d27e13f82afbc41aedd4367a5d8ae5e494e031ec07af6fcbdaa8fc5df8c7e1ff00811e099f5ef125da5bdbc6a7c9b70c3cebb7c1c222f726be12f8e9e3ff0010fed9be24b6bef132b693e11b221f4ed02391be7f479fb13c0aeaa1414a4b9b631ad3b5fb9e73f1c3e28788ff006f8f8c2da9ceada7f81b4b9b16d0bfdd9c291db8c920fd39ea6bd87c4da7c1f0c7f62bf115dabc769378a1dac6dc07da4db5b217600fe03f3fcb3b4bd02345b5d3ed2de38d66916148e25da141207415df7edffa5af85ff669d6b4c8e36687c17e16b7f3176ee4fb4ea17714639e3e6088c47fbd9af4255f9a71a70d8e4847dd94d9f9897b26f863c74da073cff9edd2aad58ba1b5f6b6dc2f192793dbf98cfd4d57afae86c7c6d6779b61451455190514514005145140051451400514514005145140051451400514523b6c5cd002d150fda18f614503e564c3a5140e945020a28a2800a28a2800a28a2800a28a2800a28a2800a28a2800a28a2801c870e2a4f3549e4f18fcbd38ef8f7ed50d1414a5626278ec413cfa103d3e831e879c558d12f5b4cf11e9d75bb06daea39738c9e181cd54493e75fc39ce0fe7dbff00ad4b306f2cedfe1c609e3b647d3bf7a992d2c691959a67e8068d72bbc491f2acde7211d086e7b7d7fce2aa7862e7fb0b54d42c70c56c7524b88d4af0d0cac0fd319c8fff005d50f85fac8d63c0da35c0f98cd6109ce30385db8fcc63f0ab9e233fd95afd8df0188efa36b19dbbee077c7faf1f8d7c6d78fbee27d7d396899f537ed47f0a2d6ebc0365e2cd36cd61bdb011a5e2c0a155e27030c71e95f1cfc6afd9f74bf8b3a7cd3246965ad46a5a1ba45c79c40e038f4fe59fc6bf453e17dd5afc4bf85b671dd2eeb6d634d582507b7cb827f035f167c44f0d6a1e05d66facdb72dc68b23472c6c7fd6c633b4827ae4571e1ebce9d4b2675d6a7194533ceff0066bfdbebc5bfb246bf6be13f8816925e787e3fdda5d0cb49020e8ca71f3a8f4afa13f689f1ed9f88fc7de12f8a1e11d42df5246b64911a23feb021daf137fbd1ff009cd78d6bda2687f173c331dbea16f1de4320f9491fbc80ff00b2dd4115e21a9f847c65fb2b6af1ea1a4dddc6b1e165937b41b8b220c7cc193a29f71d7dabd7f674abefa48e38d79d256dd7e47e9ffec7dfb41c1f1dbe11daea9b963b886e25b49e363f3028d804f7e460ff008d7b34378d239dbdfa0febfccff939fcc5ff008268fc7eb2b0f8fdad7876da56874df164726a50c1237fc7bdc0e5907e47815fa53a26a3f6cb68dbe5dd80d962704735e363b093a5535d8efc2d6f6b0e64797fc78f8eba825e5e785fc137220d46d543eadac6729a5c7fdd5e305cf4fc6bc93c1df03a6d4fc2faa5c5bac967612307b9d4a583cebfd43e62cdb09e402c7b6073d2bea0d43c03a2eada5ddd8dc69d6ab0ea131b8ba58d769b871fde23af619ad9b6b4b5d36cee21b78e18e36408b0000288c1e4e3b76ae5a729b6adfd686f2b2573e4c5d3a2d1f2b1d9db69b6f1feea2b710896eae383f79f048cf1c0a897e0ff008cfe216a96f1e9be19b3b4855f69bcd42348d211d9953ab9e73fd7a57d4b0e81a54f7915e4765666641b51d501c7b8ff00eb56916dbc67ef1ddcf527d7fcfb54c79a2d3bec92fb83dd773e611fb01dd5b6916f6736b49ab7daa5f3af165cc310624e42a8248518f5f4e95b56dfb1aadb6a2b670db59dbe9f628bcc6ea8976f8c8f9064920f7627e95f4286e2919b73f3f78f7a1f35ef727963d8f996fbf652f1d6af3dd476771e1af09dbc39f2ee2ded96faeee149fba0be1573ea318ebef5b1e1dfd9dbc69a6e9d6b38d72e20be84859a7b8bf60f2a7381b630403f4381ef5f412be403ebeb5cff008fbe2c681f0e748f3b54d52d2de650d2c76a58b4f7057a0451d7ff00af5718b93dcce56486f84b40d4743d3161d42f21bc917fbbbb23f16393f8d6c47bbeeb15519dce4f71d7ad66f83fc4173e26f0be9f7f776eb6f3df5baced1608299e40c7f9fe9591f19bc54de0ff0085fad5d5bbc297d70a9a75987fba679d846bf96e278ec334d4351abee8f22fda0be26afc4af1afc3bf05d9ab2dbddde8f106a47783ba28a4658837d5813cfa5757fb4a7ed3da17ecb3e071a96adb2fb5ed518ff67e931b7ef6e1ba0623b2f4ebe9eb5f296b1fb51e97f0a3e2aeb5e296b75d5f5248ff00b23c39a6a1dc592102247603a2960cc7a75ae2346d1b5cf88fe34b9f1a78dae1b52f115db1b8084930e9d1e3eeaa9fbb8f5ed5e953c2b6d39a319564aea3b9a3ac6a9e22f8e9e326f16f8ea6fb56a130df67a601fe8fa7af61b7a645744b1847fd7fcfe75c9f877c53278bbc4370d6de5ff66d94a115d7fe5a36318fd2ba8b865b6899ba9e00c9ff003fe4555493b9cd29367a37ecafe06ff84cbe2b457d332ad968c9e748c412ac41cfe801ac5ff828278806a5fb0a78cbc4be63ff00c5c2f16d8c50060466d2d8b8882f5e3e4ddff023e95de6877373f0abe1a69fe15b28c0f11f8e2d5119d465e0172e5771ee02c6ae467a1c579fff00c163d21f057eca7f0efc3b6a76dbaebad0c69fec416eab9fcdbf9d6586f7b1318aee744ed1c349bec7e6cdeafccdb99baf7edf9fe3fe48aa756646f357b0c8c9cfa67d7fcf3f90ae4607bd7dcc763e16a6aee2514515466145145001451450014514500145145001451450014514500151dc02547a77a929b27fab6fa500539325a8a7b75a283394b52dafdd1450bc28a28340a28a2800a28a2800a28a2800a28a2800a28a2800a28a2800a28a2800a28a28000769c8a3767af3c6067b5145007d81fb306aeba97c1fd0875fb3a3c2c0ff00b271fd7f5fc2bd03c47a7b6b3a0dc411b6d98624898754914e54fe7fcebc7ff63bbf67f866b163e58efa403e8464feb5ed0d298a74c6dfbe3a8ce724ff00f5ff003fcfe531d14aa3f53ebb0b26e9c59f45fec25f1257c4df0e7fb3de4dd3d9312109f9b6f523f03e94cfdb77e1aac8967e2eb68832cca2cb510a39efb58ff2fcbeb5f38fc22f11df7c3ff8d3a4dd69f70d1edd6445247fc12a4cbf3291e809c8f715f76ebda75bf8d3c0fabe977d1f996f756d20704f43b49047d2bc8ad1e49291e95397345a3f3a3c4f17fc2b6d5edaeecdbfd0ef65db2c1db3d723d38ae9f45f10d8f8af4d69ada449ade4cc6c8e3827b820fd718aafe3fd2239bc39776927ef3c97288ffc4a54901bebc5797f85b589bc356eb7f6fc7992f97245fc0fd39f635e851f7a175b9e6d49f2cec5ff00107c1e6f84bf14349f881e145584e9172b71796017e564ddf394f6c13c57e957c16f897a5fc47f03d86afa4dd2dd58dea8642bcede79523d8f6af88ecef9a78964da3f7881883df38e3f5fd2bb4fd97bc6b7bf0d7e2847a3d8b06d1f5c76692d1beec2e3f890f6ce7a628adcd563793d51d5849283b47667dc65f0db97e63f5ff3ff00d7fe781e3bf869a6fc4492d64bc7d42de6b70f186b6ba68b723632a76f51d3f3ad0d2eedae2d159bef7a8fcead4ac4a2ff00b5fe26bc3b34d9df262691a55be8b610dadba98e0b75088a58b600ff0023fcf5bbbb2bbbbf6fad67c0d85e3d6ace3119ff006495faf152ae1cc99299ff00fadfe7fcff003a6bdc6d3fd3fcff009fc8d438fe2ff6727dfb5364e246f638a350e626371b931ffeb354eff41d3f52bc86e6e6cacee2e2dc622924895990679c1238cfb74cd4a9f7d7fda38fcf8a64fc37be067df8ff00ebd5c6fd0718f36e492c839da157a9181822be5bff0082947ed007e1baf857c2fa546d77e22bb5bad516dd4ffa99767950c8fe98decdc9ed5ea5fb53fc7bbefd9fbe165feb5a7d8db5f5f26238bcf621636638dd81d719cd7c536bae5d7c4bd6dbc57ad49f6cd735845f36761fead7b2a8eca3d2bba8514ed51ea8e5ad269f2dcc2f829fb3fea13788eddae986b1e27bf0912c8106db507938edc13927dfe95ea7fb40df59fc23f0edbf80f4311df6bdab1c6ab7e0fddee635f403bd7ac7c33d161f863f09e6d5ec155f56d4e6107da64196854ff747f9eb5e13aac42ffc6daa5f4b969e39bc8462725413c9cfa9cf35b7d61d4a974f63374d4216ee54f0a7872dfc33a45bd9dac6ab1c030c7182edce58ff009efed5e87fb3dfc2d93e2c7c4fb5826566d3ecdc3ce71f2f07207e9fe457172a94870876fcc0671ef8afa5bc0fa6afc1efd9cf53bfd28e2fcd8bca2761f307705777e19cd4622a7236d9587a5cd2b147e14e9abf143f687f18f8f372be93a65e0d0345007cb88102b483d464b7e75e09ff0005c9d4fecde10f84ba70606469753bb273cf26141fcbff00d79afaefe0ef82ed7c07f0ab44d3ecf718ed6d77b3b01ba691c6e776f724935f08ff00c16d3c412eabf14fc0d62caa91699a14cc9b7f88c921278fcbf2a795c94f1511e611e5a0ec7c425b64431f2b63771f903fa9fcfaf4150939fc3a54924de676ee4fe605463af35f768f8493ec14539e4de07b53682407ff00aa8a28a0028a28a0028a28a0028a28a0028a28a0028a28a00283f30a29307fc8a00824401cd14b267cc6a28348c55b63ffd9, 'transient');
INSERT INTO `temp_pic_holder` (`pic_ID`, `pic_holder`, `pic_Name`) VALUES
(1, 0xffd8ffe000104a46494600010101006000600000ffe100224578696600004d4d002a00000008000101120003000000010001000000000000ffdb0043000201010201010202020202020202030503030303030604040305070607070706070708090b0908080a0807070a0d0a0a0b0c0c0c0c07090e0f0d0c0e0b0c0c0cffdb004301020202030303060303060c0807080c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0c0cffc0001108014d01f403012200021101031101ffc4001f0000010501010101010100000000000000000102030405060708090a0bffc400b5100002010303020403050504040000017d01020300041105122131410613516107227114328191a1082342b1c11552d1f02433627282090a161718191a25262728292a3435363738393a434445464748494a535455565758595a636465666768696a737475767778797a838485868788898a92939495969798999aa2a3a4a5a6a7a8a9aab2b3b4b5b6b7b8b9bac2c3c4c5c6c7c8c9cad2d3d4d5d6d7d8d9dae1e2e3e4e5e6e7e8e9eaf1f2f3f4f5f6f7f8f9faffc4001f0100030101010101010101010000000000000102030405060708090a0bffc400b51100020102040403040705040400010277000102031104052131061241510761711322328108144291a1b1c109233352f0156272d10a162434e125f11718191a262728292a35363738393a434445464748494a535455565758595a636465666768696a737475767778797a82838485868788898a92939495969798999aa2a3a4a5a6a7a8a9aab2b3b4b5b6b7b8b9bac2c3c4c5c6c7c8c9cad2d3d4d5d6d7d8d9dae2e3e4e5e6e7e8e9eaf2f3f4f5f6f7f8f9faffda000c03010002110311003f00fc3955f969c0629635dc9f4a7f93cf5fd2a5ed726cd91d14f68b6ae734ca23b09c5adc294907f87f5a5c8f7fca9a6a8419e69bb28230f4ea0ad8146051466a4b4b492fef22b7897749338451ea49c0acc12bbb1d57c1bf872de3bf109699596c2cc799330e871d173ef5e93acf8e2e3c5de235f0c7873fd57dcb9ba5e55133838f6c7a719ae33c53e2c8fc03e148fc35a5c9fbe0375fdc0e0bb900941f4ffeb56d7c0168b41d12e357bc5586dda5d8b216c35c11dbfdd033f8e7f1f2f111734ea4b6e87d4e0651a49508eefe27e47b07877c2f6fe19d3a3b5b7ddb63006e27258fa9f7ef566e6ea1d3a2412b60c8c1401d49f6fa7f9e6b1edbe2869b7de169f572eb6f6316f55663f33907031eb939f5fc7b7966a5f199b59fb76b5236c5b726dac60c7cbb88cef23d71e9d3debc8a7849d59b6d1f4b5319470f0493353f684f8a2b668345d3d95a665c5c38c10beaa31f866bce7e1a58c2b7b75adea1cd9e98370079f3643f757fad73979772ea97924d231792425d989eb9abb77abb27876df4f8db6c62469a51d373741fa7f3afa1a38554a97247a9f1789c73af5fda4f65b172e6faf3e2678e2356f9a6bc942281d1457b778b3c4165f087c1302a0559946cb58c7f1119f98f39c7f3fcc579efece9a45adacfaa6bd7cc8b6fa5aaa86383866ce71e9ffd7ae57e23f8ea7f1ef88e6bb9b2b1afc90c633845ed5cf5a8aab55535f0c7f33af0f895430f2c44be297e463ea9ac5c6aba84d75248cd34cc5998f539aabd49cf7a28af4a3a2b23e72a5494ddd8e2e59557b2d368a2a919828dc714491953b4fd6a4b74dcf9ec28b91fbdfc28d8ae5d2e43e5d4b6cb993f0a654d6a3ef1a371c6f71275fdf2fe26a54837c5df70c9fc3fcff9e39461bee01e9b7352c4f862bd370c138a0e98c9a76218a2fdeedfbdbba54a23018edfe11f9fad2b0fbaff004c679ff229c66e3818f4e7a7ff00abb7e5cd31f35f70112b267e5f97923f0ee3fce78ef9aab71179639cf1c7239ab31dc30eabe98c1e060ff9f7fd7315d2efc7b906809cb4b21c96ecd12afb7f9fe54f16a631827eef7c7f9f7f7e0d2c6e50a91f36d3918f6e79fcea4f3f78c8f503af4fc7a76efd3031ecb514796da8d8a128fcf5538c7bf7fcbaff00514a0100631f7703d0f5ff00ebe7b7ae4e453259331f4e0f4fa0e9fd7fce731972d9c9ebc9e7ad0573f2e88ad7a31210b9229f1aee0b9f9463bd36e172e4fa0a993ef74e828ea62ae9b63af2dd55370236ed18f7ff003fcfe94ed3c7cbf28fe1f4effe7fc9e85f38d91edc8e31dbb9ff003f8e33e945a00377dde9e9fe7ffafd3b9a3a1af2be7b8b244af22fcccbd07e80e7f23d7b7b67854b5f24364a8e993b7a7a9c7e1d3ebd39152b2fef860aae4e738cf39eb9f61cfd3fde34327989b7ee83fa74fe5ffb21f7a4745fa107fc795dc33afdf470ff00de3c73dfaf4ebefe98abbe3c786fb548ef2df18bc8c48ea3a07c7355e4b6dfdb6b75393f4ebf4cf5f627bd43751ef8541ddfbb3b4027b7f9c67d3f2c2e5bb1ca4942c757f111d75ff86be19d557699151eca6c7f0b29e3f31fe4d6a7ecf7e3f5d2af8e9372ca8931cc248e33ce41faff00f5ab9ad1efe3d43e156ada7b3379b677515e400fa728ff00cc57330dc3da5c47342cd1c919dcaca7906b9dd2e684a9b348e2e546ac2bc4fb1c5ec644619823480ed527ae3ad4a605b9568e4c98e4528c3d4118af237f8cf04df0ff0049bd6ff8ff008a5672c3aab28e54fb30cf5fd6bd1fc2fe2087c45a35bde5bbac8b711ac8bc7e7f974ff393f335b0f2a5ef33eeb0f8c856b463d8f31b4d7e76f877e29d1242ab7fa1aba856cfefa204a7e839f5e86b8af857e2fdf05e787ef5ff00d0f5489910e00f2dfa8c7d481f8d753f1b62ff00846be3cc9711e3c8d72d90c83036b6f4dac3fefa5fcf3d6bca2ea26d2b5165563e65bca42907a609e6bdfc2d38ca9faea7c7e3f112a557fc2cab28fdfb77e7f3a6ede69eedb989f5a4af423a1f3d395e4d9225b323e78fcea4c1f4a239b791c5494f953365a15e4b6677cfcbf8d34da37fb3f9d5aa29d89b22b0b461fdda536cdfe4d58a298b9515feccdfe4d0b6ac7ad58a280e4441f63f7fd298d163238ab551c9180a5aa794a518bdcade537b5152d1545fb14322fe87f954b9c3ff009f535145fd0ff2a95ba9fc7fad2b5d58e788483f7751aa330e2a46e87fcff9ff003ef4d8a6d8bf8d11561cb57a8d74651c8ef422190f1f5a247f30d4b6cdbb3c6314c949364623643f9d309c8a9259c9caf18fe751d207a6c15a1e1bd6068178d7483fd211088491908dc73f966b3e8a5cba58232717743ae666ba959dd8b331cb31ee6b675ef144dad5bd8d8dba986d6ce31147186fbcc7ef31fafbd62508c6390329c30e9532847666d4f1134dbbee755e3df1a36a36767a45a48eba6e99108d573feb1ba963f8ff002ae64bb4c16353f2f5c7a546324fa9ab3041e5aeec7b13530a6a3b1a55c44eb4aef623913c98873cff003a84e5baf5a9679439ff0076a335a5bb1cb2dec6a47e269adfc2dfd970b3470c92f9d37fb6d8c01f41fe7df2c9c9a28a5ca9152ab29249f40a28a2a92330a0f14e8577c8ab8ce78e056e5ef81f53b2f1458e8f756925adf5f3c4891cab86fde1014faf7a1c92348d372d8cd891562ebb401f9d43783649f37d2bdc2e7f61fd7777eef56d3668d701be57565fa03c1fcc7f8e0fed01fb3fea5f09fc3fa3df5d5f437f6f74cf6c5957e6461c819c74c7207ffaeb9a38aa72972a676cb0b350bb4794c69bdbf9d4caea8edc74c54b636c0cf1ab7dcdca1f9c705803fcebd5bc45fb2a6a97de3df1069ba1f953ae9c609523770a5a39a3deb827df8fc2b57351dcca961e4e374795470b5cdc95895b68009e33b7a0c9a9d342ba5bd68cc4fb83636ff111faff005a9ad60bdf0878866b5ba8248e48f315cc2ea4123383ff00ebaf43f076931f8efc3526a56e1bedba6ed17b1e006687236cbf41d08f4fa54cab595d1d5430ea774f46798c114b35d343b72cc78518193edffd6aae599242bef8c1aed3e25f8624d0aeadb56b78fc9dd218e55e8239948e7e8c2ac7c4df87927f61699e27d3e3dd63aa968e55c63c89571f29fa8e69c6b2767dc258669b4ba1c296641f30f6e3bd58bd85ade5daf953d81f43c8c7b1aefaff00e18bcdf63bab585a6b7d4ac5752b6238dc6338963fa8193ebdfbd65fc57f0a3e83676d26dc2dbc8215703878d97cc8cffdf271f81a95888b9582584928dce4ede092ec48b1ab3796a646ff00640ea6a3b65677454cb3330098ea4f6aed7c15e09baff855fe29d5a48248f6fd96ce1665ebe73313f985e9f4ad1f007c2abab9d723db0798ba5e9a3527e3f8e521631d33e87da896222829e1252b1c1e87a43eb1ac2c1f75554bb92701540e734ed63496d2a48f7654cabbc29e368edfa57b668bf0665d07c5174b751c71dbda86f3e441c18201990f3dda43b79ad4f08fecf171e36f136a726a8ad028892711fdd0d34a998e31c670aa7eb58bc64798eb8e5f7859ee7cd774acb27f9f41524d8cd7547e195c6a5f19dbc2aaecb247a83da49227cdb76310ec3f226bb7d57f65775f8c97de1bb5bc4686cf46fed55965e3cc511ee20e3deba1d68ad0f3a9e1e6db6b65a1e552286b7fbd81d727b0ff0038fd38e68b71b24f2db866383f5e47f53fe79a9a6b47f2a38e33992521012303278fc3afea7f0f45f1bfecb9ab782fe1ddcf892f754b599ad0c225b68d0ee4590e393ec71da89548adcdd516ddec79c637156cfdec1cfaf43fcc8ff3f75ea703b74e075ce7fc8fd3d80240d11f981ee463eb9ff3ee474c8c26401d8803ebc0cff81fcfb678a16c03a8fbdd49ebfe7bfa7b75f969ad1ef4c75e303dbd3f9f6f5ffbea648f70e724f4c7d323d3d49cf5ebe9c547d7fcff009f5fd7be7e6025e6560cf6026d9f76e23d8e0f43d0ff009fafe26860b3f2d8fc7bd6b38571b58fdee9c67fcf5cff00faf2d9b776c6220edc6ee78e73551b1cb5a0eda6c47f687fb2f93b9b6862c076c918fe82bd43f672f1fb69f7eda3cec364ac64832d8c3775ebdfd2bcb6a5b1bd934dbd86e226d9242e1d48ec45635a92a94dc19581c64a8d68cee7af7ed596b9bad02f97e5f362923c9ea0ab67ff0066af1e998bcaccdd49af5af8f1e288bc57f0cbc2b7ca5774d34ecc0755f95011ebd73f9d7914adfbc35cf97c5c68a8b3af399a9d7e65d45a28a2bb4f1892d9f6be3d6ac5558ffd62fd6ad5523586c14514532c28a28a0028a28a0029b20dc94ea280211130ed454d4505f3b2baa8f2c7fbbfd0d38f5ff3efff00d6fd298aff00bafa0c7f3a7b0cfe39fe647f5a0c00f23fcfbff9fcaa1eb5331e09ff003fe79a873c504c833cd491bed46ec78c547da8cd02d828a33cd140828a28a0028a29d147e637f3a03725b580b1e9f4f6ab374040a47e39f5ebfe7ffaf4eb68b622fcc773631f9e3fa7f9ea23d4182a8e9f7473ebfe47f9ec27a9d9cbcb4ee51ce68a28a938c28a28aab005006e345496ca58b63b0cfe5cd054637763d2bf657f871ff09efc58b059e26934fd3dc5c5c7a123ee8fc5b15da69921f8a5fb6fdf5d962d0e9b70f3281f32aa42a140f619c57a07ec9be0a8fe1f7c3c8f509d57ed77d14ba8cf9c7cb1a212aa07e19af10fd9fb51d69fc69aa6b1630c92b4a8eb70c173c4872c3d7bf5ae1a952f792e87d053a0a0a106b56ff23ec5d336fd9c337cccd96248eb9ebfcff5ae1ff6a8f0b7fc259f0075c5556f334965d4939e46dfbdf86d27f2ac3b1f897ae6ddd6335bcdb53635add00327bed6e33df827b8f7abcbfb4468b24177a6f882deeac8dd426d26429b80de31d3ff00d75e753ba9f31e9d682945a3e3bb752d048ea70d807ea7aff4afb4bc14a358f14b5f42cd1b6bbe13b3b88db3cf996ee17f1c06edfe35f1ec96715aea3a85bdbb3491432ba465bab00485ff003c7f87d51fb3deb9f6df077c3eb9fbe4adf6892018c80ca5901fc54633f9577e3354a47065b4d24e2c236b1d6ff6a09e2d434fb7f326f0dfcfbe31fbe91642377e2bc71e956bc47e16b1f841ab58eb161a5c6da65cd9cba75d2ab91b8b7dd0c3a6067ad5cf8a5e169350f89be0dd4accaa5d4f6b7962df2fdf655f3173eb91bbf2ad3d2fc5ba7f8d341974bd523689aea3092ab73b1bd476c8edfe457049df43d08c145dce57556f08fc43f0fea9a6c886da3d46c218d30a4f917512901b9f5181f873cd69697f06d4fc35bcd216e209a1bbb2b5ba873f318aea3e49cfa15e3d7fa60f8b3e1ebf81fc411caa646d2ae8089e46c6d0f8f95bf0c1febd734f8fe223f80fc4da6c92c8cfa6dd6f82ed0722297b11f5183f4a98b95ad104a2debb9d6f82fe10af817fb3b49ba6f39b47bc7d52c1f1c4d6973190d1fe0c4838f4a4f187c08d33c65e068747b8dcad0246239bf8be42c541f601b1f857776d77378dfc190dbd8aacda969ca2f6c5b70dd730757873dfae47bd54d235db7d6e0f32de50cadc15e8cbec47a8c7e9597b495fcca9d38db94e1f4df8490ea9e0fb8d3dbfd1edeed2c240817eebdb472c7d3df766baed2bc2b67a14b3cd0431c725d5b5bdaca5475487eefe19e6b51080d8efd31fad73ff0011fc4b2786b401e49dd7370c22880fbccc7d2aa3293d193c915d0af79e1c5f899f102cbc35a744d7177a94f12ddec180b12c9bf67e2dd7bf151fc6df1f4df0df5ffec8d3563baf115c5db2243190de57960e58f5e801f7c0aec3e1b5fd97ec93f0a750f12de4b06a1f10bc40ad1699647e67b72ff2866c1e36fd6bccf4cf0547f0afc1be24f166a934979af269d3cef732658a4b22952109f77c510f8ec54b485fa9e33fb2badc78bfe376bbae5db7993476f34f23631ba591c73fccd7ae5cee83f68cf1e5c0f9a3d27c2091938f972d00e9cfbfff00aab9afd8c3c18da7f80ee354907fa46b173b9463928bc0fcd8935d178c6f63d2e1f8e1af23aa8996d7488189e18ac214e3f1278e7a57a35257a965d8e2a31b53bf767cd7e01d39b59f1b68366a0335c5e44b8ec46466bec1f1be86be2df879e28d2fe5325ed9390b904ee4f9d3e9d0d7cb7f00b4ab9bbf89b6735aab349a6c4d70a40c853f7573f89af7eb5f863a96af770cd79ab4d0c6cc18a46dc90460eecf53c9eb518aa8ee91ad08ae567c9570196240c0ab283b8118c63afbf5ff0039c5447e5cf6c67f0ebfe1dbd0ff00b35d67c5ef043780be246b5a333cacb6971ba277182e8c0329fd6b9f5d399b438af157fe5e3c9719fbbdc67f23f9638af42125ca8f2ea52939b2993b411d3ffad9ff000fd0e3f8695865987be31f5ffeb93fafd43d202b205c8f94819f5e14ff00eca69042aaa3a7ca3db8c71f43fe38cfa0d0c547b8cc6ff7ddfae7ff00dafd7b7f0c7711f988376dce33923f1cff00e847ff00d5c4927048f9bd3a75e0ff003ddf5e4773c31581e78ec39c7b1fe9fe47dd09b5f46654f0b44c7f2e2a3639e2afdfc585fa01f5ff003fe78e954b1cd55ce0a91e566a5c789dae7c1f6ba5b0ff008f5b97991b3d030c11f9f3f8d659e4d1de8a5a226751cb70a28a282001c558b762c9cfad57a9ed4fca7eb4e25437252714514551b051451400514514005145140051485437503f2a2802aaff00aafc6a73d47d4ff3a644710afd3fc4d3e5196fafff00abfad066968467ee7e1fe151e33531395ff3fe7bd4228264006683c51da9c91993a76a091a07268a90c0553767f4a8e81b0a28a09c0a041d6b42c6db31a9fbbce3dc1c8e7f51fad57b1b4f346efc7fcff3fc2b4bcada546368f71fd3a9e3f99f53896cecc3d16f51a91ab63fdafd32147f23dbd3e98a3a84de637d79fa568489b4153cfae3bf6fe791ef93ebc64dcffacfc2889588ba56647451451b1c2140193454d6d163e63f851a8e2aec6bc5b117fbcc6ba8f857e0a93c71e3ad274b5dd8b89879a7fba83058fd31f4ae673e6dce31c2d77df043e2969ff09bc4775aa5d594979706d0c36cb190bb58f5273eddea6b7372b513b70718aaa9c8fadbc69730f867e16789265dd1c363a3cea857f87e4daa07bf22bc8ff64af85683c0506b1733165be9e429105dacbb0819dd9e99ae4fe277ed912f8cbc1fa968763a3c36f6ba9422192595cb4800604e3181dab8df0dfed2be28f087852d747d3eee1b7b5b3042622cb1079e4ff9ff001f3e3859b8347b5531b45544dbd2c7d6fabfc2db0d7e0667f32def1981f390619bd372f46e9d4f3c5626b7f080f88646b7bf863997ce531dd8e248c71fa67b66bc37c13fb6cf893430b1ea51dbea91772cbb64ebd723fc315ec9e02fdabbc2fe3378e192e5b4fb89303cbb9c60fb061fd71cfebcb530b38ea75c3114a7f0b3c57e3cfc0bbaf85ba9c77a5bceb0d4a778d1f6819c7232071c8c8c1f7aaff093c69a8786b4f06d44d2c7a36a50ea2d1e46dc03824fe1c7e35f4a7c5bf0c47f16be136aba7da18ee6755fb5d9488e1b122e0e38cf55ed5f38feceb756b2fc419349be5db6faf5abd9e71f3249d54fe078fc6ba23273a7697432f66e9d4f77a9f4749e3dd375df0ce93e218664034bd5ade7233830f9a4c4e0fb61fe9c5686a7f0ef4dd52f6476668de3638689c0c8f5ae1d3e0dc1e25f8797b676971358ead62af613046da97262f990918ea47423bd57b46d5bc21a368fa858b5c3c3769bc994eed808fbae7d3d3e95c32b743b24eeceda4d024d4f46baf0fea4dbe3987fa3ce47523907ea302b91f1b7c23b97d2c2bc8b29580cce553a3c60631ee4035d87857e2869faba431dd7976b7ab92f0c8768c8ea54f420fa5771e2df075d691616af3c6df61d5a1125bdc2f2ac0f519e99159ca4a3ab0e57b9e6ff00053c693786c5ac0d215bed35fed56dcffac8c632a3d7b8c7bd76ff001db43b4f007ed21f68d3d961d0bc61a55beb76d18e12267052451ede62bfe39af30f8a5a64be0bd034dd46d559ae7479e64521325e3272377fc07f9576dfb43dbdc78ebe11fc3df145af98f6b65e12bdb199d7911cd14c66419cf048661f850e3add15195d599b518ddcfdee7b76ae3754797c41f1160f26192e9ac5fc8b585483ba5fe27c7a2e40fa8ed5d278cb5bff00846740bebe2caacb0aba023a3328ff001fd2bd2ff675f829a7fecb9f08354f889e3c6b56d72fad5a5b0b791b7382e32100ec4e726a25349d96e4aa4e7a187e17fd9864b4f1036b5e30921d26c34f81aee1927954dc5e6402ec89d864e3b8af9fbf6a7f88d0f8bfe1e6a56fa6cff64b4d6352874fb2847de9515b73311e9c0f4c9aedbe3ffc7fd6be3e6ad71a920922d3adad62b2b740a506c2390307bb1cff0085792e83f0d66d5fc43a96a1a8af916ba14ab0c0653bb731505f68e9b8018f6abc3c527cf20c43497223d13fe127b3f855f0c55ac6dfce8f48822b6b7c742f8f99be8083cf73f90f15f19ebdac6b3f01a1b8e63b1d4b5896f2f1d8e0dc4cc7200cf24280066bd23c73a69d4bc0ba8d95af99219a2489b03f7700242aafd7e6c93ebdbb560fed851c3e10f00782fc3166be5ac26498c6a3396554407d793bbf5aeca72f7ee72cd696437f62ed0cae97ae6acd18dd34eb6b19039dabc9fcf23f5af74dc7cbc6383c671fe7fc9ae0fe1f269bf047e1469a9ac5dc7631a422598b11ba491fe62147563d00af2cf897fb6d5e4f7525b7856d62b7b51c7da6e23dd2c9f86702aa5467524e483da429534a65ff00db5bc352278bb4bf102aee8750b55b495957eecb1e719efcaf7f6af33f86da30f11a6b1a1873e75d5a9bab518ff969165b03ea063fcf11f8abf697f13f8d3c2f368daa4d69756b248b2826001d194e41047e22b27c13e377f0578c34cd7163137d8640ec8a79718e57dbae3df07dabbe9d26a366707d6a9ca774578d770f989dca70dc60823820feb4c3d0f4ce7d3a9fc4fb0ebf81ab3e23d7ac75bf12df5dd85bbdbdbdddc19121739db9e40fccfe9f4cd052cdfde6dd8c73f786338fff005e78cfd4ea93ea632945bd064e19076eb9e7b75ebf9ff2e3e634815558e47e1d38e9cff2fcfa9c65cc37283b8f4ebebc673fd7db03e85a080bd3e5c7f9ff0039ef8ee4d51975b09326e8f1f79be9fe7d07fdf43b565cc9b24fe55acbf30eb90dc1fd3f9e7f53d09c550d423e770e84e3e9ede9f955239b110ea56a28a291c4229cd2d145001535a7f17e150d3a39361a68a8ee5aa2910e5452d51b05145140051451400514523fdc3f4a000b85ea451559bad1413276761d1f110fa67f9d38f1f874fc33fe14d4ff00543e9fe34e3d7fcfbff9ff002682418614ff009ff3ff00eba8735311bbfcfd7fcfe7ef4dfb3b0a04d3e83a2855d01a9123f2fa7eb446b88f07de9d41718915c36231efed5054d7126e1b7d0d43419cb70a7c1179d26da6aa973c55fb0b36054fe3fef7b0ff001fafa5055383932d5ada088617df1efd7f971e9cf7c8ab0a3eee3f4f4e9d3d7f2c7e14b6d1ed5e7692a71c0efebf95211924fab707b8edf4ff0011c563b9eb463cab42bddc9e5a9f4ea013df183f97ff005ba6718f336e90fe55a9aae4b7be48fa700e3f5fd6b249cb1fad691d8f3f1526e56614514551ca3a34f31bf9d68797e5da16fef11ffd6febfe7350d8db17603b753fcaa6bf980e1718e0fe83fcfd31e9537b9d54e168dd952d3f78cec075fe949772f99237ae735734ad326be9e186003cdb891523c9fe22702bd5b4cfd86fc5fa8cdb6eae745b16ce0234cef239ec00553cfb6735352ac22fde348e1ea4e3eea3c582e5beb566db4c699875619e71fe7fce457d07f12bfe09c3e2ef861fb3feade3fbe911ac74996da391442c981348101cb007a91dba77e40af79f08ff00c11235af136870c9078d74f82696de1b84135bb3291222b8071cf1b97dff009573cb1f4eda33a2865d524ed247c1ff00d9032c723a8fe1f5ff00238f53f8d324d2762eefbac791c739ff003fcc7e1f58fc50ff0082417c6bf86b712bd9e8b63e2cb552764fa35c890b29e7251b6b0ebe9f9d7936b5fb227c54f0dab35efc38f195ba46c4173a3ce5339c1c30520f5ea2a563a9bdd9d0f2f717b6a70be0bf897e26f86f7f1cfa4ea9710ed20ecdd98dbea0f18c0ebf4a834af1bcd178ba0d636886e2daf16eff007431fc59381f9ff9ebad7df0e3c45a682b71e1dd6edf6647ef2c654db8faaf15cf6aba6b58102486485cf559136951cf63f88fc3b60d546ad29681255e293dec7d77f097e36f877c77e21fb4d8de79378c009ed25057cc20e770f5e38cfb8aebbc2f670ae8371a5cbb5d34bba96d8a3f5313fcf193f837e95f05da35d689791dd5accf0cb19dc8e848c74e7f515ed5f09bf6b99b48d66e3fe12659658ee2de389a58506edf1e46e2323aa9c1fa571d6c1e9789df87c7466f967a33df3c47f09b48f115a08e6dd0c60131b47c3a31e841fe95ee5fb34ea5a7eafe069be17f8baf5b6dcc2d1695a8cb1ed689981dadd3b123bfa572dfb21eb3e03f8d1e26b3be9bc59a52adafce34fb8710ca5873f307e381d7fc83f56ebfa3780fe34d93690da96897d7b1c66689ac2ea392e6d39e1804248e7d71fd6bc7afcc9f2b3d7a1467f14753e0ff001a4779e04f19ea7e0ff16daf986ce67b5f35860cf190544a3b10c39e2ad781bc36d69f0e350f0aeef3f4f69a59a25525b117739f4dbd8fe55f4dfc5df817a36a7e1ab5d3fe224933325c4761a4789ad137490876db1ace7b8dd8193eb8ed5c47ecbdf04f55f06fc79d6bc23e25b2965874db09ada5b958cf91731483e575623d3f1cfbd11c42b5a5b99d4a6d4b4381f86f3699adfc6cd2ec75848db43d3f4f9b56bc57191288c61140ff007b1f5aabf16bc7f7df1a7e28ea5a8ea4caba3e8e8b0da59a9cc68ee99000c63e55c1fa9aade1ef0a47e20f8dd0db46d379515bcd149e50cc8d0ac873c7bedff3d2b57c25f09fc510d949a9c9e1bd6278ee7519afa602db714c37c8ac067eea81c1aa7285c51e64b42d787ff662d627f027f6afd86d74dd22c50dcc6f7d20884adb70bf2f539ce3fce29b77f07345f859e1e82d351d6adb5ed72e3f7f3c16b1e238a57f98b3b9ea470303d3f2c1f89de2fd63c51aec6be22bdbab3d2f4b45b9bafb51686241c98e30bd38eb81d6bc17e24fedad67a2b5cdaf872cfedb75ca8bc9c7eef39eaabf9f5e3a715b51c3d59ec735495387bd267b37882c7ed97fa459288a35babc17731c05531c2a58e4fa6e2bfe735f38fed67f132df51f8cf6b7168d15d43a1dbc718c1dc864cee6f6ea7f4f4af3df1c7c76f147c469a36d4b52936c11b4691c1fbb550d8c8e3d715ceda40b70177167932485c649e9fcfa57ad470fecfdf933cca98c553dca4b52f78d3c79ad7c46d6cdeead792dcca4e1573f2a0ec147615460d3bd5467af4cf1f87f9f4f51dd7863f67af1b78d006d27c17e2ad4964e8f069b3329fc42fa1ff3cd7a9780ff00e097ff001abc7d24663f074fa54729244ba94e96ea7b73925875f4ad658ba505b98ac25593bccf9c67b259a31f5da38cff009efd3af1eb4c86078e393e5e146339ebdff1afbffe1b7fc10dfc433346fe30f19e93a7c5919874d8dee24038eecaaa0f7e87ea6b93fdad7fe0997a57c0cb6beb7d1350d635599ad56eec6e2e42aa4e130658f6a0ea00cf07bd631cca939728e797492d0f89633b64607f0ad2122c83a16f5c77e7fa96fd3a038c77df03fe10687f14b59d42c354bad42d6f1504b079057900e1810413c5677c59f85cdf0abc6d75a3b3b4b0c5892d66607f7d130c86fcfd0f502bb3dac5bb18c70d38ae63916e4af56e7af73d3fcfe3c76cb0853c1f4c7a01dffae7bfe439b051a3271f29c63ffaff004e9f86076c1abb5bed4cdf36dc838ff1fcb9f71ce71cd93ea4983f2fde39e39f5c9ebf9e3f1c7ae61ba89658d9bf1faff9c8fcfea6a6efebcf1ef927fce3ff00b2a74c0b5a00de80641edffeacfe1f8e009462d6a62d1525cc7e5bd475479728d9d828a28a448526ee6969a579a6345882525c0a9aaa44487ab60e4551a418668a28a0b0a28a2800a47fb87e94b430cad00562b9a2a4f21bda8a0d3960f56313fd50fa7f8d38fde3fe7b9a6a7faa1f4ff1a9231966ff003dcd073c46afdeedfe73fe353518a282d6814138a0f345032bcf16df9bd4d46064d59b8198ea08d77b81419496a4d6f6ec1fdff9d6ac29e58dcbd7040e7ae391efdbf10476e051b71b777fb871fe7fcff43a29bb695f9949e71dc1ff00ebe0fa0e9ef5123bf0d1495c7249852178c670319febdbf2fca98ef966feee09c9e847f51cf4fa74e70e6e50e3eee011fddc0f7edebfe348e32c76ff007b1f8ff9cff3c1eb50743b94755727767dce3f01ff00eafc2b36af6aadcfe03bff009fafe3dfad51ad56c79788f8829f026f7fa734cab9a7c5923e5dddf18ebe9fe4d0c8a71bcac4f66581fe5f5e3fae3ffd64545a810aea0739007e1dbf4c7ffaaaf4083fd9db8c0ff3eb8e839e3f5a7a8fef2fa31b97e63d7b7f9ff3d314a3ab3ba51b451db7c02d29755f8bde1985f6b47f6af35d31d76aeefe9faf19afd60fd91fe03c62c20f136b56fe65e5c1df6d13afcb129e871ebfe15f9d9ff04e9f86ff00f0b0bf6a2d3e365dd69a5d9cd732e7a01b7007e6457ec8f836cd6d34781546d58e355503ee818e82bc0ccaa34cfa5cb70ed52bb3ccbfe0a0de156f12ff00c13f7e2b59c637b45a6417c70339f22ea2909fc1549fa5767f052ea3bcf08e8b2c7b5a2b8d0f4e9972dc10d0267f4c8fc6baad6bc236ff0010bc2facf86eed59ad7c45a7dc69d22a9da4f9b1b28c1f5c915e67fb1b5e4dab7c03f05ef52b79a7696748bd1bbfd54d692185cb73c63603f4c578f1ad68f29ec461a69b9eb0ce47ccacd9c8e73c9fa9fc2a45bf7cafef64f7cf4e9ffebe6be79f8e1ff051ef057c29f1449e1bf0dd8eabf11bc57192af63a2a89208987679467918e4007fc388b3f8dbfb5a7c699616f0afc3ff000df83f4f99810d7ca6699077041ddebd36e6b5a781af37a231af528d257ad248faf64d4660a55ae10a3750c46dfc8fd7a5713f107e127c3af8810f93e24f0cf8475689830ff4ab687cc00f070c3907dfeb5f3eea1fb0dfedabf1442c979e33f0cc11caa0793f6395633c7bc3df3f439ac893fe099ffb4b7839da4d6f47f87fe30b353b9b0d70929e00ebb570707033f5ebd3ad6575a2b98f3e59ae5cfdd723e5afdbe3f60cb7f825fb44e9d67e1592ce1f0878ca5074c95e7dd159cac79859892460f427b5781fc5afd9efc59f04b556b1f1368377a5c88df249b77432633cab8e08afb9fe287c17f09f89b40b8f06fc40f0e78f3e1a7881a50da75d25d1bed2e49baabef7c90091ce08c7a738ae6be11683e33f10780a566b56f115ce913c963a85adb032ca154e15cc2dcb2b01d4574d3c5d4a71b4f4b7726585a35bdfa4ef7ec7c1b6c7ec277c12346df74b23633ebdff00cfbd769f013e217893e1dfc41b76f0e6b973a3dd6a2cb0492c47d0ee1c7afa7bd7d5ff000f3c1df0cfc6de3fd43c39e28f05dbc926b5aa47287588d9dd41d991597031d4ed03b9afa93c1dfb0e7c0cfd9c74a8f5c6d1e3856dee44d1dc5fce6e1d58021554719ea38c7381457cc21cad5b56561e956835cb2d11c87c05f13eb9f117e18e8fe02bcd4351d6b506ba8355f115fdcc9e6456b1c7379b1c3927ef1c2f4c63240cf5afaab51f115be99243757d70b0b6a172b6d16fe5a46392107d2be7ff00841f15be1bfc1bf09df35d6b17177aaeb5a8cda9deccb6622f359c80912e7a2a800007f2a77c33f883a97ed55f1fa0d7574ebeb5f05f8360924b10d1b46b7977200a083df6aeefcebc1a9ef4f999ee4e7cfac8d9f887e29d0be0d7ed65e17f3f48d374fd375ed067b45bd588463ed5e696058e31c8c8af947fe0a69f10fc59f04be38dfdf782b5ed7b43d2f50314b796b0cecb14570635c48a01e8c3d3d3f3fbe7e21fc16f0efc68f0dc363e20b34ba108262911f6c96ec7bab0e98e2bcc3e237ec21a5fc54f085b69faa6a4cf7b6711b54bb65f33cd8d7ee6f1d78e9d4ff4ada8d4509de7b1c724d41a8ee7e4278f3e26f89fe28ea135cf88bc41a96af25c14690dc4a5b7951819ac4f0dfc34d6bc6d7ad6fa26997daadc2004a5b42d295e839c74ff00f57e1fa5f7dff043bf0ceaf6f672a78b750b1bcfb428b9823b70d0491eee7693ca9dbf515cdfc57b09fe03f88b52f87bf0eec2e37e9c5aca16b5b71f689c2eccbcaea3272cc3ad7b6b34a6b4a678f2cbe555deb33e3bd1bf630f14daf8834db3f11dac9e1b86f657563738f3d5157713e58e7d813debebcfd97fe04683f0905bea9a57c25d6fc63228046ada8e234419c657cc011467dbb7bd759f0d3e0578db59d711743bab55f127d9e3179ad5c5b7db24b794f2d1c20e406ff6b1c1cd7bf58ffc11bf5af8cd14775e34f1378c3567c860b79aa9b78573d76468bc741c13db156a8e27131d36ee73cf1583c1bb3dfb23a0d0fe2e4a96676f87648da351e5c306a56b23bf1caaaabe78e7a7e15a9a5fc59d3e6b759353b2d5b409266f2d5753b7f28120e319191dbbe3d2b2ad3fe0df8f03c1648229a4b79941c489ac5cef5fd31c638e39ae63c71ff04e8f889fb3f5a7fc533e2cd79aca3c936bad1fed3d3ae3fde21432291b474ee33cd4cb23ab6ba2a3c41846ecefeb63d7a0bf82f6d926b768e48e41b814395e73dffcff008f17f1dfe197fc2d7f01c96b16d1aa69e7ed162e47391f7973db207ffaabcc7e1cfc5aff00855fe388748f1a6993f856e2e62104334336ed1ef64dd9dd1b1fbac7fba7a7a57bf5a5d477291491c8ad9018156c8f5e31fd3d6bc9a94654dd9a3d5e68548f3d369a67e3dfc62f87f3fc03f8f963e208ade4b6d2efae8c771185dbf6676277a119e9ce47d2bbcfda5be111f889e05fb4dbaf9dab68f11b9b474e7ed76ec41da0fd2bedff00db0ff646d37e3f7836fa6b7b556d49a36f3230389300e1d71fc43a7f2af95ff66f82f2fcde7c30f1032db78bbc35b9f479665d82fedf9263e7a9c035dd4f19cd6975460a83778b3e1094609f93e6e8770e841e87bff8554b852877fde209c73d483dfb7ff597b76f67fdad7e09c9f0cbc6b25e5bdabdb69da93125318fb3cb9f997f1ea2bc7ae51513b600e33faff9e9f957b546a73c548f17114f95b5d8ac4663e7f1e3af5ffebfebd3f86423cd8371cf5e7ea7e9fe4e481d454630c08e3af248e3b67afe3ff7cfd72d89dc4854f1c020771cf1fcbf03ff007cd6c73dca3a826d5c7be4fb5571d2afea2a3676e1781e9fe7fce7a9a56c3cc247f9eb5679f563a8d145490c7fbee4718a7471ee9db238ff00ebd1627d9b21a29d2a8590814da466156617f3579f5aad525b36188a11517a9628a28aa360a28a2800a28a463f29fa5002d1506f6f5345069ecc44ff00543e9fe352c7f79bfcf7351463f74bf4ff001a9a31866ff3dcd06111d9c5141e68a0b0a28e828a008ee5bf77f8d36d933f353ae46507d6961c08d7fcf3411f6896d9b7dc01fddeff00aff9fe62b43cedaa01f4ce3d31d0fe878c76ce01e2aad9267e6eeac0ff009fd7fcf22462b1baa6efde1006075e9fa76ebdf1e9cc4b73b695d46e4c66c751efe983cf4fc8faf7ebc65cfc2e71d30a46318f6fe58faf19e9511538c80707a1031f4fe9fa7f74d3cbac8a42e3ee818c7f2f40476e7e9c1cc9aabf533b54ff0003f53fe7fce315488c5686afb48ea08edf9ff9ff003c9a709e7737dde95aad8f3eb2f7ec460735a7671ed8f6b2e57be7f0fe99fe7db8a8912cb3654ee39c818ad48d15615076f4c633d78e7f53d7df8f5a99335c3d3d6e488ec90f7e0fcdc1e0e339feb8f7fc2aa0b7326a10b056c7df04f4c0ff00eb63ff00d58a9e66ff0045661b5b92707df27f91ebf8e48adcd7b48363a278667dbf35e594cec71f782cadcfe5fe78acf9ac777b3e74ae7d6bff00046cf0ecd75e3ef1d6ac147976f6505987f42f21247b70b5fa8ba32f9766abc9fafe55f9d7ff00045bb455f0978e2e3fe7a6ad671138f4473d7f1edfa77fd16d3180b555c61b93f5e6be6f327ef1f5d858a54158b505c3daccb247bbcc8cee5c752457c73fb4a78dfc65a4fed13e30f80ff0e8496e9e24bf1af5fea71481a4d2e0bb857ed110e30099371ebc6fafb0e7d6ed7c2fa75e6ad7ad1c763a55bc9773b3bed554442dc9ed9e9f8d7cb9fb017c2fd622f8e3a5fc5ed7daf2693e275c4d06a514f1965b059d83d981d71811904741b863a62b1cb6846ad5f79684e2b12e8d2badfa1f4f7ec2ff00f04c5f0bfc11f0659bdd5a7997d20124eec332dc31cee677ea727b1ffebd7d85a1f862c7c3964b1d9da5bdac4a30ab1a85fa7f9f6f6a4f0b59349671e1642ca36b614f15178e7e23786be16daf9be28f12683e1f46e76ea17f1c0efcf21558866638e8064fe15f6dee4123f3cc446bd7acdceedb395fda3bf6abf02fec95e1782fbc61a8dc2df6a0ac6c34bb480cd777b8cf451c28f76207eb5e05e0ff00f82d67c36f116bd6f67adf87bc59e1ab7bbb85862b9b911cf08ddf759fcb24ae72739e847e7f357ede92789bf696fdb3bc5dab785f48d47c49e1fb186c74ed12f6384c76821106e72af2614e5c9cfd07b578cfc3aff82767c5ed5744d5a2f13788bc3b670ea926e851d9ee24b68c9276a8450a081df7763e95f2f8bceeac6b38d2b597e27dae5d90e0561632c45dca5f81fad7f147e0ef83bf69ef064f14d6d6b746f225920b858c6e2586e1db9cff00435f9b3f17be16eb3fb297c5193fb36e923d5f47537134206d6d4f4e2f8271fc4cac7a8ec6bdf7e195afc59f01f84f49d1e1f8a252df49b18acd45be876c03844c6e62e09e8393915f3bfed2fac7fc343fc6796ce6d43c61f10359b3b51a6c97915d476f670a17566dc5170a06d1ce47f2a78ccca957a2e315ef773970394d4c2d7e683f73b1edd2f86bc0fe3b3a4f8b352d3f49b9bcb611dddb5d888094965c0cede58f27f5af08fdacf56f16f8e75fdf67a0ea10e8f67fbab369136c7b8f594afe7d739f6a863bcf0ffecc725ce9be0e89afb52ba0a6679ee5aea3d3d8632a84f5e71c0af36f18fc69d43c5b76d25febd717b70c4e6259fee11d7e55e17b76af1a1193773dca9251564759f067c25a0785658f58d43416d735ab75cc979abdd2adac4d93f722f6c7a67fae27c5afda7bc41e2eb7b8b1d575eb7d1f479251e4e9da5ee8005538f9d97e66ce3e9e98e2b88d2f578754d4bfd3b52568514bc82ddb7ac6b938e49c6ef7cfa56b68df1dbe1ef80256583e1b59f882666fde5dea77cd23cbd7040c607e007eb5d51a7adec73c6a35a264bf0e3e30ea5e04d562d43c2dacc92b2bef9eca7ba7923ba1fc430c786ee08ee2bed1f83ff1e74bf893a25b4eb716f0deccabe6dab4b99236c74e7ad7c769f187e06f8ee1dbab780f54f0bdf0e971a45de029fa74fd3b55ef00788be13f893e213688baa78d74eba8e5daad334415a3dbc36e539ef9c62b3a94efbab1a46ac9bb5ee7df16f7597dc9b59a32180cfe59af9db56f851aaf8025bebc925b7ff84e3e276b1269fa684f9dad6df21a471feea0e0fa8ad7f86bf183e19f80a7b9b1b6f14489716cfb659351ba277718dc0b1db8cf7ef9aab75e17f106bff1e743f1c786fe2278335b9342bc927b2b1d4d1956189e1d8c8a6327a900e76e783eb59d0a6b9d39ec5568de2edbd8fb83f66bfd9f749f847e0fb1b7b7b78ee2e911419cae5a4638cb7d735c9fed99ff00051ed07f64ef15c7e16d27449bc61e298d77df449762de0b0e01019f0496c10703fc6bccdff6bafda03c31f6792c7c2ff0b75b861d8e3c8bab88f3dcf5001f5edc77af81bf698d17e28f8d7c47e35d5fc49a2c3a3ea1e34d46eaf2496079311094f015c8c6d518007d3ae057d262333a6a8f2e1dfbc7cfe0b258ac47b4c5eb13f443e04ffc160b45f89df112c3c31ae7846e3c3b75aa37976b762f05c412c9cfcb9da083f5f6afadf4cf1043aa41e605f90e410cbd7db9ebe95fcfafc33b5d77e1958f876de537b7d3697a8c172d7d1ca26644594337cb9cf033fe735faedfb3b7fc140fe18fc4a31e9abe234d27504c6db7d553ec8efc7382ff0029e9edc135a65998cea49c2b5b4ea4e7994e194554c22f54751fb52fec57e1bf8dbe0bbc856c215f3632c610a308707e74cfdd6f71e95f0bfc31f16eb9fb34fc5fff00855fe2e6924b3b9cc9e1ed4653b8ca83930b9fef2e40c1f51dabf53b46d66d754b359ad6786ea1601d5e19030c7d47635f22ff00c151bf67fb3f89fa35a47a6225af8a0c2da8e913aafcd0dcc2ca4a83fedaa85c0fe678f53158386263ef6eb667839762eae0eb2fe57b95ed2ed670926f231e9dc67ffaff00a5795fed11fb21697f192fb4ff00106912c7a178d345944b63a8ae00948c6524c1ce1b073e9fcf23e047ed0da878b3c23a66b1ad69b1e8fa4cda789a4bc9e6e0cea4a489b31d432b715dc597ed29e01bdba5b75f18e84d75303fba372ab21edd0e3bf5fe75f13520e9bb33eee3152b496c78efc61fd9d2cbf6b1f87f7da2ea76b6fa478d2c632b7112825249803b5c671d4f7f7afcb0f8b7f09f5cf82be39bff000df882ca6b1d474f90a9122604801e197d41afdd35874bf135ec3aadb4905c4d1aec59a361ca8e80e3af4cf3dcd7ce1ff0550fd911bf68ef830be28d0ed7cef18784232e5231992fedb3f32fa92a06457460f172a52e591cb8ac3a9a6dee7e47c56f90319507a64fb7afe07f207a543344219f7f3d8fd3bf4ed8e9fe706e4c3ecf7415836d6c865618c3700e47d7f99efc54778a44bbbb673cfb738fd0febdf15f49177d51f3d28d8ab751f0b9cf42369e3b7f863f4efd285baec9d87b56984062dbf780e3df38fe7dbea7eb9cf85332f6f4ce78ad2272548750847cededc0a9205dc19bf1fad35be50d53594605bb16f4c7bf439c7f9efe99cd0a29bdca53f12b5329f3ff00ad34ca97b9c92dc29f0388db9a6629c22623ee9a10d5f72ca9dc33ebcd2d362188d734eaa360a28a2800a47e50fd29686e54d0057a29de537a5141bf321d07dd8ffdd3fd2a4a8e0e517fdde2a4a0e7419a28a281851451400c9f989a9106c655feed4879a31cd02b7526b698448ddb9c83f81ff3f8fd2abcd26fbbff003d29d504bb849b803f5c505b9be5b1af71759b6e9bba939cfd3f0ce7f2fa8aa70dc62e1893f78e4fa8ff003fe7b546f23795b73c0e6abc0ec673e86a546c54aab6d324d4a4fdf10c30d9391ef4d997cb802838feb5244be6dc73f754e3ae2a3bb0bbbd6a8ce5afbc3b4d5dd76bc679fceb4e41b88fbd9380d9efd3f5e40ebd0f5ea465581c5c0ada2bb769c1ce063f2ff3c71dfdc5448df0b7e5d08641b6d98fe7ce3a7ff5ff005cfae2bd73e28f8492dbf678f86fab247fbc8a292de6e3ef0918bae7d3a1af2bdbe55a48147dd0d8e735f4d78a3c387c41fb1ac712aef934ed32daf93fd9d982d8ff0080b1ff00eb572579d9a3d7c2d2e6563b8ff8260fc52ff8541f097c59a95d431be9abac44d248c7e632088e11475e6be97f137edcfe2cbad7ec7c3fa0f84dae352bfb74b8289f37d96271f29720f048c7e66be64ff825dfc2cd2fe2b785af64d4f5168f4ff0ef89ad753bab32a04772860751e6127180d83f857d95e23fda4fc1bf0b6f7521e1bd26df53d52e981bab845f2e2f9460296ea40f41c57cfe36eea348fa4c2dd52462788bc11f19bf68bf84377e1ed6ff00b3fc37a7ea4e82536d7645d4c80e4ef20746c722a969dfb257c68f0af875b4cd17e266bd636b198dede28b597f2e378ffd5e06de318c0c1f6f5ae37e23ff00c14535ad1f4b79ff00b4b4ad3d49c2c5671acb313900f524e3df8ef5c01fdb8fe2478bf57924d26fb581616ad992e5d308d91d0e0633c8c0ebebc6056187f6b18be576b0ab72cbde9bd8fa7e0f00fed29a869ed6f7df1b7c551c370b89561d61a3273f31c1450e39f7e6b73e1afec73e1df086a09ab6bb25e78bb5e4e4df6af3b5d321249f977e71d7f9d7c937bfb757c44f096acaf2ebb34ea81b368615926762063208f940f4aadabffc1553e2b41a347f64d1e2b29378517b7766a63039e9f2f24fa5394eb4fedfe2453a7496acfd20b78da240912b2af002a74e381d3d31fa56678dfc6fa47c36d09b50f106a56ba4d9c79024b99026e3d4803a9f5e33fad7e5ddd7ed77f1bfc71a934d6fe28d6a69ae97c966b38951573c9550a36a0fa55ed17f63ff001f7c65d523b8d66e3c41a95c6e5676bd2fe5c6bfc5ba4738fe951f574b49334f6b4d6c7bc7ed1bff000506d2758bfd4349d0bc4c64d2641e58b7b0b62935de3a8321e8bd3a60fd73cf8878bbf6cdd5342f0dae93a2d87f675beed8d0c04a2c8a791923e6666c9cf6e7bd43ad7ec992683a88d334fd674fbebe2cde6ff6721b8921ebc6fe99ed81f9d7b0fc10ff0082745c5d5e43a86a91cd671020892e8eeb861c7dd03853f5aafdd41dccaa549cfe14786fc37f0b7c42f8fdac5bc70c5fd936eaaf2498f95634c64c8e7d873cd627c48d4743f0cc32685e17d4a4bc8614922bdbdfba6e24241214f5201fc307f0afb23f6b5f883e17fd9a7e0aeabe07d0589d6b53b511ddc90905ada23d771ebb8fa7bd7c65f05fc0da7eb17b35e4c22fb35b8020b570376724976fcbbfad7451a9cfef5b431ad4dc3e2dced3c17e0682c7c1b0db4d0b0172a92ccacdc9e071c5737f113c2326892c370a63fb3ccfb1515705491dfd7a57a8471fc87e5cf1d076f7ae47c79a64de34bdfb2e9b24371f61cbccb1b8255bb29fc856d1959e86124da393f8730477be298a19234915d18e186ee9cf3f8547f1d7c3cfe14b9b7f1269d68d246e161bf453c2a64618739e07f91573e1c59cda778d36de5bcda7c91c4db05c26cde4f1c67f1e9e95e9173610dfe9f2dacc8248661b5d187de1fe7bd5ce7a9318e878af88bc297d1e87fda16d24ba9695361966126f6b66201d8df43fcfafae0d978a750f0fde40cb75711b42389125281876e7f5c1af66f857e1fd4be0e7c45792cfcbd47c377f1335cd94ca1a3233ca91ebe98ed5ed9e28fd827c3bf1c3488fc45e09bd5d33ed484c9a74a37c5bfba03d40cf6358cb1118bb1b4799aba67cd1f0ff00e3f78cfc276d149a6f893539d76b30b66b824ae3d149e9db8ea31c57a041ff000525f1d78564b5fb7c36dac58cc36c905e479665cf239e463fce69be2afd87fc4be1b30d9dc785f549d151d4cd0c6d2c3818e432e5949f4e95a367f0275db85d3ed6ff00c3baa6a563629b5527d39d640a0e768914061dfa1e2b3f6d4e5ba2e52a8763e12fda4be0c7c7031c3ad69f3783f597e37db0db1331f4c023bf4c574ba5fecebe0df89fe77fc237f10f49d452125648a7841950fbe48f7f6fad7923fec51a1f8af55487ccd77c2772656710df5ab3427278f9f03a7f4aa1af7fc138be22682653a6b43ad4526e7825b4986e3923dff0c73d2a79a1ba60f96d7923e9ef03fec83e26f01cab7de1cf8a9e26d0fcb71b469d70eb096cf3f26e2a7f11f95749e20f859f19359d5a3bc9be335ddc4f09db1bdee9692b42a78c03f4f6e727bd7c27ab7c3bf8c5f07f4fb18afa1f156936a26f3612b2b881486c8e41c67bfa1e2b7be1e7edbdf19bc23a9c765a9dcea12daa4f88e7b9b70c5d78c6f246707d474ae9a588aab484cc274e84f492d4fa7bc31fb0a788345b6b7887c54d6618e1324862364b340eeee59898c900024f6fea6b9af8a7fb1bdebe9cb2f89b4b83588e3906358f0f46b15dc0993cc909fbdefb7b533c0dfb667c48936ff6b7862178a4ff0056e22d8ad96f9402b9ce477af4cf0bfed936d04f1c3e20d1b52d08c9c19a44261279ef8ae4ab1a9cdccdff00c13aa2a2bdde88c4f855f07f56f87ba4417fe09f1336bd6308c369f77f2c8c075183d1bdb8af6df87fe365d760f38c725bdc4242dc5b4bf794ff00129cf63d2b85f1ef8174ff008bd6d16b9e09d7a3d1bc516d9920b8b671e4de647fab917a73c726b99f017ed3ba9f87bc42de1ff1c69cda5ea1bc2b4fb70b2363ae7d0fe3d6b3f79abbdca71bee7c01ff000543fd9793f672fda56ea6d3d7fe29df157fc4d74d603e542c4878ff00e027a7f5af9baed37007fbb9ff003fa7f9e08fd63ff82b5781b4df8a1fb20dbea0ade76b1e1fd485de9f220dc5e2656f35063af001fc2bf272497ce452bfc40e0fa7ff005faf4e7f98fa1cbea39d349ee8f0f1f4d29b6ba94d46d90aff000f4e9c7f17ff005ff0cf420015506db96cff007bbf1f9d5a99fca4c8e33dfd38ff003f903fddc558d59fb7cddbdebd389e3d497443586e3fad5ac6db765ec33d71cfa7b7a7f9c525aa98d09f7c8fe9fe7ebe8417ddfee6118e01e3f0e7fcfe3f5c970e4e55732e5ff587eb4da748db9c914da3a9c12dcb30a8f2c71f98a7d006d14551bf40a28a2800a28a2800a28a2800a28a28023b71845fa5494d83fd4afd29d400638a28a2800a28a2800a28a2800a08c8a28a0064df2c2d5591b61156a71988d55a0ca7b96a2e14938f98e6aab1dc4fd7bd5903744ab9c645432c4633f5a072d87d8b6d9c1f4e6b6fe5f2cff75540380391cf3f4efdfe9591a369379adea71db58dbcd7570f92b1c485d980049c01e8013f856a5ab7fa3ac8de99e7bfafbe78cfbfe3c67268ecc2c6496a8965cf91206eea49c64faff9fe95f66fc12d3e3d5fe0f689a7cd810ea5a20b67e320ee523fc2be2e74c165e30c85093f4f41fcbebd3bfd87fb3beaca7e0cf876f2697ca8adaccee918fdd11b30fa7f8d70631da28f6b0376d9e6dfb286b537c3dd77c71a0de5e496b6b6e51a58cbedf31a19180fa93e95e976da95f78c751be975c99b45f0c5aa8b88d532935da038ea4e72720e00af03f8bdab7dbbe3edf6ad6f0b59d9ead2e62c39c4d851939e3a919fad7d21fb2f7ecb9adfed2baad9de6a178c34fb7386593958a21fc3f526bcfc4b8a4a6f43d2a1524ff76ba173e0f7eceba4fc42d666d512dfecba2dabb3bcef9919c0ce36e47718c0c57a7d97c1df1d7c77b7d3ed7c25a0ff00c227e0f86ef0279dc4324aa0f32b21e493d3eb5f4c7c27fd9b74ef025b69eb2af9b0697b8dba07f95dc8c6f6038e07407a57a9c10e536a8f957a0f4ff38af1aa556e4e57f23d0504bdd4783f81ff00e09fbe0bf0dd8b497f1cbaaeab338966bd9be66638c6173f747d2bd0ae3f664f036a1a1c9a6cde1bd3e5b728a9865f9881cf2dc673d7df9f735de2c7b70769ebdbf2ff003fe4534c9edc7d3a8ff3dbb1ae7f8b5ec57b38adcc7d17e1a787fc370247a7e81a3e9f1c2b88d60b444f2c631d876ff1fc23d6bc01a7f8893cbbe92f2685bef41e76d898770546063dbbfe3c6d8973f5e0ff00f5ff00cfe7483a01edd327a75ab0e55d0cbf0d7c3ed07c25f2e99a558d86ee098e150dd31c9c67f3f4eb5a91a2f98bbbeef068e1bd76f6cf51d3fcff00851b7770460af078ff00278c50d5d583a9f9effb7be897f37c4ed7449a5cf0c1a95f971b603b1e24002927a1cfa5723e0df03daf8561b86823db7176e1e4623e619e8a3dabf4bb51b682f6d245bc5824b78c33c9e680ca0773cf5af867e3d78d341d77e386ad06816b0db59c71f0b0a617007de3e9babae8d6b2e4e872d6a5f699c2f88fceb85d2f49b46d97fe22bf8ec2175fbd1ab11bdff019afb63e087ecebe13f849e1efb1e97a5c1fbb27cdba9d43cd72ddd998fe3f4af98ff657f8597bf18fe393f8a3c89c7877c32a6d6d5981c4f3f5771d3fd91f857db5a38486d58ac88cb9f988605436791f5cf14aad4d7434a74d38dcf39f8d5fb27784fe37e9535ac96d1e93a932e6deeed1423238e54e318ebfd6be2dd2d6f34dbcd4b47d4936ea9e1fbb6b2bb3823791f75f07fbc39afd222c53e6dbd0e7e98ff22be30fdb9bc29ff0acbf680ff849bcbf2f43f1959c714d2853b63ba4e0127a73eb5387a97959915a9ae5ba3cf3779304926d2428c01d89c8c0ff003ed5f5a7ecadf0d6ebc07e0145ba9bcc975093ed3b01e101ed5f226a9a845a6e9525c4ec3c9840958f50aa0f3f97ff005febf797c39d6adb56f0e69b716f32c90c96b1b232f705462af1527a114373a98e3f2f38e99e9e94ef9837078ee281c515ca7510dd58c779feb15641fdd71b97a63a5436fa6c3651fee618e28f242ed1800f7fff00555c2702aa1d72d174efb433ee874f1335db20cf96474c8f5aa8ea673b44835ef0dd8f8a74b7b3d46d2def2d6e14831cabbd413df9efd791cd799f8d7f640f0af8eacad629adfecf77687689d0643a67a38ee31c67ad7a9d8de25e59c72aeedac8083e831dff003fd7eb5289514eee3e518e3fc28774ee2e54d6a7c9a7e1a5f7c1b48fc33addc25e58ea2f3259c89c3439242727b7f223d2b9cf871e3fd4bc21ac49e11f12c69a86873092d23bab98ccc6300120e79e57079f4c74afadfc7de02d2fe24e95f63d52d565585fcc824ce1e27c75cf5c73cf6e2bccbc19f0824d0fc4771a0eacb35dc1a78fb4e9b7018b47246e0821bdc138c7d288d6925cb3575bdfb14e9c52b2dcf145f0e6a1a0e913eb5e17ba9a39b497f2efede093855c92b22f62a4541e35f8cf2fc59f0a259f886da19352d3ce6cef917e771800a35777a5fc37d47e015cdd59acacd0c6c2c679df26196d676cc45b8e763fca73c80dd6b87f8f9f0d21f87fe2f86e2cf6369bab2b3c6c9ca473281be3fc0fe98ada32f7adafcedfa184a2d453672a7c477daec3a7e937b797575a7c2ce1609642cabbd769e0f1d31f4afcefbb4582f2e1149db0ccea0b0c9c2b3609fc07e7e98afd04b41f66befb412185bc724bd3fbaa5b8fcbbd7e7cdfc8d7172f2fdd323349c76cb67fc3fc9c8fa0c06ecf1f1fb2655b84fdcff10dbdbf21ff00b29ffbe7dc536d938538e17b9eff00e791fe1c911de48c7f75b3ee0193ed8ff0c7f9c626b16692d579523033edd40ff0fcbd307d4e878fc9795c76dfd0f7e7fcf7fccfbe21bd65116df41d7dbfc9cff9c0b0a37e3fdae9ef9fff005ff3ebce6aea1c03db82483d41ff00f563ff00d74e2151be533fa0a7470990537193f8d58b7528bc83d69a3cf51bbb1251451546c14514500145145001451450021dddb1f9514b4500361ff52bf4a753216f917e99a7d001451450014514500145145001451450023f2a7e9558c4ca32455aa0f341328dca9bcfe5d2baff00823f0d25f8d3f14749f0fc727931de4c3cf9323f771e465bf0cd725709e5b7ca0f4af6dfd8c1e2d013c5baf488b24da7d9c715b8ce1bcc77c003eb815957938d37236c1d2e7aaa2cf7af8fba7fc2afd99bf6a9f8477de1d934d5b5d263365e248605caa1c6cdf270012cb2364f1d3f1af97fe31f8674ef09fc56d7b4fd22f21d43478ef1a5b19a33f2bc2c7727e40e31d88af6cfda2bc336da57c16b7d29ac63bcf106a1722f669b0be62953ba427be39c7e55e4df11b44b5d7b46b4f1068ba7bc764b1886e9ade16f25081c127a67839fc3debcfc3d4bea7d3622d6e48ad373881a649ab5ec3044555e66d8327a93d2be9dfd94a68f5ff82d269776fe5ff67c9716538ff9e40aeec9fa0cff00f5ebe605bc96c1a3b8870ad6ecb220e79c1c8afa8be17e9f1db78f6fac6d61db63e3cb18b51b02a7e5f388db22fea78fafd2ab197e432c0c7dee6472faff00c00d53c51f07dfc7d690ac965a35dc11c4256c17479368555ef9ea7a600eb5fa7dfb2168da3e9bf083419f4692392d352b65b932a26ddcc724af4ec78c56f7c15f843a1f863c01a0e8ed631496ba5986e3cb61f23c8a08cb0e87a9ac3f875e116f811f17756f08c16f71ff0008eeacd26b3a1ca01f2edb71fdedbf4c0dac7207a57ce62311cfeecba1ef61e8c63aadcf605e78a72a9038ee31c1a62738615346377bf43fe4d70ce5d51ac63d1899e3d78c7ebfe7fcf34d2a54fe3ebfe7daa66b7c465fe6e067a7f9f4ff00f5544c778c1f5e3fcff9fe5529b29c46743f964548581e3f0ff0fe74cc67f2a43c9fd31557247336f7cfe24d318e694fcd8c64b67038af0dfdadbf6a083e1369971a5e9d70bfda091e6e675e45b823851eac7fcfbd455d9327a147f6ccfda421f03f86a6d074d99bedd703fd2248cfccabfdc1ee6be6bf80df0d57c79f10a3d1277b86d4352b73aa6aceabb843086dab1eefc71585f6a9359964f10eb9248ad21f362595bfd586ce18ff00b47df9aa31fc5fd43c1de288b5af0c4dad59ea4b079525c4164658a5881ddf302a548cff005aeef67c8bcce6954e6767b1ef5fb6f7c6aff8539e17b3f863e0976d2d9ac44fab5c5a66392d91f215030e8cc39e7d6b23fe097fab5e5b783fc4ba15deaba8ea0fa1ea50dc4725c4e59992707afd08fc01efc5788d87c7383c5dac6a17dacea0f7dac6ab399af6e248d50b9036edda3a0000e31c62bb0f815f1c347fd9ebc73ae6ab0c1fda7a6eb9651c735b4128496292372411bb8e8c7fc9ad396d4acb565c6aa553cb63db3fe0a7df1275cd2fe0c785fc29e1bd5af34ad43c557b2dcdc4f6accb325ac2a0632a7382c71f87b5727fb1ff008e87ed1bf0db58f877e369ae3569f48851a1b9b993cc94c4c4e1c13dc1ef5c4fc6dfdac2c7e3afc40875a3a75c6936ba4691fd916904932cd23ee94c8f21da0019ce31935c1e8bfb404df0c7c6abacf849a1b5d625b67b399e5b55985c2921b0539e847f3ef4538fb9664d4ad69e9b1b571e19bef02fc46f1478075591afadf4b8584372c4166819f600c3dbfcfb7b87ec43f1ce4d167ff84135cb8db7ba727fa1c92367ed10827041efd857ce375f12f5ebcf146a1e21f13d95e49a87884a3cf7cd60f6eaea3a2a80bb428f418ad6bcd424d62d2d35cd16610ea9a4bfda2d6443f348072d19e39c8c8e6aa71524a2dea6319f2bbf43f4b6c6eccf12b6e0723a75c7f9ff00eb71563ed0bebfa5789fecaffb42dafc5df095b4c640b78235de84fdec8e723d8d7b244ff68e4f61d477e6bcdaa9c5d8eed1ea894cbba4e0f51815cb7893e0be83e2cd4dae2e61ba5333896648ae192395874deb9c1ed5d385dae3d8fad3c74e9d077e723fc8ff00f5d4d397726512b4022b38bcb8c346aa0051e800a6286cf5e3b54971febffdde073d7fcff4a6f4fa7bfe153ed3a3239463a33b71f853b0c0eef4e01f4a09e3af6ff1ff000a53c7f855a95f44472f5656d5b46b7d76ca7b7bb1e647751189949ce7d3f5e6bc7fe3bfc279f57f869e2b5dfe649632c5aad82eedc5081b6551c606704fa57b518f7a91d1b8dbc6707fcff9eb55e6863d4124b6986e86e23685c018c860455477b84b6b1f9e3abde795e1cd5261fc1a6dd4839c7485ebe0a4c1b35ddd3683c76afbebe24680de14d3fc6da2b9dd75a6d86a3181d4902290838c7a76af84bc2be199fc6bade99a3dab2acfa94a90866e880f563ec2be972f97bad9e2e2acda4cfb4bf605fd8ef41f1b7ecc9e22f166b11ccda85f697a9cf036d53e5ac50c8108241ee3f5ed543c75fb0878763f809e03bf8ef6dedf54d5f4686e5da2204892ba16fde01f51f89fad54f8ff00fb59cde12f0e69bf0bbe1cde476da769f662c2eaf947eecab2e1f19e093ce7e8473d6b95d52cbe207c344b5b8875e8fc59a5a6d492de68764a9185180a47603b544b9efccd9d5254d5923e75f14785ae3c1fe27bdd2efa30b7766e639063861ebf8e3b5737acbed9368e3b0f71fe7f5cd7be7ed93a74573a8785bc450c687fb66ce48a465232cc983cfbe0e2bc02f0fda2e18f057b139e7d3f4af530f2e68dcf07191b7ba430ae49ce0d4b474a2ba4f3d051451400514514005145140051451400514514011c23e44ff76a4a6c1fea57e94ea0028a28a0028a28a0028a28a0028a28a0028a28a002bddbf633d0e2d6b4bd5a367da2df53b4b99531c4889b8a83f46e7f0af0b88e09fa7ae3ebfa57d21fb0bd805f06f882ef6e0c97d1c40fa8084ff5ae5c67f099e865b1fdf26687c67d7e4d73f6909bc3f1c8df6996cedec6100e4234a774840e9c03fa7b54eb693783eefc45f0db4165d43496264fb4c90891c89106f8d4600c8209f6f6af41bef86fa0f87bc75aa78fe48ae2e354116f8ccb2e52290a08d481f90ff0a9fc21f0b60d22cec669bf79ab43335ddc4c1ff89d4ee04f4da33fcbe95e4fb64b447bdc8db3e3cf18f846f3c19aedc69f7d0cb0b231f2cba6df3133c115f407ec8d737de3ff000a78763d3e38ee3c41e09d63cfb28dfacb17de31fb83c8c7ae29bfb4ceb7e13f8a3e01be5b0d52d6f3c49e19910c6b1e77491b300ea0e39c7b7a7e5e7bfb28fc4cbaf82bf1eb499a4f32dd24bb8d254718d8e186d247e5f5aeaa8e55293bad4cb0f6a7552be87ecd7c28f13c3e2ef0c5aea50ab469791ab3c67fe58c9dd0fa608239aeb9496dbc2b797bb6e47dd2c3071f5af3af84760b16a775a8584cbfd97ab05ba68148db14c7862becc307db27f0f4589b31f239c73c57cad46d3d773e8651b3ba24247af7ff003fe7dff3108193d3fcff009fce984feeff00cff9ff00f5d3e6b7fb3087f8bcc8849d71d6b1e51730f690038e9dbe9fe7fc698fb71f2f7eb9ff003fe7f3a44395ff003fe7ff00d7f9a37f43fe7fcfff005e975b1419ff001ff3fe7f2a6b1c1fd29ccdb4fe34c43e6cea9cfccdb727dbb7e1fe34f9ac4ee709fb407c64b7f843e0e9248d95b58bd1e559c47d4e72c7e9ebeb5f04f89a66f883e319efb50b833e95a2bb4d7723827ed975827049eaabdabd23f6b0f8a575e31f89dac5c5b13379177fd8fa5479f95581c3b8edc60e7d0547fb35fc0b1f13fc6915acfb5bc29e147f32e5c3edfed0bb2776c3ebea7f2f4c76d3f723ce7349b9cb911d7fecd7fb2cc7f132dad7c51e2eb599b4e6f9ec34a97e5128c82b2c83bf4e057d63a668f65a4592c36f6f6d0c4b185da918552a063b76c579f7c73f8f7a2fecd9e056bebcb66bed41e12d67a55ae5a49540c8e0676a01d4d7cfdf0f3f6a7f8c7fb4f78ca2b4f0bdd699e1cd2e55579e4b7d392e8c41ba202e0ee7e0761d07ad5d3a753113b2468e30a71729bb289f4a7c44fd9abe1ffc548a4fedaf08e877372f9cdd436eb05d027a1f31304e33debc67c4dff04aaf03ea377249a56bbe2ad255882b0f9f15c4718f45dc9bbb7524f35cefc5df883fb497c07f8c3a6f86afafadf575f122993469ee7438a18e745c972c131cae79afa73e1f7c17f8ff00e2ef07c97d1a780ef2fa44df6b6d2c735b34f807e5e3b9edeb9fcb7fecec446e8e296330d68cb996a783f86bfe0957e01d19da5d4b5af156b1ce7cb9678a28cafa1d881bf5af62f87bfb357807e13c0aba0f85f4bb4917fe5bbc026b83ebf3b02d5c9fece173f1d3f6b9d02e2facc785fc036697b7163be4b07bc995a0936395dcc0750464e46474eb5e47f19be0f7c7ff000d7ed4f17c3b9bc5be22d5b5cd562fb7e9f7d138b683ecb9024711a6146d1c71fd49a9781aee3cd2d8ba78ac33a9ecf995cfadb50d1a1d5f4d6b4bbb6b7bab564f2da19e359118639183918af983e3cfec551783a4bcf147816368ed1019af7451f76303abc5c7d72bef59bf12a7f8c5fb15ea5a7c9acf8af56f1468ba948b0226a90e248e4ff9e41b279217823b8e99af76f813f1e74ff8bbe1b37f6225b6b884aa5d5acb19125bc847420f63ebe959623055284ad2f23a29ca956873d3775a9f137c26f1a37c2af881f6ab09196d2e2437b0478c6132049191c72bc1c7bd7dfbe07f1247e25d06dafa17dd1dd2091187bff874af923f6f2f83107c33f17e97e2ad1e0f2348d5ae0ccf1aa9d905d63f7cbdf01e32c71eab5eb3fb12f88cea7f0ee4b5925129d36e5923c7388d8ee5e7fce7358546a4b9919c7dd972b3ded1d76af23f5e94a1d47f17f3ff003fe7f0aad04b94f7fe7d29e1f27bd7273337d0497fd6311df078ff00f57b7f9e2936e3a628c65bff00adf4f6ff003fc85fd6aa31bea4c9d853f5efeb499da7dff9519e7d69030cd5c62910ddc33b47ddce7a7f9fcaa187699f74876c6a773b13d077a92593039c73f87f9ff3f8f9a7ed3bf13d7e1efc3bb886190aea5ace6de151f7910fdf6ffbe73f955c7566723e44f8a5e335f1d7c51f899af3151a7ccb750aede576adbc81cfe3b857cc1f013e0bdc5e5cdbc93ef8669a013bc8460dac27a0cf50cfc7e75ebfaadc8b2f833346d2156d7a4963dc7ef79723b176fc231fad63fc13f899a1dcf8724965d534fb5bbbebd951639275490c31e1221cff00b3fcebdbc3c9c61a1e7d48a72d4eaafb438f4eb6b7d36c3c3f6f7f6adcb8628b907ae723258fbf7fcab9fd7bc4d1e956da6cd60ccba75c5c1222272609a3389223f876f6af44b6bb569e19a17465dc0a3a90cad8fa71ff00eaaf09f1ab369de2ef88964d2663d17c410ea71a6725126186c7fdf43f11ef5ad38dc552da6857fdae3466b7f817e151fc36bad5c451329ce62957728fc3047e75f38c872ed8f5afa6bf680864d7bf64bd1ef1d5bccb1b9b7b99063ee825d391f88af99678fca94aff007783f5af5307f058f13308fbf71b45145761e785145140051451400514514005145140051451400d87fd4afd29d4d87fd52fd29d4005145140051451400514514005145140051451400aadb7d7a7635f5a7ec6b611dbfc11b47451baf2fee1dcff007b6ed51fcabe4c8f925738dc31d702be9cfd8d3c5aabf083548376db8d0ee27b9191c0063dc0fe6b5c78ebba7a1e9e57fc6d4f58d56f9bc60daa6976e62686c6fac239ceec646f2ee3d3a28cfd6a6f8ad06abad78724d27418e49b5af135eae9b6ab18f9e30d92eded8506b8ff00d9db5099bc19a1dc5def9350f15adf5fcd230e1bc9718fd18915f487ec7365a36a5fb48ff696b17da7c31f843459ef23825930eb2beddcfb4fa461bfefa3d6be7aa49d3763e969d3e667e7efc42f84d6fa2786e3bfd2636867d3df6cec64e2650e01273e8c33f97b57ad7ed23fb30ea9e35d36f3c5de19d3ee6e2e349584ea51c0bbb6029b84980339e393edf8d53f135b47e27bb5d22d4ee6d7b54291053cf9666decdf40beb5f63fec7faf0d0be30ea96acdfe87addaf97e53fcd1cc63238c1f6fc2ba678c9c69a924634f0e9cda4735ff0004dffdafe3f14f822cb46d6ae02dc5b7fa333bb72add0039e99ff3cd7dc3617c2e2056e09e0f1dff00cff9ef5f097eda1fb0d6a5f06752d4be2b7c2d8e17d31809f5dd1198288f2dcba1cf1c9c9c7bd75bfb16fedd30f89ad6db45d799edae940086593900e300fa8f4c76ebd6bcdc4414e2ea53fb8f4e9cb95724f73ec5b8e6d1b1dc1e7f0fff005d5a9af16ffce9a16f3ad45bc6a922fddcf1dc71d6b3f4dd561bf8d25468e456c3641cee1fe7fcf5ae53c25f06e2f086af2dc47ae6b97162647961b096e09b6b62cc5b85f639eb5c3cd629c6e76aadf28fa52b1cff003a6226d4c372471f973fe7fce5e79359f5b9630f5acdd4f588344790eefde2dacf708323fe59a16ebdbb63f3ad261fcf1f8d707e3fd7e36f1cb68e5bf7abe1ad46f2520e1635f2f0093db39ff22a9ead13b5cf82eeb54b8d4fc4925c5bc6f79789fe8f6719e7cdbebb624647fb2a73f8d7db3f0bbc29a1fecb1f0124b8d4265fb1f862ce4d4b54ba72337139f98e4fa963815f2ffec35e148fc61f1934dbcba8da48f43d29bc48f9e54cf74e618339f48d188f4afa27f6c3f04cff0015fe15e85e05b5bdb7d3ff00e12cbfb87b8925236b456d6ed29ce7f87794049aec8479a7182f2318de29cd9e81fb037c0587f684b96f1ff8d7ce9af3c587fd1e103e5b1b297ee46320e0ec2338abbff04e0fd8fb4bf81d1f8c8ed86e3fb33c6faa69f672abeff3208a5c46738032013d3b8af9f6c7fe0aad6bfb397ec19e249345bed393e2369d2c3e1fb1b48e5576b675015e651ce546c241f5f5eff287c01ff82dc7c5ff00d9f3e1c5f685629a1eaf35c5c49770dddfda891e192566691b008dc496279cf20761cfd8c62a9c6318743e75c65554a7395b9b647ed37c7af875a7f8dfe3cfc266bcb8b75bcd1ed355bc86dd99773c4de5a1603ae3391e9d6bd8bc293db786a48ef2e248ed74fd354dc5c4f27ca90a2025893f4c8fa9afe663e3bffc142fe30fed17f132cfc59e20f196a49ace996a6cace5b2db682de22c58aa88c28e49ef93c0e7bd47e3aff8284fc6df895f0ee1f0a6b5f11bc4f7ba046a636b3fb5ed5957bef2305b3ee4d6ded37d0e2fecda6ec9cf6feb43f7dff61cf10d8ebff00f46d56cecd628358bed42ff002130cc65ba95831ea324367fc8adff008bfe2ed374efda9fe1ae9ed6ba7dc6b175a0eaaf24cd06f9e2b70f1e06ef4273fad7f3ddf017fe0a17f183f6695b28fc2be32d4adec6c06d8ecae1c4f6e17b8d8f903b74c702bd0751ff0082c7fc64d5ff00691d3fe255d5d69726ada7e9c74c16ff00665585e163961c72096f4a54e6a31e566b53014a5514e32e87ec1ffc1447e1fe89f16d3e0ae97a86e56b8f1dd94d843932a44923b2e3d3a83c77af23fdacbc3de1ff00d9bbf680d3bc49a606b3d2fc473db689ab45bff77e6cbbbc8948f5ca919ee0fd71f9e7f15bfe0b7df163e29fc5ef05789ee6cf43d3ad7c0f70d7167a7da41fbb91981566766c92c41233fcabdb3e247ed123fe0a34da5da2ea96da5c3a7db1f116a4e97091e6e9633f67854363241c93c606d3c74a2b4215a3252ec14684e838ba72ebf81f487ed2de0887e29fece7e30d29a232dee9d6726a766475135b8dfc0ff69415c75c35781ffc13ebc56175cd7348f319842b04910cfde89d599187fc04fe98f5c7d2ff000aee93c51e08865322cb26b5a2485d81c82d25bb07fccd7c6bfb1e5ccda2fc52f87f7c2393c9f16f8625b177c601b8b42401f5da7f4f6af89e56b9a2f63ea1495d347de302ab46add4e315300a476acfd1a7f3edd5bfd9dc7fcff9fe55783ed6fc7fafff005c571548d99a46c3f60f41f952390133ed9fc29a660cbd3ef7ff005bfc69bbf70fcbfa7ff5aa15c6da0127f9ff003f4ff3d82fb7ef67f2effe7fcfac7e66c3edc1fe47fa7e9f8d377f98ca38fcbfcfa56aaecc9b22d5f55b6d1ac26babc9561b5b58ccb23938000e7fcfd6be14fda33e2ddf7c53d6f52be05ffd29bec7a64238f291ced2ff0091c935eabfb5e7c7e5d61e5f0ce9b71b74fb7245ecebd2761d107af3fafe9ca7c2bf81b0dafc3fd63e21f8b219235b5b575d1f4fde576e78573ee4e08cfb74aeba49475918caf2d11e13e32f0aaf8cb51fec3b37296f6296de1fb231b6d26e2e24589d87fba8739e7bfbd76d7df093e197c36b83a0e93e06d0f59b5d1d9ede7bfd483c9717b28e1c8656031c63a7f8552f0a5f37c3e8348bc923f3664bf49e76ebb24924c06e7fba5baf5ab70a36e68cb79923396f7724ee24fe66bd08ca56b239f956e503a4e9fe1df127d8b4a85adf49bab7fb6da42ce5da0c10b24593c900f23d8d799697a0c7abfed39f14e3ba8d66b5992dd19186558305c7f2fd057551fc43d3bc41f1425d2ec59ae57c33a5dcdcdcca8d98d59d917603ed819c66ae597871ad3e276bfa946bb62d674eb26ce3a49112a47e231fad6b4e6e29a66328dd27d8a7f193418752f80de2cb148a38e3b7d2fcd8d54602f94cacb815f124eecf27cdc9c0e7d78ff3ff00d6e95f6c7c79f1245e19f827e23b995915ae2dfec712ff00799d87183f8fe55f145d7fae6fa9e339c726bd3cbdb699e56676d2c47451457a4790145145001451450014514500145145002170bd48a2992cfe5b631fad1413cc8745fea97e829d4d8b88d7e94ea0a0a28a2800a28a2800a28a2800a28a2800a28a28000715e8dfb2ef8e93c21f1164b1ba9563d37c416ef633973f2a960769fcebce680ccacaca76b290ca47622b3a90e68b89b50aae9cd491fa0df0e7c0034ff8256b74bfbcd43c03711c92468c0efb3983c7291f4cab67fd9fad73f3e9f63adf8abc53a7b5ddc5b6a0d710dcc375061247b67b751c7f79090723e95c8fec67fb592daea36f65a9796d78b09b3b8493eedfc0c36943fe7dbdebbbf8b7f0cd1b58b5bcd0ee57cf68c9d324271e7423936edcf0cbdbd87bd7cd54a72a555a9ffc03ec29d55529295339893e015d8977db6bf711dfca4dbc578b08516516d39600773c735a1fb377897c41f0bbc677ba4eab7d2df5ff008375086e63b973febed6520127273f89fd7151683f1a0dbda4d6da9d8cf0ead6a4ac9037041f5fa547e06babbf187c4bf106a570bfbbb8d1c5939c7f1ab8651ef800fe74fecd9929da575b9fa7fa38d3bc61e19961beb78afb4dd5600b2c522fcb2230e73f98fcb8ef5f9e1fb577ec7571fb33eb136ada7c6b6ba05f6a052cbca98b35b862586d73c8c7a1f5ea6bee5fd9a75efedff83be1f99b05bec811ff00de5e0fe35bbf18be0e685f1dfc0771e1df105bac90b1f360b855cc969228cab807af4e457892ad28cee8f57e35ef1f2d7ec69fb5ec965a8c1e19f11dc79d048562b5bf27e5ce3eebfa1f7f7afb2b4fbaf3e2ddb976b7209eff008d7e78fc7dfd96bc59f02ed354bcbab5b7bc30dec57161a95b46156f63247cae80e3202e7a7e7cd7d95fb37fc4f87e2c7c32d3b5580fcd245e5cc9b48d8ea30dc75a75f925efc7a8a37d9ee7a716fdd9fef01cf18ff3d7f5fcc0307fa52593ee86f199776db7017bf3919fea6918acb17cbc6d3861ef8fff0057e1f5c573eb18ea5eeec39416982fb9ce7a018af8d7c7ff001e2e2ebe29fc56bfb1f9a49fc237b6b65211958d432c2bcfbb49dbf2e95f4bfc72f1937c3df841e20d5d5b12436c6288e3abbfca3f2cf6ff00f5fc39a34cb69a378ca39181db6da5d81250f2f24b25c3f3ee231f5c67e9b518df56655276563d63f619b68edbc71f113f8bec765a0d829c0f9635824638f62c4febd7ad4bff000537f1669be12d0fc1f7dab69736a90c3a2ebac9125d7d9c79afe4468e7b9c12781d4fd0e25fd8d7c392699f11fc7371b8e2f349d06e081db70b9f5f6c7ff5ebc47fe0b9b34716bff09e2f33e7fecad41d932790d7000cfd76fd7fa776157ef9772252b519367c14ea00e8df3618867df93d8e7d79ebd7ad251457d71f2b76c15768e28a28a0404669be5ae29d41381406a34c6a7aa83f5af46fd9262b693e3f68d6975a24daf59ea0b2c535945204693e438c678c83cd79db74f4f7152596a175a45fc379657135ade5ab6f8a689ca3c6dd882282a32773f663f602d69f58f837e14865b39ac65b596f74b30cac3ccb758a778951ff00da0028af2efd9cfc31fda3fb2f784f5bb6599b54f877aaddea36f1c582f22299239a2e7b1524fe149ff049af88373e27f809a24b7d3c973711ebd7627919b733bbb2b64fae77673ea715db7ec433c5a26bbe2cf0bcff00eaf45f145fdb3a37fcf279dc631e9b5bf107bd7c7e323efb8a3eaa31b462cf63f0f78a2cf52d2f4bba85b31ea9189a021baa91bbf4adf73c9fc7fcff009ed9af9cfe0cf8a9b41f01dd69d3349e7f80bc5f75a43076f9d6dccecb1eeff80b0afa22dc2bc9d7a80463b8ebfe7ffad5c32beeca959ec38f1ffd7fc7fc3f5341ebf9f5fc7fc3f53416c9cfbfe5fe7fcf7a8e53b0fe591ebfe7fcf7a95a99bd01c6e9085fbdd3d2bc27f6bcfda523f877a14ba3d84eab793002e65561b901c6d5519fbc738ae83f6bbfda5acff671f00348a56ebc4dab7c9a658c7cbf7cc84738518eff00fd6af927f62bf086affb47fc6abdf1878926fb7699a3cbb7cb9a2dd13dd3027e5ff74ff9f5eda5877c9cefa1949fbdca7b27ecd9fb35cbe246b4f1378a2de68bcb7335969f9e9d089241c73df06ba8fdb67c4fe469da0f85ed9b06f4fda6e55071e5a9f97207b8fe55ee9a4daa8556f958b1c703031d31fa57c67f1e7c71ff0009efc69d6752565fb3d9cdf63807fb119c13f9d44759dc6ed1563c29fc6979e32f18ea5a2dc6c1a26a5f68b18a48e3c35a489f71f77fbcb9fe559c9e14f8a5a8d8ae86fab68f6da7ecd92ea916efb54aa074faf41c7a1e7b5767e0ad2a1d2d7548cc7fbf8f549e460c3a87f9d4e7dc356addf88ec7482c66ba8d707eeeef98f1e9ebfe7e9ebd395be14706eae6b7ec95f03b45f0f45f11b4bb6485ae93c1a6612c8a1a69dfce24b93ff011c0fd3ad73baf78a61f0e6876accc8da85dc43ecb06ec34cd8f4f4cd759fb25789d8fc4bf1478caf1a487c37a6f87e5d3994f02f6576caa67be0e6be75f89fe249be0e5edd6bda9ea5fda1e2cd5778d32c376e8f4ab72c704f6c81f4f5a51a6e756cf71c9a842e73ffb66fc4bfed4d52d3c2b6b346f1696a2e2f9939579c8fb839edcff00915e132c9e63672c7af27eb52df6a12ea17724d33b4d34ae5de46e4b9f7a82be870f45538d8f99c557f692d028a28adce50a28a2800a28a2800a28a2800a28a2802bdd7facfc28a2ebfd67e1450632dc9a2e225fa53a9b0ffaa5fa0a7506c1451450014514500145145001451450014514500145145004914b25aceb35bc8629a3c323ab156538ec7fcfe35f547eceff00185be2d7826e346ba9047ad69c9e640491cba81b19727b9183edf857ca7dab53c1de2bbbf01f892cf57b190acf6b2062aa7efae7953ec6b9713878d48ebba3d0c0e31d19d9ecf73ebef1de90fe3ef06dbf88ade1f275ad2d19678864f99b0e244c773dc7ff005eb8bf83bfb4c68fa16b72787eebfd4dfdef9f05e2fdd0ce00daf9ec0fd7fc3bef09fc48d3db41d2fc416f0c7fd91abce64be2bff2c1dd40391e991e9d2b8a93fe09b1e3cd53f688d021d1f489af7c31e22d423bab4d52de4492dd21ddbcee653f2e07ae2bc7a51a6af0a9a1eed573694e92bdcfbf7f612f1ec1ad781efac566132d95c978d81fe07cf4f6cff2afa2203e647edd31f97f9fcbbe0d7c3bfb10799f0b3e357883c2775228fb3ddcd6f1007878cb33211ebce466bee0d35b7dbab1dbf372727d47f9fc01af9dc4c6cee8f6a8fc29197e3cf0158fc4bf0eb69b788a645fde5bc8cc711c98e09c751cff009cd7ce7fb3878267f0dfc66beb2835a5d1b53d34ba6aba2c8a4c77233859a319ee307f1afaa1a1624f55efd7d3ff00d7f993ed5e37fb5e7825663a578a74dc693e28d3498e0d4631b6398005bcb98e40c3631cfeb5cf1bb7a1d31ec7a178c345d6355d2ad5b44d521d3f50b3b95954ca8648a5519055875c1ff273527823c277da069727f68ea5f6fbeba99a699d46d8d4b74541d8638acff83be2dbef1b781f4cd4b50b37b3bab88434aa0e55dba12a4718c8aeb5cee4603a63b0fa7f423af4fd41ccd6e67ca78c7edd3a91b5f829696e9f7750d5a089ff00da51ce0fe5dba7e95f28c368b7de0cd59ade390dc6b1e308ac54ecea21b38c28f7e653f8d7d75fb69686daafc0992755f9b4bd4adee58f60bbb693edd6be5ef0eea969e0df821a3f892fbf7967a4fc4dbe7b90c0b6e5fdc2a6e0064f0074fe55d54a5eee863522db47d23f03fc311e93e33f88925bc8c62b6bcd33448f2bdad2ca30c07d1ddebe16ff0082cff8c9bc49fb61d8f87e1ccebe16d0adecbcb8d7912480ccc3afab8cfb7e35fa33f00bc37f62f0fc725c49ba6d62fe7d6ef5dc1420cadbf073fdd5c0ff0080d7c563f6751fb407c78f14fc4cd7a4db0788f5279ace246dc4dbafc8983d81541cf7ebd2bb300d2a9cef73b30f9754c57eea9edd4f8b3c35fb3ff893c5526d861f2ce400aa8d231fc00fe75d8dc7ec37e3682c7ed1f63ba2a002736adcff0033e9ce3bd7e86f85fc0fa5f846c16df4cb1b7b58d475551b98fae7af35a3f3019fc6bdd7889b3e930fc0b8650fdedee7e49f8b7c03ac7812665d4ad59554ed32283b47d78c8358b15c2ca3aaeef40735fa8df18bf676d13e30e9932c90c56fa84830b3041b64cf50e3bfd7af35f0e7c69fd90b50f05f8beea10b0dbaa300b1aba85618e4ae58123a718cf27a56f47109e933e5b3be12ab86973d0d6278d1b9d83ef2f4e09618ed8fcf35b5e12f03ea5e2f97f72bf67b7ef34aa718f51ebdabd53e00fec4b75f14ef649dee23f2619191f3c0520f23af27be057d99f0c7f657f0cfc3eb38fceb58f51b98c603ca3e54fa0a9a98ae902325e13af88f7aae913e0a6fd9ef50169e625e6ee324b5b32a7e75c87893c1da9785415bbb560ac0e248c6e4fcff0011f8d7eb2c3a058dbc1e5a59daac7fdd112edfcb15c77c42fd9b3c2bf10b4f991ac61d3eea4e5668570b9ff697a1fcab38e2a4be23e8311c0d0e5bd37a9c1ffc11df5884fc17d52d77379fa6ebc6765eea1a34c103f022bda74785fc01fb7d78d2ce32cb0f8823b7d6e0f9481fbc897763fe06add3b935e51fb0b7c16bcf80df1b3c59e1c994476bacd82ea366c0fc9218a4556c7d15c9c7b57b8fed2368be12f8f7f0afc604116fa82dc787ee9b0739c8921cff00df4e3279fcabc3c772f3f323c5ad869d14a94fa1c27c54b19bc25f1e7e2fe8b189122f13e971f882d39e1a56456247fc0e361fe4d7be7c0ff1baf8fbe1be8dab2b2bc93da47e6153d1c0c1fcce7fcf5f2df8dba18bdfdb1be1feddbbb5cf09cd04c08c82229a45e477ff00583ad3ff00616d4e74f09eb5a3c8df268fa94912e7df27fce3d6b879af1b9c324d688fa06390055ef803a7e1fe1fe7b43a85d269b6735ccc4086d2332b93d30a39fe552274e7f03e9ef5c2fed35e288fc27f013c5179249e579902db2b676f323851fceb38ef627a6a7e7dfed6fe3fb8f1c7896eb544924bdf12f882f56d6c554e5ed61270a883f87231ff00d7afb57f644f8036ff0004be1469da3a999ae362dd5e3b9c969dc65bfcff00f5abe64fd89fe1841f14ff00688d475bd50acd6be1351e44607c8d719c29f4e3ad7df1a75bb410ae460b7241ed5dd56b351e544538daf2664fc47f12af82fe1debba96028b0b2924439da37e0e3f522be138ee560d3fcfb893c98f634f712b7f0ff131e7ea6beaafdb6fc4074df82d0d8a36d7d72fa3808ee635cb1e3f0af817f6c7f12cde1cf83124366ccb26a57696b332f1e5c7b49c67b6718fc2ab074d4aa24cc3112e58f3156dbe330f14cfac5d698863b7bfb9db1ca46d62b126ccfa0ce2b2bc2b70bf113c53269f6172d2470e4dddd8f9a38fd81eec7a7f915f3b689aaeb17491e8da6dc5c9174f8482238c935f5cfc11f85fff000ac3c156b66cbfe9d3b79b74df7b73b0e9f8671f857b989a71a513ccc2621d67b1d6eb3e27b5f87fe0491ee246b7d074788cbe483832c98e09ec589ed8af893e20f8e2efe2378baf357bb66f3af1da419fe04e70a07618ff003dcfaffeda1f1305cea16be15b5999a1b3fdfdf15e37c8465509f61fe7a8af032307d7deba7034125cef738f32c45dfb35b0514515e89e4051451400514514005145140051451400507914514011cd0b48d918e9453cb63d7f2a2825c5090ffa95fa53a9b0ff00aa5fa0a75050514514005145140051451400514514005145140051451400514500e0d007b9fec67e3c54bbd47c2b79b25b5be432c31c872a4e0ee5c7bf5fc2bec1f81bf136f3e0769ba9db68fe77d9af60648a37b9765b576041650738e0d7e6c683e22b9f0bebb67a95a332dc59481d483c9c76fcabed3f845f1674ff00893e1e86f2d654fb494027833f344ddf8f4af0f32c336ee7d265b8abd3e4bea8ed7c33e206f027c6bf0a6b4ceecb7521b4ba909c6e63f32e4fa9cb727d6bf427c337eb7b688ca38603d8e33fe7f9d7e70fc415fb5780b50995d566d3f6de472336d019181fcfa8e3d7f3fb73f663f8910fc47f85da2ea70c8b27daad558b03dc0f6fa57cee228b51bb3dea3535b1eb08e653d17e6fe7807fcfe1ef59be34f0569ff127c27a8787b5419b0d56192d9c8eb1ee040607b639391d318eb57ad9bcc4cf7c671ea463fc73fe4e660ddd59be6fd73dff00cf4c7a66bcdd4ee8b3c4ff0064cf0e6b7f0df43d5bc27acea0d7d2f84f537b5b6f317e636ac4189f9ea0823f11ec6bdb361545ec579fa7f9cf6f4f4af35f8f8baaf82efedfc6da27d98ad9c5141ad24800f3adc4aa37e719f9431fc057a1dbc8b31668df7a70ca7a6437239fc4ff00f5a88ddad424d943c5fe1387c6de12d5b46b8ff57a95b345f46fe1fc881f88af8b7c39e139351fd997e28e8b756b24d71e15f1e59eab771c6373a5bb7d9da561dc7c8921c7b57dcb1b379a3d8f7e83fc9edfe479845e06b4f0d7ed35e268cc2b268bf123c3b1dc5cc381b3cfb690c5271ee92a9efdeb6854e52524f425fda0f5fd5342f807e30d43c2f6e6f2ea4b5096ed1b60a5bc9805d40eea873f87b5795787edace2d16ca3d3d95ac628238e1233d0281dff005af54f833a8cde13b9d73c19a918e49fc33379316f6cfdbac241fb96f5fbbf29f42bed5c4fc47f8651fc1af12bdc59cfff0014d6b77216ce3dbf359cec398f8fe12738c7e95dd83a8a335cc7d170fe2a14f11cb2ea55117967b9f7ff003fe7fa4724595eff00fd7ff3fe79e14dc7f0b70d9a576c9fc7fcff009ffeb03ef68cfd1b46ae8ae616656ea383c8ed5e55a8fec95a2ea735c5e349249aa4adbfcc9794240e33d4f4038cfafae6bd7621cff87f9ff3fa972c4a22f5f97d28e530a9858555ef9c7fc26f87ebf0dbc19169de5c0926f677f2461727f015d3819c63f0e3f3a5e14f6ff39f7a3763bf4f7ffebfb7f9e2a429518d38f2c46b26d51ef4da37714a06681b307c6be214f017893c1fe2c919628347d5d2c6f24794a27d9eec794db8f4c060a7fce2bbbfdb174e8f5bf815a7c90ccbf68d2fc63a335b156ddbda59bca3d339e1ff001af2bf89bf0e2eff0068dd734ff8796bba3d39a68f54d6ae15b1e5431b7cb183eac48ff0f4f6ef893f0eede7d3bc1fe19d3f74305c7882cb51705c1296f659704f3fdedbf9d7958c9538eacfcff88a51788b20d7fc1c2f7f6b8f0d6a5248af0f87bc31a86f4c72be65c02a4fe4d587fb1bf868e9df0ef50d41d76beb5abdd5ca923f87cc217fafe15bd33dc5f7c4cf8a1aa224816df4eb6d26c98a9024cc6d2391ff00027c6471c575df0f3c1e3c1de0bd1f4d5000b1b7553c60ee3f313f89af3954d0f96953d4d2913cb18ebeff0095793feda566dad7c159b4dc8f25a75bfb87182cb1c07781cff79b68fad7b049185db9e42f3f5ae6fe21780a2f1edb59d8cdc5aadca4b7391feb510ef119f6240c8f6a952b19f2ea70ff00b27fc0987e107c2bb58e4855754d6986a7a833801c3c986da7e8081debd51c2805476e3915238111ee3774c761dbfa7f9151f94cd22af77c63f1abbdc55257d11f367edc7af2def8cbc39a2ab73650bddc83d19f2a323e9cd715fb2b781fc33f1e3c2ff10341f146956faa68d7b7b084695b6b4690e41742082bf303c8acbfdadfe245bb7c4af1c6bccfbadb43b630c7b4f04c6847eac7a7b5798fecfdf1aa3bbf02c737876fa4b76bab436b7e0fde123125c9f739273dc57a34684bd9f3a392a4e3cdcacd39fe0c7c39f873e2dbeff842b43682dede56896f2eae0dc4d360f504fdd1d3802a978e7c6b6df0fbc17a8eb970cabf63426252d8f3243c28fccff3ad4b5205b88a3dcb80705b8f7af98ff6bbf8c96de30d4e1f0ee9b379963a6b96b975fbb34c38fc40fea7dabbb094ea549da471626a46941b4791eb9acdc6b9abdc5f5e48d2dddd48d2ca49ee7a83fcbe83f2a34e77de7269b5f4b18a4ac8f97949c9dd8514514c90a28a2800a28a2800a28a2800a28a2800a0f4a28a00639c9ff5817da8a8ae57127e145066e489a1ff0054bf4a75362188d7e94ea0d028a28a0028a28a0028a28a0028a28a0028a28a0028a28a0029c91f980fb7ad36a48db09ce0f3d0f4ff0027fc39a0a8efa8df298fd38e6ae687e21d47c2f7ab75a6de4f633a8c878db693fe38ff001aaec72dc9ddcfa8ebd3e9d3bf3413c9fbd8ebcf7247f51d79fcea5d9ab32e3eebbc59d46b5f187c51e38863d3758d7efe6b39992364771b146ee7207bfafd6bf433fe0959e2ebef0de93abf827529f371e1e9f7420b7fac85f9561fa7f9c57e6248731372dc723eb5f7afecf9f10e3f02fc56f01f8a1b6ac7e26d262d3aef71eaeab9527b67e523fc2bc8cd29c553b247bf93d69d4a8dc9ec7e9969d71e6c6a79f987ebfe455ecefc7fb591d7afe3f97d47d39c3f0b6a2ba9e9504f1e0ac8a194f4ebcd6ec6bb9547e78edcff004e71e95f1753467d4c7b15b56d061f18787f53d126c04d66ce5b2271c8322103af7c9079e87f0ae5fe05eb936bdf0abc3d7170dbee3ec22d6e0639f360263618faa9e3fc9ecacdfecd7714cbf7a39013f9ff00faff0013f85707f0753fb2755f1a68eb1ac31e8be2ab9489067fd54ca93af5ff007cff0091508bbe8776cbbb39f6cfd7f973fe1f4a8a5d22de7b88277855ae2d51e38a4eea1f1b87e83f2a9947cabd718007b7b8fe5fe346fc8faff9fcfb7a7f2a2f6d03ccf3df8d5027833c61e13f1c056558671a06ac546775ace71139e47dc976fae031eb5bde37f042fc46f879ac787e5c7da2ee0716d21e3cb9d466361cf0738fcfb62ae7c48f0db78c3e1af8974b8d8b4f79a74c60c1fbb2c6a5e33f8328aa9f0c7c5fff00095782f41d76305db50b082f0b71b836df9ff97f2aaa6e49dd154eea4a4ba1f3f786f51935af0f5b4f3285b841e4dcaffcf3993e5914fd181ff3c569fde42defdbfcff009f7efe65f183c5dff0cf5fb6c7893c337d349fd8be2c64d7f4bdcd958ccf9f3117e9229e31dfdebd1a0979560df29ee0f515f51869de08fd3729c6aad4bcd165460fe3dfb7f9e3fcf34edd95dbf873dbeb4c0eb8fe1e98e4f14be62e7ef76fef5751eca22910a0dd9fc09ff3eff99a6e71dfa7f9f5f61fe7156197d7b1c9f6ff003f95412615f1efebd2a5a264ac4551dddf47a5d94d7529db15ba191bdf1d87b9a5b9ba8ecade49a6916286252ceec70140ef5e29e2cf8b49f1b3e31f863c0fa3976d26ff00538d2f274e3cf44cb363fd9c29e7bd6727647978ec642853bc8fab3f669f87ada47863edb750b0d5bc4d37db2e0b1c3a23604687d368c1c7f3ab7e0fbe93c79f14bc55af2c6a74db191343d25b706f33cacf9f271c72e71ff01abbe38f1e2fc2af847e22f11471fef34db168b4f83a6e9dff0077047f8b15ff00f552fc18f003fc3af86de1fd164647b9d3ec95af24c7335cc99791cfb9624d7cee23de9ea7e638cacead6736cebcc6a6168dbe657fbd9fe2fad1249e5aff009f4a75473f2bfee9e6b04714b61ce32739f41c76ac5d2bc5ebab78c75ad2e38dbfe24d2450cb2e7e56775dc40fa0c56d599f36ea18c9fbce01f7f5ff003fe4f07f05545ce8bad6a876b49adebf7d76589ce156668947d02c6053eb6279958edbefdc469b725db68e3afd3f2acff146b51e87e1ad6358936ac3a642f2649c7214e3fc29dafeab71a4e8377796d6cd7d73671b4a902fde948e703b67d2bc2fe377c5ad4fc5df043c4577fd83aa78774d1025aa0bc7024ba9a471d140ed83f9d74538a7a33093ea8f86ff006c2f1ccba6fc1774695bed9e28d43749ea53e676cfe6bcff008d7cdfe08f897ac7c37bf926d1ee840b37de8ca0647ea00c7e7c8eff00afa47edbfae4977e3eb1d2232df67d0ed11241d9657e48e9e9ebff00ebf11afb2c0d18aa0933e5b1d889aaeec7a47893f6a9f187887477b06be821824c891a081637907a6e1c81f4c7e15e732cad34acedcb312c4fa9a6d15dd1a718fc28f3aa569cfe2770a28a2a8cc28a28a0028a28a0028a28a0028a28a0028a28a002863b4668a47fb8df4a00ad75265c7d28a73c60e323b51407b16c9a1ff54bf414ea6c4731afd29d40051451400514514005145140051451400514514005145140051451400e8ce1c7f3f4a97a73e9dfd3bf1fcc74ee39a8a33871fcfd2a5e87fdd3827d3e9fcc74ee39a4691d863a304fe1dbd7fc3f3fe95f577c2f91bc5bfb31e8f70bbdae347c5ca95c6e56824c9c7d5735f29bfcd0febc0e9ebec3ff00d42be9efd8a3575bdf8592d8c8a4adbea0f0c8b9fbc92203d3df07af15c19845ba773d3cae56abf23f483f640f888be31f86f6c3cdcc9627cb27fd86f990fe58af6d84b2d9a49c9fdef96327db3fe7d6be17fd83fc72fe14f1dc9a0cd295594bd812dc65a325e33f8af1f87d31f7069975bfc3fbb006dbfe707a028315f175e1ef6a7d853a89c6e8b2d26f1f2e59b19193dfa8ff001fcbb038e2f4c12e93fb4078bed58ab41e22b0b2d6edbe5eaf1af9137fe82a4fd7f3ec262d6e595d48650b9cf7241ffeb7d79f535c4fc6dbd5f0addf843c5ccfb63d1b521a65f939c7d92e884c9e3242bed6fccf15c691bad4ef0fc8f9fe1fe1e33b875ff3f8d398e59874cfb75edcff009e7b557b31c346db709c027fbb9273f8f1522b6d6c1dddcfd38ff3f99ee714edd0398b5a5c8a356b666dbb5db6907ba9e0fe9c7d2bcc3f6788974bf86b0e92db964f0dea57fa3b2b1e9e54efb73edb0a91ed5e8f23f96cac47dd39fa7393fe7db35e5be11f108d13f695f8a1e1778e38e39a5b2f12588527e78e681526c7a7ef17271d734e31771dcf15ff0082ad7c201e28d3fc09e2cb542b7da7c371a579ebf781244b1a93cffb607bf5af12f833fb5d9d1b465b1d7ede69bece3caf323c192261d430ff000afb3ff6cdd064f16fec95e2e6b5b792eafbc3e22d6ed154f25a160481f5427f3c579aff00c1347f650f85ff00b5f7ecfd71aa78b344336a1ad6a573326a5673b437968bb99405e48e303ef29fcb8af7b2cbcfdc3ae9e6cb0305513d7a9c8e97fb49f82f5303fe27096ec4671346531ed9ad28be367842587cc5f1169bb47ac98356fc49ff0004914f07fedf1a6fc3b9b56d52f7c0faa68727886cef76aa5dcd0a38468cb05dbb9588078ef5b9fb53ff00c1137fe14ffc12f1378fbc1de30bcd6ed7c3b08d425d2751b348e64b718df8915b0fb41ce4aaf07a57a1ece6af75b6e7a71e37a7eea6d6bb1c75f7ed11e0eb28f9d7eda5dbda3cbff2ae7bc43fb60784f49b66fb18bed466c70ab1f96a7a776ff035affb10ff00c12aee3f6a7f87763e2bd67c4b73e1fd36fae25482daded16595d636da58b960141e46706a1ff82a8ffc13e7c3ff00b14c3e00bef07de6b1aa5af8bad6f45c45aa4c8c629adca67698d07044830083d3eb4acdc39f5b0ea7185ea2a37f799e03f14fe3d6b1f139c2cee2d2c5385b68ce17fe05eb5b5ff04f69e1f15fed3f71790ab4d0f86aca4cbe303cc7f978fa0ce7e9f5afb4bf631ff82627c39d07e0be83e38f8a9a4bdf5f47026a772b35fba5ac7c075431e003818eb9ae07f64af07786b51f8abf15bc55e1bd36cec749d77c4d27f64c76d1048d2d40217681db3cfe359e2af1c3f3c9597e67cee2b38fad621d2bddadcf45f8cf62be32f10fc39f0590a61bed54f88f525247fc7a592e501eff0034ec9f5c1f4af4db295a65691b6ee95cb67a71db15c2e8969fdb7fb45f8cf5465678f41d2ec3c356ecd82119835ccfb7bf3e6460ff00bb5e811a62350474001af99949b7a12e49e887039155f7830dc673f79546454ec7627d07ad646a1e33d1f4ad384d73a9e9f6f0e93334da8079d5644500151b49c927b7f8d5d28dcc2a32ddeeb30787b43d4352b97db1697693df4a49c6d11a337f4ae5be075b1b6f845e17fdd792d2e9f1dd329727065fde1273fef5617ed0dae4be29fd9c752d3f4bc1bbf1c98744b357f91b6dc4803b63afcb1863f857a169d68ba6cab0c6cbe4daa476a80740a802e07e23f4a1a571c6378dc91dbd3e5f6cd783fedcde268edb46f0ce8ecdb52e2e9f50b80c7e5f2e21c13f89af79ba258ab28c2b0cd7c49ff0545f1ac9a4eafa9a5bbe6e63d32df49b650c47ef6e24f988c743b73f957461d5e6918d48daf73e1cf8f77d26a3a4daea574a166f156a175a98c8c130ab7971fe833fe707c9e4186ea0e79e2bd67f6c081741f8a36ba0216f2fc39a45b58b67a072a1db8e8396cf1fd335e4d236e6e3a67d2bedf0b1b5347c6e3a49d46368a28ae938c28a28a0028a28a0028a28a0028a28a0028a28a0028a28a00291d77ae2968a00ab302243453aebfd67e1450632dc9a2ff54bf414ea6c3fea97e829d41b0514514005145140051451400514514005145140051451400539519fa0a6d4917dc39ff0fccff2fa74a071d46a02a7f03ce7d45484e093e9ce7d067b7e6083c77a1ce073fc391c0c63fce7f0e78a1bf0ebe9f28ff24e703ae7b5496b408b72920e781c73f77ffd5cff009e6be82fd87f5712e97e20b1f9731cd0ce17d07238fc6be7d2493f4ec7b7a67e878e7b1af64fd8aef043e3cd5a13b8fdaac4b839feebaf5fcfafd6b9718af459db97cad591f482ebcfe04f8a1a7ead6efb7edc17e63dae2204afe6b91ffd7cd7df5a37c5ed26dbc176779797915958eb5246f1dc4cdb2289f673b9bb0f7e9fd3e01f1b68abe26f0f47642e3c89a49d5ed5c2e7f7a012a3f1c62bd93f61bfdab34bd7b456f0aebcabf68b798c4f0dca8611c99ee1bb67a7a7ad7c8d5a6e51e647d4d196bca7d63e1af89569e3bf126b5fd9f776ba8e9d62f0dbc37709dd1ce7cb01b0dd0f3c71ff00d7ad7d7741b7f1b785356d0ef0e6df5ab592d5c7f1062a4ab0fa30073d6a3d112d6cf4f8d2ce0b786df960912854c91e838f7ab91bef04fcaadbc11d9571cff2c9ff00f5d79b53b9e946e99ce7c1bbfd42ebe1f68bfdb092c7aa416e2d2e4c802f9b2c6761603df6823eb5d6ac8a09c37af3f4ff003fe78ae4fe2f25c5a7c34bcd42d64786e34531ea0157ab22302ca7ea3775ef9fa5741637d1df5ac334327991dc224b1b7f7830cff5fe759c65729e858999548cf6e781d3b71fe7ae3f0f99ff006b7f18bfc1efdac3c1be3007166da62d9ea58ff9696cd26d39ff0074ed3f4afa4d9770dbb72db4631fe3fe7f91af9c3f6f7d0a4bed53c2f79243bec65b39f4f989195e58301f5e335ad38fbda1329687d09e1bd42d6ee2d8de4dc59dd44c8c1be659a2707f9835f32fc15b2f117ec61fb465e787741d620b1d3f50b87bcd3ec2f97165a846ec5b62b63e56e48fafd6b4bf62bf8dada8dac9e0bd6597fb5b4351f619893fe976bd075e4b2f4fc2bdd3e227c37d0fe2c6831d9eb569f68fb3b6eb79d0ed9ad1872191ba83d3ebe9c56fed2ad097353dcc6508d68f2c96837e2b7eddb2787fe2cfc2ff00106b1e12f1469eda5c777a0ea9225a9b9b5586eb610cb2a672a1e307900e3d38af5af8bffb697c35bbfd9cfc5f676be2ff000ede5d788f40bfd360b76ba45949785d47c870c3923b75c74c5792f81746d53c25a7b595d5f8d42da3e2de43feb36740ae3a647ae2b51f4ab42eacd6565b939526d93233cfa57a34f3caabe249dcf26ae4b45d9c5b470bff0004dafdb5fc1be04fd983c0ba5eb335dc3a9c7a73bcd6f69672dc3cb29998b6ddab819c8eb8e82bcfff00e0a33e2cf1c7ed73f15fe1f78834fd3ffe117f877f0fd679b1afc82d5afa49245cfeec65bf800c11ce7e95ef1a88b8b1d376e956561f6c881118914468493df68cf61c578f788bf668f127c59d585d78c7c551bc31fdcb2b08cac310f41bba9e3afd7d689673374fd925a336fecd8aabedf767cabfb4a7c71f885fb65eab63e059bc4d7ba95bacea64b5d397ecf676b0a31c290bf7db81d7a601e2bec5fd95be09afc2af0669ba4e3126e532a8ce01adaf863f003c2bf08e161a3e976f1cd21dd24ee81a590fa938a87f68df8b4bf04fe126aba943b5b57ba85ad34c889c1695c6dc8e9f74735cb5b1d52b2e59743a68e1e14af2b6aca7fb3fea4be24d0fc41abaeedbad789f50b80e7ac91c4fe4a1fa6138af4443d7d8fa579afecc3a29f0e7c0ff000cd91dbfb9b2deedfdf77f9cb7e2589af4a8d704fe59ae1e5b6e6fcd763986e5ae175bfd9e7c27e22f17c9af6a1a62cd7ec518b3487612bd32bd0d772edb71f5c573be3fd766b1834bb3b529f6ad5aed2240d9e231f33b7e007e66857e80c8afbc1afab78df47bc98c234dd123692087ae6e1b0a1bf05ce3eb5bd0c6ac547f17527bfafe7d3f0cfbd34b6d1cec655e3a75e9fe1448ed186dadfec927bff9c11fe453eb72a36b11c6db0e0fddfbc476e2bf38ff00687f10afed05fb70dbe8b67b65b4d36f8dedd9ddc6e5f9635cfb019e3fc6bec8fdb0be3bd9fecfff0005f53d4ee2644b9b881e3823dd867254ff00fabf1af85ff630d2ef3ec7e36f881aa1dd79269b75aaef7196506364887e2cc08fa0af5b054f47525f2386b49e88f9cff6b9f165af8e7f68ff00196ab672adc5adc5fb470301fc118083f0e073ed5e6756ee999add5a462cf212ee7d4939c9fcbaff003aa95f5f46368247c7e3257aad8514515a9ca145145001451450014514500145145001451450014514500141a28a00af75feb3f0a2ac51410e17771146147d296914e547d29682c28a28a0028a28a0028a28a0028a28a0028a28a0028a28a0028a28a0028a555dcd8ff22944249edee7d3fcf5e281d98a1c6c55fc79e9dff9f1e9fd6bd37f646d41acfe35c3179842dd59cc8723927191fcb35e669190ebf5ea0f43fd7b74aeb7e026b3fd83f1a7c3b7195556b911139c001c63fa9158e215e9b474e1656a916cfb0bc5570f6de0dfb7c791369f34176bcfdcdb2a939fc0d72df1c7e195f1d70f8bbc2a5adfc456396b8813817d18e78f7c7e75da496035cd0ef2c47cdf6889e201b920f4fd314ff0aea5fda5e1bd3ef198f99242bbd8f50e3e56cfe20d7cafb4e495cfaa6ae8f47fd863fe0a2363e32b78b40f124e6cf508488f64b90c8c383dbfc8fc457dad63a9c57d6cb35bbac8adcab020823fc9afc98fda03f6789fc4b7abe21f0a62cfc416df34d0467ca6b9efb8631cf1fa57a7fec2bff0526bcf0ceb50f833e21f996b346e208aea51b70d9c6d719e2a711838d587b4a3bf546d471128be4a9f79fa4d6662d4dbecf71b4dbdd2982404e37ab2907f9ff9e6b82fd9df50ba8fe1adae977df2ea1e19bab8d0ee771dc7303b08dfd798f69f7ae8f45f135bead691dcdb48b2c7201223a7218119cd791f83bc71ff0008cfeda3f13fc3370eab0eb4b67ae58296c299042ab2851ee003c578becedf11e92ee7bd955087a771df8e0ff87f9e95cefc48f02dafc4cf05df68774ab8ba526090ff00cb2719da7d3f2ad8b5bf59615600952320f4cf4ff03fa7a54e572aadfc430dc7f9fa7d3f2a9d986e7e7c7c43f09ebbf0c3c60af6d3369fe25f0fb9304b8ff5ebfd54f5ff00f566bdfbf671fdb9f41f8b11dae97adcd0f87fc4d18f2a4b5b96d893bf0328c4631ed5e87fb427c0c8fe31f87bccb2558fc4564a7ecefb79940fe06f5cf3f4af823e25784747b8d664b4d4d64b3d66df3e62471319236ce0640e7fcfe5df87946aae492d4e3a9cd095e3d4fd33865fb644b22b798add0839cf7feb4edfb0e76f7e9e95f98da46a5e35f8630c6da17c42d734e863c98adcdec8d1e338c796c4afe9e95d0bfed6bf1a3422817c651ceacb950d650c8c323f8895f7fe54a5868deca452ac7e8b6ec52c4ad336d4058fa28cd7e775c7eda7f18becaca7c61a6edea5c69d12b7a609d9ebe9589e2dfda63e2578b90d8defc44d5312800c1a4b7945baff0012018ce7a16c7e7c11c25fa932c425b1f787c65fda57c23f02f4d90eada8c371ab1cac1a65b9f32e256e7a81f747b9af9534cd4fc4dfb5e7c5c86f356dd0a97dd0daaf3169b071d474dc71df9af25f0a7862c74bbd4692492f355b872cd2cae666dfeacdfcfe9eb5f717ecc7f0cecfc1fe0e49a29239f50bc5f32e655f9b1d70b903b7a52a918c2365b85394aa3d763d2fc2fa2c7a1e956f6b0afee6de311203e80607f2abec76fe7f423fcff9f6456f2411b5bdb9ff003fe7eb482612a31e9b4fad73735d9bcacf6122df248aa172738503d6b85d16effe135f8bdae6a4b233697e1945d2ac471b24b82333b8fa642f7fd38e87e24f8dadfe18fc3ad6b5e9994b6996dfba4276f9b3be163407d4b15ac8f853e188fc11f0ef4bd35a3ff488d1ae6f0ee2c5ee253bdc9279ce481f851d4708bea7565d517fdac01c76ff003fa7f2e7fe237c49d27e13f82afbc41aedd4367a5d8ae5e494e031ec07af6fcbdaa8fc5df8c7e1ff00811e099f5ef125da5bdbc6a7c9b70c3cebb7c1c222f726be12f8e9e3ff0010fed9be24b6bef132b693e11b221f4ed02391be7f479fb13c0aeaa1414a4b9b631ad3b5fb9e73f1c3e28788ff006f8f8c2da9ceada7f81b4b9b16d0bfdd9c291db8c920fd39ea6bd87c4da7c1f0c7f62bf115dabc769378a1dac6dc07da4db5b217600fe03f3fcb3b4bd02345b5d3ed2de38d66916148e25da141207415df7edffa5af85ff669d6b4c8e36687c17e16b7f3176ee4fb4ea17714639e3e6088c47fbd9af4255f9a71a70d8e4847dd94d9f9897b26f863c74da073cff9edd2aad58ba1b5f6b6dc2f192793dbf98cfd4d57afae86c7c6d6779b61451455190514514005145140051451400514514005145140051451400514523b6c5cd002d150fda18f614503e564c3a5140e945020a28a2800a28a2800a28a2800a28a2800a28a2800a28a2800a28a2801c870e2a4f3549e4f18fcbd38ef8f7ed50d1414a5626278ec413cfa103d3e831e879c558d12f5b4cf11e9d75bb06daea39738c9e181cd54493e75fc39ce0fe7dbff00ad4b306f2cedfe1c609e3b647d3bf7a992d2c691959a67e8068d72bbc491f2acde7211d086e7b7d7fce2aa7862e7fb0b54d42c70c56c7524b88d4af0d0cac0fd319c8fff005d50f85fac8d63c0da35c0f98cd6109ce30385db8fcc63f0ab9e233fd95afd8df0188efa36b19dbbee077c7faf1f8d7c6d78fbee27d7d396899f537ed47f0a2d6ebc0365e2cd36cd61bdb011a5e2c0a155e27030c71e95f1cfc6afd9f74bf8b3a7cd3246965ad46a5a1ba45c79c40e038f4fe59fc6bf453e17dd5afc4bf85b671dd2eeb6d634d582507b7cb827f035f167c44f0d6a1e05d66facdb72dc68b23472c6c7fd6c633b4827ae4571e1ebce9d4b2675d6a7194533ceff0066bfdbebc5bfb246bf6be13f8816925e787e3fdda5d0cb49020e8ca71f3a8f4afa13f689f1ed9f88fc7de12f8a1e11d42df5246b64911a23feb021daf137fbd1ff009cd78d6bda2687f173c331dbea16f1de4320f9491fbc80ff00b2dd4115e21a9f847c65fb2b6af1ea1a4dddc6b1e165937b41b8b220c7cc193a29f71d7dabd7f674abefa48e38d79d256dd7e47e9ffec7dfb41c1f1dbe11daea9b963b886e25b49e363f3028d804f7e460ff008d7b34378d239dbdfa0febfccff939fcc5ff008268fc7eb2b0f8fdad7876da56874df164726a50c1237fc7bdc0e5907e47815fa53a26a3f6cb68dbe5dd80d962704735e363b093a5535d8efc2d6f6b0e64797fc78f8eba825e5e785fc137220d46d543eadac6729a5c7fdd5e305cf4fc6bc93c1df03a6d4fc2faa5c5bac967612307b9d4a583cebfd43e62cdb09e402c7b6073d2bea0d43c03a2eada5ddd8dc69d6ab0ea131b8ba58d769b871fde23af619ad9b6b4b5d36cee21b78e18e36408b0000288c1e4e3b76ae5a729b6adfd686f2b2573e4c5d3a2d1f2b1d9db69b6f1feea2b710896eae383f79f048cf1c0a897e0ff008cfe216a96f1e9be19b3b4855f69bcd42348d211d9953ab9e73fd7a57d4b0e81a54f7915e4765666641b51d501c7b8ff00eb56916dbc67ef1ddcf527d7fcfb54c79a2d3bec92fb83dd773e611fb01dd5b6916f6736b49ab7daa5f3af165cc310624e42a8248518f5f4e95b56dfb1aadb6a2b670db59dbe9f628bcc6ea8976f8c8f9064920f7627e95f4286e2919b73f3f78f7a1f35ef727963d8f996fbf652f1d6af3dd476771e1af09dbc39f2ee2ded96faeee149fba0be1573ea318ebef5b1e1dfd9dbc69a6e9d6b38d72e20be84859a7b8bf60f2a7381b630403f4381ef5f412be403ebeb5cff008fbe2c681f0e748f3b54d52d2de650d2c76a58b4f7057a0451d7ff00af5718b93dcce56486f84b40d4743d3161d42f21bc917fbbbb23f16393f8d6c47bbeeb15519dce4f71d7ad66f83fc4173e26f0be9f7f776eb6f3df5baced1608299e40c7f9fe9591f19bc54de0ff0085fad5d5bbc297d70a9a75987fba679d846bf96e278ec334d4351abee8f22fda0be26afc4af1afc3bf05d9ab2dbddde8f106a47783ba28a4658837d5813cfa5757fb4a7ed3da17ecb3e071a96adb2fb5ed518ff67e931b7ef6e1ba0623b2f4ebe9eb5f296b1fb51e97f0a3e2aeb5e296b75d5f5248ff00b23c39a6a1dc592102247603a2960cc7a75ae2346d1b5cf88fe34b9f1a78dae1b52f115db1b8084930e9d1e3eeaa9fbb8f5ed5e953c2b6d39a319564aea3b9a3ac6a9e22f8e9e326f16f8ea6fb56a130df67a601fe8fa7af61b7a645744b1847fd7fcfe75c9f877c53278bbc4370d6de5ff66d94a115d7fe5a36318fd2ba8b865b6899ba9e00c9ff003fe4555493b9cd29367a37ecafe06ff84cbe2b457d332ad968c9e748c412ac41cfe801ac5ff828278806a5fb0a78cbc4be63ff00c5c2f16d8c50060466d2d8b8882f5e3e4ddff023e95de6877373f0abe1a69fe15b28c0f11f8e2d5119d465e0172e5771ee02c6ae467a1c579fff00c163d21f057eca7f0efc3b6a76dbaebad0c69fec416eab9fcdbf9d6586f7b1318aee744ed1c349bec7e6cdeafccdb99baf7edf9fe3fe48aa756646f357b0c8c9cfa67d7fcf3f90ae4607bd7dcc763e16a6aee2514515466145145001451450014514500145145001451450014514500151dc02547a77a929b27fab6fa500539325a8a7b75a283394b52dafdd1450bc28a28340a28a2800a28a2800a28a2800a28a2800a28a2800a28a2800a28a2800a28a28000769c8a3767af3c6067b5145007d81fb306aeba97c1fd0875fb3a3c2c0ff00b271fd7f5fc2bd03c47a7b6b3a0dc411b6d98624898754914e54fe7fcebc7ff63bbf67f866b163e58efa403e8464feb5ed0d298a74c6dfbe3a8ce724ff00f5ff003fcfe531d14aa3f53ebb0b26e9c59f45fec25f1257c4df0e7fb3de4dd3d9312109f9b6f523f03e94cfdb77e1aac8967e2eb68832cca2cb510a39efb58ff2fcbeb5f38fc22f11df7c3ff8d3a4dd69f70d1edd6445247fc12a4cbf3291e809c8f715f76ebda75bf8d3c0fabe977d1f996f756d20704f43b49047d2bc8ad1e49291e95397345a3f3a3c4f17fc2b6d5edaeecdbfd0ef65db2c1db3d723d38ae9f45f10d8f8af4d69ada449ade4cc6c8e3827b820fd718aafe3fd2239bc39776927ef3c97288ffc4a54901bebc5797f85b589bc356eb7f6fc7992f97245fc0fd39f635e851f7a175b9e6d49f2cec5ff00107c1e6f84bf14349f881e145584e9172b71796017e564ddf394f6c13c57e957c16f897a5fc47f03d86afa4dd2dd58dea8642bcede79523d8f6af88ecef9a78964da3f7881883df38e3f5fd2bb4fd97bc6b7bf0d7e2847a3d8b06d1f5c76692d1beec2e3f890f6ce7a628adcd563793d51d5849283b47667dc65f0db97e63f5ff3ff00d7fe781e3bf869a6fc4492d64bc7d42de6b70f186b6ba68b723632a76f51d3f3ad0d2eedae2d159bef7a8fcead4ac4a2ff00b5fe26bc3b34d9df262691a55be8b610dadba98e0b75088a58b600ff0023fcf5bbbb2bbbbf6fad67c0d85e3d6ace3119ff006495faf152ae1cc99299ff00fadfe7fcff003a6bdc6d3fd3fcff009fc8d438fe2ff6727dfb5364e246f638a350e626371b931ffeb354eff41d3f52bc86e6e6cacee2e2dc622924895990679c1238cfb74cd4a9f7d7fda38fcf8a64fc37be067df8ff00ebd5c6fd0718f36e492c839da157a9181822be5bff0082947ed007e1baf857c2fa546d77e22bb5bad516dd4ffa99767950c8fe98decdc9ed5ea5fb53fc7bbefd9fbe165feb5a7d8db5f5f26238bcf621636638dd81d719cd7c536bae5d7c4bd6dbc57ad49f6cd735845f36761fead7b2a8eca3d2bba8514ed51ea8e5ad269f2dcc2f829fb3fea13788eddae986b1e27bf0912c8106db507938edc13927dfe95ea7fb40df59fc23f0edbf80f4311df6bdab1c6ab7e0fddee635f403bd7ac7c33d161f863f09e6d5ec155f56d4e6107da64196854ff747f9eb5e13aac42ffc6daa5f4b969e39bc8462725413c9cfa9cf35b7d61d4a974f63374d4216ee54f0a7872dfc33a45bd9dac6ab1c030c7182edce58ff009efed5e87fb3dfc2d93e2c7c4fb5826566d3ecdc3ce71f2f07207e9fe457172a94870876fcc0671ef8afa5bc0fa6afc1efd9cf53bfd28e2fcd8bca2761f307705777e19cd4622a7236d9587a5cd2b147e14e9abf143f687f18f8f372be93a65e0d0345007cb88102b483d464b7e75e09ff0005c9d4fecde10f84ba70606469753bb273cf26141fcbff00d79afaefe0ef82ed7c07f0ab44d3ecf718ed6d77b3b01ba691c6e776f724935f08ff00c16d3c412eabf14fc0d62caa91699a14cc9b7f88c921278fcbf2a795c94f1511e611e5a0ec7c425b64431f2b63771f903fa9fcfaf4150939fc3a54924de676ee4fe605463af35f768f8493ec14539e4de07b53682407ff00aa8a28a0028a28a0028a28a0028a28a0028a28a0028a28a00283f30a29307fc8a00824401cd14b267cc6a28348c55b63ffd9, 'transient');

-- --------------------------------------------------------

--
-- Table structure for table `user_account`
--

CREATE TABLE `user_account` (
  `acc_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `official_ID` int(11) UNSIGNED DEFAULT NULL,
  `position_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'role of each user',
  `acc_username` varchar(50) CHARACTER SET utf8 DEFAULT NULL COMMENT 'unique username',
  `acc_password` varchar(255) CHARACTER SET utf8 DEFAULT NULL COMMENT 'password of your acc',
  `status_ID` int(11) UNSIGNED DEFAULT NULL COMMENT 'foreign key of status id for acc_status',
  `acc_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'account created',
  `device_Id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_account`
--



-- --------------------------------------------------------

--
-- Table structure for table `user_status`
--

CREATE TABLE `user_status` (
  `status_ID` int(11) UNSIGNED NOT NULL COMMENT 'Primary Key',
  `status_Name` varchar(7) DEFAULT NULL COMMENT 'User Status Detail'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_status`
--

INSERT INTO `user_status` (`status_ID`, `status_Name`) VALUES
(1, 'Enable'),
(2, 'Disable');

-- --------------------------------------------------------

--
-- Table structure for table `youth_investment`
--

CREATE TABLE `youth_investment` (
  `youth_id` int(11) NOT NULL,
  `issues` varchar(200) NOT NULL,
  `programs` varchar(200) NOT NULL,
  `result` varchar(200) NOT NULL,
  `amount` int(11) NOT NULL,
  `source` varchar(200) NOT NULL,
  `start` date NOT NULL,
  `end` date NOT NULL,
  `status` varchar(200) NOT NULL,
  `year` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `youth_investment`
--



--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `announce`
--
ALTER TABLE `announce`
  ADD PRIMARY KEY (`announceId`);

--
-- Indexes for table `annual_project`
--
ALTER TABLE `annual_project`
  ADD PRIMARY KEY (`project_id`);

--
-- Indexes for table `anouncement_raw`
--
ALTER TABLE `anouncement_raw`
  ADD PRIMARY KEY (`ann_ID`),
  ADD KEY `receiver_ID` (`receiver_ID`);

--
-- Indexes for table `blotter_complain_defendant`
--
ALTER TABLE `blotter_complain_defendant`
  ADD PRIMARY KEY (`cdef_ID`),
  ADD KEY `complainantType_ID` (`complainantType_ID`),
  ADD KEY `blotter_ID` (`blotter_ID`);

--
-- Indexes for table `blotter_incident_witnesses`
--
ALTER TABLE `blotter_incident_witnesses`
  ADD PRIMARY KEY (`witness_ID`),
  ADD KEY `blotter_ID` (`blotter_ID`),
  ADD KEY `complainantType_ID` (`complainantType_ID`);

--
-- Indexes for table `brgy_official_detail`
--
ALTER TABLE `brgy_official_detail`
  ADD PRIMARY KEY (`official_ID`),
  ADD KEY `res_ID` (`res_ID`),
  ADD KEY `commitee_assignID` (`commitee_assignID`);

--
-- Indexes for table `brgy_official_position`
--
ALTER TABLE `brgy_official_position`
  ADD UNIQUE KEY `UK_brgy_official_position_posi` (`position_ID`),
  ADD KEY `official_ID` (`official_ID`),
  ADD KEY `position_ID` (`position_ID`),
  ADD KEY `res_ID` (`res_ID`),
  ADD KEY `res_ID_2` (`res_ID`);

--
-- Indexes for table `device_setting`
--
ALTER TABLE `device_setting`
  ADD PRIMARY KEY (`device_ID`);

--
-- Indexes for table `finance_clearance_list`
--
ALTER TABLE `finance_clearance_list`
  ADD PRIMARY KEY (`clearance_id`),
  ADD UNIQUE KEY `clearance_form` (`clearance_form`);

--
-- Indexes for table `finance_clearance_set`
--
ALTER TABLE `finance_clearance_set`
  ADD PRIMARY KEY (`purpose_id`),
  ADD KEY `clearance_id` (`clearance_id`);

--
-- Indexes for table `finance_collection`
--
ALTER TABLE `finance_collection`
  ADD PRIMARY KEY (`collection_id`);

--
-- Indexes for table `finance_disbursement`
--
ALTER TABLE `finance_disbursement`
  ADD PRIMARY KEY (`disbursement_id`);

--
-- Indexes for table `finance_fundoperation_income`
--
ALTER TABLE `finance_fundoperation_income`
  ADD PRIMARY KEY (`income_id`);

--
-- Indexes for table `finance_fundoperation_incomeset`
--
ALTER TABLE `finance_fundoperation_incomeset`
  ADD PRIMARY KEY (`income_setid`),
  ADD KEY `income_id` (`income_id`);

--
-- Indexes for table `finance_fundoperation_mooe`
--
ALTER TABLE `finance_fundoperation_mooe`
  ADD PRIMARY KEY (`mooe_id`),
  ADD UNIQUE KEY `mooe_code` (`mooe_code`);

--
-- Indexes for table `finance_fundoperation_mooeset`
--
ALTER TABLE `finance_fundoperation_mooeset`
  ADD PRIMARY KEY (`mooe_setid`),
  ADD KEY `mooe_id` (`mooe_id`);

--
-- Indexes for table `finance_fundoperation_noe`
--
ALTER TABLE `finance_fundoperation_noe`
  ADD PRIMARY KEY (`noe_id`),
  ADD UNIQUE KEY `noe_code` (`noe_code`);

--
-- Indexes for table `finance_fundoperation_noeset`
--
ALTER TABLE `finance_fundoperation_noeset`
  ADD PRIMARY KEY (`noe_setid`),
  ADD KEY `noe_id` (`noe_id`);

--
-- Indexes for table `finance_fundoperation_ps`
--
ALTER TABLE `finance_fundoperation_ps`
  ADD PRIMARY KEY (`service_id`),
  ADD UNIQUE KEY `service_code` (`service_code`);

--
-- Indexes for table `finance_fundoperation_psset`
--
ALTER TABLE `finance_fundoperation_psset`
  ADD PRIMARY KEY (`service_setid`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `service_id_2` (`service_id`);

--
-- Indexes for table `form_release`
--
ALTER TABLE `form_release`
  ADD PRIMARY KEY (`release_ID`),
  ADD KEY `form_ID` (`form_ID`);

--
-- Indexes for table `form_request`
--
ALTER TABLE `form_request`
  ADD PRIMARY KEY (`res_ID`),
  ADD UNIQUE KEY `UK_form_request_purpose_ID` (`purpose_ID`);

--
-- Indexes for table `inventory_drugs`
--
ALTER TABLE `inventory_drugs`
  ADD PRIMARY KEY (`drug_ID`),
  ADD KEY `unit_ID` (`unit_ID`);

--
-- Indexes for table `inventory_drugs_release`
--
ALTER TABLE `inventory_drugs_release`
  ADD PRIMARY KEY (`drgrelease_ID`),
  ADD KEY `res_ID` (`res_ID`),
  ADD KEY `drug_ID` (`drug_ID`);

--
-- Indexes for table `log_resident_sms_send`
--
ALTER TABLE `log_resident_sms_send`
  ADD PRIMARY KEY (`send_id`),
  ADD KEY `status_ID` (`receiver_ID`),
  ADD KEY `ann_ID` (`ann_ID`),
  ADD KEY `contact_ID` (`contact_ID`);

--
-- Indexes for table `log_visit`
--
ALTER TABLE `log_visit`
  ADD PRIMARY KEY (`visit_ID`),
  ADD KEY `suffix_ID` (`suffix_ID`),
  ADD KEY `purpose_ID` (`purpose_ID`);

--
-- Indexes for table `ms_blotter_type`
--
ALTER TABLE `ms_blotter_type`
  ADD PRIMARY KEY (`blotterType_id`);

--
-- Indexes for table `ms_incident`
--
ALTER TABLE `ms_incident`
  ADD PRIMARY KEY (`incident_id`);

--
-- Indexes for table `ms_incident_offender`
--
ALTER TABLE `ms_incident_offender`
  ADD PRIMARY KEY (`offender_id`);

--
-- Indexes for table `ms_reporting_person`
--
ALTER TABLE `ms_reporting_person`
  ADD PRIMARY KEY (`person_id`);

--
-- Indexes for table `names`
--
ALTER TABLE `names`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ref_address`
--
ALTER TABLE `ref_address`
  ADD PRIMARY KEY (`addressType_ID`);

--
-- Indexes for table `ref_blotter`
--
ALTER TABLE `ref_blotter`
  ADD PRIMARY KEY (`blotterType_ID`);

--
-- Indexes for table `ref_blotter_status`
--
ALTER TABLE `ref_blotter_status`
  ADD PRIMARY KEY (`bStat_ID`);

--
-- Indexes for table `ref_brgy`
--
ALTER TABLE `ref_brgy`
  ADD PRIMARY KEY (`brgy_ID`);

--
-- Indexes for table `ref_brgy_info`
--
ALTER TABLE `ref_brgy_info`
  ADD PRIMARY KEY (`brgyInfo_ID`);

--
-- Indexes for table `ref_citymun`
--
ALTER TABLE `ref_citymun`
  ADD PRIMARY KEY (`citymun_ID`);

--
-- Indexes for table `ref_complainant`
--
ALTER TABLE `ref_complainant`
  ADD PRIMARY KEY (`complainantType_ID`);

--
-- Indexes for table `ref_contact`
--
ALTER TABLE `ref_contact`
  ADD PRIMARY KEY (`contactType_ID`);

--
-- Indexes for table `ref_country`
--
ALTER TABLE `ref_country`
  ADD PRIMARY KEY (`country_ID`),
  ADD UNIQUE KEY `country_iso` (`country_iso`),
  ADD UNIQUE KEY `country_numcode` (`country_numcode`);

--
-- Indexes for table `ref_discount`
--
ALTER TABLE `ref_discount`
  ADD PRIMARY KEY (`discount_ID`);

--
-- Indexes for table `ref_dispute`
--
ALTER TABLE `ref_dispute`
  ADD PRIMARY KEY (`desputeType_ID`),
  ADD UNIQUE KEY `desputeType_Name` (`desputeType_Name`);

--
-- Indexes for table `ref_forms`
--
ALTER TABLE `ref_forms`
  ADD PRIMARY KEY (`form_ID`);

--
-- Indexes for table `ref_gender`
--
ALTER TABLE `ref_gender`
  ADD PRIMARY KEY (`gender_ID`);

--
-- Indexes for table `ref_logo`
--
ALTER TABLE `ref_logo`
  ADD PRIMARY KEY (`logo_ID`),
  ADD KEY `brgyInfo_ID` (`brgyInfo_ID`);

--
-- Indexes for table `ref_log_action`
--
ALTER TABLE `ref_log_action`
  ADD PRIMARY KEY (`action_ID`),
  ADD UNIQUE KEY `action_Name` (`action_Name`);

--
-- Indexes for table `ref_manilabay`
--
ALTER TABLE `ref_manilabay`
  ADD PRIMARY KEY (`mb_ID`);

--
-- Indexes for table `ref_marital_status`
--
ALTER TABLE `ref_marital_status`
  ADD PRIMARY KEY (`marital_ID`);

--
-- Indexes for table `ref_network`
--
ALTER TABLE `ref_network`
  ADD PRIMARY KEY (`network_ID`),
  ADD UNIQUE KEY `network_Name` (`network_Name`);

--
-- Indexes for table `ref_occupant`
--
ALTER TABLE `ref_occupant`
  ADD PRIMARY KEY (`occupant_ID`);

--
-- Indexes for table `ref_occupation`
--
ALTER TABLE `ref_occupation`
  ADD PRIMARY KEY (`occupation_ID`),
  ADD UNIQUE KEY `occupation_Name` (`occupation_Name`);

--
-- Indexes for table `ref_occupation_status`
--
ALTER TABLE `ref_occupation_status`
  ADD PRIMARY KEY (`occuStat_ID`),
  ADD UNIQUE KEY `occuStat_Name` (`occuStat_Name`);

--
-- Indexes for table `ref_position`
--
ALTER TABLE `ref_position`
  ADD PRIMARY KEY (`position_ID`),
  ADD UNIQUE KEY `position_Name` (`position_Name`);

--
-- Indexes for table `ref_province`
--
ALTER TABLE `ref_province`
  ADD PRIMARY KEY (`province_ID`);

--
-- Indexes for table `ref_purok`
--
ALTER TABLE `ref_purok`
  ADD PRIMARY KEY (`purok_ID`);

--
-- Indexes for table `ref_purpose`
--
ALTER TABLE `ref_purpose`
  ADD PRIMARY KEY (`purpose_ID`);

--
-- Indexes for table `ref_receiver`
--
ALTER TABLE `ref_receiver`
  ADD PRIMARY KEY (`receiver_ID`),
  ADD UNIQUE KEY `status_Name` (`receiver_Name`);

--
-- Indexes for table `ref_region`
--
ALTER TABLE `ref_region`
  ADD PRIMARY KEY (`region_ID`),
  ADD UNIQUE KEY `region_Code` (`region_Code`);

--
-- Indexes for table `ref_relation`
--
ALTER TABLE `ref_relation`
  ADD PRIMARY KEY (`relType_ID`),
  ADD UNIQUE KEY `relType_Name` (`relType_Name`);

--
-- Indexes for table `ref_religion`
--
ALTER TABLE `ref_religion`
  ADD PRIMARY KEY (`religion_ID`);

--
-- Indexes for table `ref_report`
--
ALTER TABLE `ref_report`
  ADD PRIMARY KEY (`report_ID`);

--
-- Indexes for table `ref_school_level`
--
ALTER TABLE `ref_school_level`
  ADD PRIMARY KEY (`slvl_ID`);

--
-- Indexes for table `ref_suffixname`
--
ALTER TABLE `ref_suffixname`
  ADD PRIMARY KEY (`suffix_ID`);

--
-- Indexes for table `ref_unit`
--
ALTER TABLE `ref_unit`
  ADD PRIMARY KEY (`unit_ID`);

--
-- Indexes for table `ref_violation`
--
ALTER TABLE `ref_violation`
  ADD PRIMARY KEY (`violation_ID`);

--
-- Indexes for table `report_accomplishsment`
--
ALTER TABLE `report_accomplishsment`
  ADD PRIMARY KEY (`accom_ID`);

--
-- Indexes for table `report_attendancemonitoring`
--
ALTER TABLE `report_attendancemonitoring`
  ADD PRIMARY KEY (`attendancemonitoring_id`);

--
-- Indexes for table `report_cov`
--
ALTER TABLE `report_cov`
  ADD PRIMARY KEY (`cov_ID`);

--
-- Indexes for table `report_data`
--
ALTER TABLE `report_data`
  ADD PRIMARY KEY (`reportdata_id`),
  ADD KEY `position_ID` (`position_ID`),
  ADD KEY `report_ID` (`report_ID`);

--
-- Indexes for table `report_list`
--
ALTER TABLE `report_list`
  ADD KEY `report_ID` (`report_ID`),
  ADD KEY `position_ID` (`position_ID`);

--
-- Indexes for table `resident_address`
--
ALTER TABLE `resident_address`
  ADD PRIMARY KEY (`address_ID`),
  ADD UNIQUE KEY `UK_resident_address_res_ID` (`res_ID`),
  ADD KEY `country_ID` (`country_ID`),
  ADD KEY `region_ID` (`region_ID`),
  ADD KEY `province_ID` (`province_ID`),
  ADD KEY `citymun_ID` (`citymun_ID`),
  ADD KEY `brgy_ID` (`brgy_ID`),
  ADD KEY `purok_ID` (`purok_ID`),
  ADD KEY `addressType_ID` (`addressType_ID`);

--
-- Indexes for table `resident_contact`
--
ALTER TABLE `resident_contact`
  ADD PRIMARY KEY (`contact_ID`),
  ADD KEY `res_ID` (`res_ID`),
  ADD KEY `country_ID` (`country_ID`),
  ADD KEY `contactType_ID` (`contactType_ID`),
  ADD KEY `network_ID` (`network_ID`);

--
-- Indexes for table `resident_death`
--
ALTER TABLE `resident_death`
  ADD PRIMARY KEY (`death_ID`),
  ADD KEY `res_ID` (`res_ID`);

--
-- Indexes for table `resident_detail`
--
ALTER TABLE `resident_detail`
  ADD PRIMARY KEY (`res_ID`),
  ADD KEY `gender_ID` (`gender_ID`),
  ADD KEY `suffix_ID` (`suffix_ID`),
  ADD KEY `marital_ID` (`marital_ID`),
  ADD KEY `country_ID` (`country_ID`),
  ADD KEY `occupation_ID` (`occupation_ID`),
  ADD KEY `occuStat_ID` (`occuStat_ID`),
  ADD KEY `religion_ID` (`religion_ID`),
  ADD KEY `occupant_ID` (`occupant_ID`),
  ADD KEY `position_ID` (`position_ID`);

--
-- Indexes for table `resident_education_attainment`
--
ALTER TABLE `resident_education_attainment`
  ADD PRIMARY KEY (`rea_ID`),
  ADD KEY `res_ID` (`res_ID`),
  ADD KEY `degree_ID` (`rea_YearStart`),
  ADD KEY `slvl_ID` (`slvl_ID`);

--
-- Indexes for table `resident_email`
--
ALTER TABLE `resident_email`
  ADD PRIMARY KEY (`email_ID`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `res_ID` (`res_ID`);

--
-- Indexes for table `resident_family`
--
ALTER TABLE `resident_family`
  ADD PRIMARY KEY (`relation_ID`),
  ADD KEY `res_ID` (`res_ID`),
  ADD KEY `p_ID` (`family_res_ID`),
  ADD KEY `relType_ID` (`relType_ID`);

--
-- Indexes for table `resident_newborn`
--
ALTER TABLE `resident_newborn`
  ADD PRIMARY KEY (`newborn_ID`),
  ADD KEY `res_ID` (`res_ID`) USING BTREE;

--
-- Indexes for table `resident_pregnant`
--
ALTER TABLE `resident_pregnant`
  ADD PRIMARY KEY (`preg_ID`),
  ADD KEY `res_ID` (`res_ID`);

--
-- Indexes for table `resident_vaccinated`
--
ALTER TABLE `resident_vaccinated`
  ADD PRIMARY KEY (`vac_ID`),
  ADD KEY `res_ID` (`res_ID`);

--
-- Indexes for table `sms`
--
ALTER TABLE `sms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms_category`
--
ALTER TABLE `sms_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `special_projects`
--
ALTER TABLE `special_projects`
  ADD PRIMARY KEY (`proj_ID`);

--
-- Indexes for table `special_projects_material`
--
ALTER TABLE `special_projects_material`
  ADD PRIMARY KEY (`material_ID`),
  ADD KEY `proj_ID` (`proj_ID`),
  ADD KEY `unit_ID` (`unit_ID`);

--
-- Indexes for table `special_projects_milestone`
--
ALTER TABLE `special_projects_milestone`
  ADD PRIMARY KEY (`milestone_ID`),
  ADD KEY `proj_ID` (`proj_ID`),
  ADD KEY `spStatus_ID` (`spStatus_ID`);

--
-- Indexes for table `special_projects_report`
--
ALTER TABLE `special_projects_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `special_projects_report2`
--
ALTER TABLE `special_projects_report2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `special_projects_status`
--
ALTER TABLE `special_projects_status`
  ADD PRIMARY KEY (`spStatus_ID`),
  ADD UNIQUE KEY `spStatus_Name` (`spStatus_Name`);

--
-- Indexes for table `user_account`
--
ALTER TABLE `user_account`
  ADD PRIMARY KEY (`acc_ID`),
  ADD UNIQUE KEY `acc_username` (`acc_username`),
  ADD KEY `position_ID` (`position_ID`),
  ADD KEY `official_ID` (`official_ID`);

--
-- Indexes for table `user_status`
--
ALTER TABLE `user_status`
  ADD PRIMARY KEY (`status_ID`);

--
-- Indexes for table `youth_investment`
--
ALTER TABLE `youth_investment`
  ADD PRIMARY KEY (`youth_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `announce`
--
ALTER TABLE `announce`
  MODIFY `announceId` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `annual_project`
--
ALTER TABLE `annual_project`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `anouncement_raw`
--
ALTER TABLE `anouncement_raw`
  MODIFY `ann_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'primary key', AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `blotter_complain_defendant`
--
ALTER TABLE `blotter_complain_defendant`
  MODIFY `cdef_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `blotter_incident_witnesses`
--
ALTER TABLE `blotter_incident_witnesses`
  MODIFY `witness_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `brgy_official_detail`
--
ALTER TABLE `brgy_official_detail`
  MODIFY `official_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Primary Key', AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `finance_clearance_list`
--
ALTER TABLE `finance_clearance_list`
  MODIFY `clearance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `finance_clearance_set`
--
ALTER TABLE `finance_clearance_set`
  MODIFY `purpose_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `finance_collection`
--
ALTER TABLE `finance_collection`
  MODIFY `collection_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `finance_disbursement`
--
ALTER TABLE `finance_disbursement`
  MODIFY `disbursement_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `finance_fundoperation_income`
--
ALTER TABLE `finance_fundoperation_income`
  MODIFY `income_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `finance_fundoperation_incomeset`
--
ALTER TABLE `finance_fundoperation_incomeset`
  MODIFY `income_setid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `finance_fundoperation_mooe`
--
ALTER TABLE `finance_fundoperation_mooe`
  MODIFY `mooe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `finance_fundoperation_mooeset`
--
ALTER TABLE `finance_fundoperation_mooeset`
  MODIFY `mooe_setid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `finance_fundoperation_noe`
--
ALTER TABLE `finance_fundoperation_noe`
  MODIFY `noe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `finance_fundoperation_noeset`
--
ALTER TABLE `finance_fundoperation_noeset`
  MODIFY `noe_setid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `finance_fundoperation_ps`
--
ALTER TABLE `finance_fundoperation_ps`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `finance_fundoperation_psset`
--
ALTER TABLE `finance_fundoperation_psset`
  MODIFY `service_setid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `form_release`
--
ALTER TABLE `form_release`
  MODIFY `release_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `form_request`
--
ALTER TABLE `form_request`
  MODIFY `res_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory_drugs`
--
ALTER TABLE `inventory_drugs`
  MODIFY `drug_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `inventory_drugs_release`
--
ALTER TABLE `inventory_drugs_release`
  MODIFY `drgrelease_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `log_resident_sms_send`
--
ALTER TABLE `log_resident_sms_send`
  MODIFY `send_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'primary key', AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `log_visit`
--
ALTER TABLE `log_visit`
  MODIFY `visit_ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Primary Key', AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ms_blotter_type`
--
ALTER TABLE `ms_blotter_type`
  MODIFY `blotterType_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ms_incident`
--
ALTER TABLE `ms_incident`
  MODIFY `incident_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ms_incident_offender`
--
ALTER TABLE `ms_incident_offender`
  MODIFY `offender_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ms_reporting_person`
--
ALTER TABLE `ms_reporting_person`
  MODIFY `person_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ref_manilabay`
--
ALTER TABLE `ref_manilabay`
  MODIFY `mb_ID` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ref_suffixname`
--
ALTER TABLE `ref_suffixname`
  MODIFY `suffix_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Primary Key', AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `report_accomplishsment`
--
ALTER TABLE `report_accomplishsment`
  MODIFY `accom_ID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `report_attendancemonitoring`
--
ALTER TABLE `report_attendancemonitoring`
  MODIFY `attendancemonitoring_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `report_cov`
--
ALTER TABLE `report_cov`
  MODIFY `cov_ID` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resident_death`
--
ALTER TABLE `resident_death`
  MODIFY `death_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resident_detail`
--
ALTER TABLE `resident_detail`
  MODIFY `res_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Primary Key', AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `resident_newborn`
--
ALTER TABLE `resident_newborn`
  MODIFY `newborn_ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resident_pregnant`
--
ALTER TABLE `resident_pregnant`
  MODIFY `preg_ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `resident_vaccinated`
--
ALTER TABLE `resident_vaccinated`
  MODIFY `vac_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sms`
--
ALTER TABLE `sms`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `sms_category`
--
ALTER TABLE `sms_category`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_account`
--
ALTER TABLE `user_account`
  MODIFY `acc_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Primary Key', AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `youth_investment`
--
ALTER TABLE `youth_investment`
  MODIFY `youth_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ref_brgy_info`
--
ALTER TABLE `ref_brgy_info`
  ADD CONSTRAINT `FK_ref_brgy_info` FOREIGN KEY (`brgyInfo_ID`) REFERENCES `ref_logo` (`logo_ID`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
