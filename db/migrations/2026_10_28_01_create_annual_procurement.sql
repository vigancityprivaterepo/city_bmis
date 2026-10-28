-- Annual Procurement Plan (Special_Projects/AnnualProcurementPlan.php,
-- insert_procurement.php). The pages existed but the table was never created.
CREATE TABLE IF NOT EXISTS `annual_procurement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item` varchar(200) NOT NULL,
  `description` varchar(255) NOT NULL,
  `ucost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(50) NOT NULL,
  `total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
