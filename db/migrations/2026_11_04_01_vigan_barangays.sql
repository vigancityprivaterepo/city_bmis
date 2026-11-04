-- Barangay list for the City of Vigan, Ilocos Sur, replacing the 2018 demo list of
-- Indang, Cavite. Clearance & Forms > Barangay address picks from ref_brgy.
-- New installs already have this list (db/bmis_db.sql); for them this changes nothing.
-- Codes are PSGC; brgy_ID is the 9-digit code. No resident record points to the Indang IDs.

DELETE FROM ref_brgy WHERE citymun_Code = '042110';

INSERT IGNORE INTO ref_brgy (brgy_ID, brgy_psgcCode, brgy_Name, region_Code, province_Code, citymun_Code) VALUES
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

-- Puroks carried the Indang codes too; they now belong to Mindoro, City of Vigan.
UPDATE ref_purok SET purok_psgcCode = '012934020', region_Code = '01', province_Code = '0129', citymun_Code = '012934'
WHERE citymun_Code = '042110';
