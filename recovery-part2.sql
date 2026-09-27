# The proper term is pseudo_replica_mode, but we use this compatibility alias
# to make the statement usable on server versions 8.0.24 and older.
/*!50530 SET @@SESSION.PSEUDO_SLAVE_MODE=1*/;
/*!50003 SET @OLD_COMPLETION_TYPE=@@COMPLETION_TYPE,COMPLETION_TYPE=0*/;
DELIMITER /*!*/;
# at 4
#260925 20:18:04 server id 1  end_log_pos 126 CRC32 0xa942f543 	Start: binlog v 4, server v 8.0.30 created 260925 20:18:04 at startup
# Warning: this binlog is either in use or was not closed properly.
ROLLBACK/*!*/;
# at 126
#260925 20:18:04 server id 1  end_log_pos 157 CRC32 0x1e78663b 	Previous-GTIDs
# [empty]
# at 157
#260925 20:19:34 server id 1  end_log_pos 236 CRC32 0xd67cac2a 	Anonymous_GTID	last_committed=0	sequence_number=1	rbr_only=yes	original_committed_timestamp=1790342374116666	immediate_commit_timestamp=1790342374116666	transaction_length=672
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342374116666 (2026-09-25 20:19:34.116666 SE Asia Standard Time)
# immediate_commit_timestamp=1790342374116666 (2026-09-25 20:19:34.116666 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342374116666*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 236
#260925 20:19:34 server id 1  end_log_pos 322 CRC32 0xea09faa8 	Query	thread_id=9	exec_time=0	error_code=0
SET TIMESTAMP=1790342374/*!*/;
SET @@session.pseudo_thread_id=9/*!*/;
SET @@session.foreign_key_checks=1, @@session.sql_auto_is_null=0, @@session.unique_checks=1, @@session.autocommit=1/*!*/;
SET @@session.sql_mode=1168113696/*!*/;
SET @@session.auto_increment_increment=1, @@session.auto_increment_offset=1/*!*/;
/*!\C utf8mb4 *//*!*/;
SET @@session.character_set_client=224,@@session.collation_connection=224,@@session.collation_server=255/*!*/;
SET @@session.lc_time_names=0/*!*/;
SET @@session.collation_database=DEFAULT/*!*/;
/*!80011 SET @@session.default_collation_for_utf8mb4=255*//*!*/;
BEGIN
/*!*/;
# at 322
#260925 20:19:34 server id 1  end_log_pos 401 CRC32 0xf38daa0c 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 401
#260925 20:19:34 server id 1  end_log_pos 798 CRC32 0xb352c664 	Write_rows: table id 105 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`sessions`
### SET
###   @1='GOiFpZPyCkWQIz1h25oWx2SWcouh9I2MiWm6EPsa'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJZMEJ1ZTFPeTk5cVZrTllrZWtmQlRMcmVXOGhlSjRGY24xc1hkM0o3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19'
###   @6=1790342373
# at 798
#260925 20:19:34 server id 1  end_log_pos 829 CRC32 0x5c5af164 	Xid = 71
COMMIT/*!*/;
# at 829
#260925 20:19:35 server id 1  end_log_pos 908 CRC32 0x6bf8cf91 	Anonymous_GTID	last_committed=1	sequence_number=2	rbr_only=yes	original_committed_timestamp=1790342375318045	immediate_commit_timestamp=1790342375318045	transaction_length=672
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342375318045 (2026-09-25 20:19:35.318045 SE Asia Standard Time)
# immediate_commit_timestamp=1790342375318045 (2026-09-25 20:19:35.318045 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342375318045*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 908
#260925 20:19:35 server id 1  end_log_pos 994 CRC32 0x5585de44 	Query	thread_id=10	exec_time=0	error_code=0
SET TIMESTAMP=1790342375/*!*/;
BEGIN
/*!*/;
# at 994
#260925 20:19:35 server id 1  end_log_pos 1073 CRC32 0xc994ec05 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 1073
#260925 20:19:35 server id 1  end_log_pos 1470 CRC32 0xc4848db4 	Write_rows: table id 105 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`sessions`
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19'
###   @6=1790342375
# at 1470
#260925 20:19:35 server id 1  end_log_pos 1501 CRC32 0x656c6ae2 	Xid = 83
COMMIT/*!*/;
# at 1501
#260925 20:19:38 server id 1  end_log_pos 1580 CRC32 0x174c1813 	Anonymous_GTID	last_committed=2	sequence_number=3	rbr_only=yes	original_committed_timestamp=1790342378074304	immediate_commit_timestamp=1790342378074304	transaction_length=1060
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342378074304 (2026-09-25 20:19:38.074304 SE Asia Standard Time)
# immediate_commit_timestamp=1790342378074304 (2026-09-25 20:19:38.074304 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342378074304*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 1580
#260925 20:19:38 server id 1  end_log_pos 1675 CRC32 0xba805482 	Query	thread_id=11	exec_time=0	error_code=0
SET TIMESTAMP=1790342378/*!*/;
BEGIN
/*!*/;
# at 1675
#260925 20:19:38 server id 1  end_log_pos 1754 CRC32 0xf7424d4c 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 1754
#260925 20:19:38 server id 1  end_log_pos 2530 CRC32 0xcb96b6ce 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19'
###   @6=1790342375
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790342378
# at 2530
#260925 20:19:38 server id 1  end_log_pos 2561 CRC32 0xd8febea7 	Xid = 92
COMMIT/*!*/;
# at 2561
#260925 20:19:40 server id 1  end_log_pos 2640 CRC32 0x7830a3d2 	Anonymous_GTID	last_committed=3	sequence_number=4	rbr_only=yes	original_committed_timestamp=1790342380889011	immediate_commit_timestamp=1790342380889011	transaction_length=1060
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342380889011 (2026-09-25 20:19:40.889011 SE Asia Standard Time)
# immediate_commit_timestamp=1790342380889011 (2026-09-25 20:19:40.889011 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342380889011*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 2640
#260925 20:19:40 server id 1  end_log_pos 2735 CRC32 0x30acf2e6 	Query	thread_id=12	exec_time=0	error_code=0
SET TIMESTAMP=1790342380/*!*/;
BEGIN
/*!*/;
# at 2735
#260925 20:19:40 server id 1  end_log_pos 2814 CRC32 0x70ea76ae 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 2814
#260925 20:19:40 server id 1  end_log_pos 3590 CRC32 0xcdb83de7 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790342378
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19'
###   @6=1790342380
# at 3590
#260925 20:19:40 server id 1  end_log_pos 3621 CRC32 0xea543663 	Xid = 101
COMMIT/*!*/;
# at 3621
#260925 20:19:43 server id 1  end_log_pos 3700 CRC32 0xfa991c45 	Anonymous_GTID	last_committed=4	sequence_number=5	rbr_only=yes	original_committed_timestamp=1790342383388188	immediate_commit_timestamp=1790342383388188	transaction_length=1060
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342383388188 (2026-09-25 20:19:43.388188 SE Asia Standard Time)
# immediate_commit_timestamp=1790342383388188 (2026-09-25 20:19:43.388188 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342383388188*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 3700
#260925 20:19:43 server id 1  end_log_pos 3795 CRC32 0x00b51a84 	Query	thread_id=13	exec_time=0	error_code=0
SET TIMESTAMP=1790342383/*!*/;
BEGIN
/*!*/;
# at 3795
#260925 20:19:43 server id 1  end_log_pos 3874 CRC32 0x42ded4eb 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 3874
#260925 20:19:43 server id 1  end_log_pos 4650 CRC32 0x2e57a92f 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19'
###   @6=1790342380
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790342383
# at 4650
#260925 20:19:43 server id 1  end_log_pos 4681 CRC32 0x8c3f06d3 	Xid = 110
COMMIT/*!*/;
# at 4681
#260925 20:19:54 server id 1  end_log_pos 4760 CRC32 0x508f42a6 	Anonymous_GTID	last_committed=5	sequence_number=6	rbr_only=yes	original_committed_timestamp=1790342394582451	immediate_commit_timestamp=1790342394582451	transaction_length=363
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342394582451 (2026-09-25 20:19:54.582451 SE Asia Standard Time)
# immediate_commit_timestamp=1790342394582451 (2026-09-25 20:19:54.582451 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342394582451*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 4760
#260925 20:19:54 server id 1  end_log_pos 4846 CRC32 0x59a5fb12 	Query	thread_id=14	exec_time=0	error_code=0
SET TIMESTAMP=1790342394/*!*/;
BEGIN
/*!*/;
# at 4846
#260925 20:19:54 server id 1  end_log_pos 4916 CRC32 0xe9251ed1 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 4916
#260925 20:19:54 server id 1  end_log_pos 5013 CRC32 0xfbef768d 	Delete_rows: table id 106 flags: STMT_END_F
### DELETE FROM `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:1;'
###   @3=1790270236
# at 5013
#260925 20:19:54 server id 1  end_log_pos 5044 CRC32 0x2607172a 	Xid = 122
COMMIT/*!*/;
# at 5044
#260925 20:19:54 server id 1  end_log_pos 5123 CRC32 0x5d077538 	Anonymous_GTID	last_committed=6	sequence_number=7	rbr_only=yes	original_committed_timestamp=1790342394957543	immediate_commit_timestamp=1790342394957543	transaction_length=378
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342394957543 (2026-09-25 20:19:54.957543 SE Asia Standard Time)
# immediate_commit_timestamp=1790342394957543 (2026-09-25 20:19:54.957543 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342394957543*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 5123
#260925 20:19:54 server id 1  end_log_pos 5209 CRC32 0xf9710852 	Query	thread_id=14	exec_time=0	error_code=0
SET TIMESTAMP=1790342394/*!*/;
BEGIN
/*!*/;
# at 5209
#260925 20:19:54 server id 1  end_log_pos 5279 CRC32 0x8e0ea3db 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 5279
#260925 20:19:54 server id 1  end_log_pos 5391 CRC32 0x22afca0d 	Delete_rows: table id 106 flags: STMT_END_F
### DELETE FROM `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1:timer'
###   @2='i:1790270236;'
###   @3=1790270236
# at 5391
#260925 20:19:54 server id 1  end_log_pos 5422 CRC32 0x5130ce83 	Xid = 131
COMMIT/*!*/;
# at 5422
#260925 20:19:54 server id 1  end_log_pos 5501 CRC32 0xe2734eb3 	Anonymous_GTID	last_committed=7	sequence_number=8	rbr_only=yes	original_committed_timestamp=1790342394968203	immediate_commit_timestamp=1790342394968203	transaction_length=378
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342394968203 (2026-09-25 20:19:54.968203 SE Asia Standard Time)
# immediate_commit_timestamp=1790342394968203 (2026-09-25 20:19:54.968203 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342394968203*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 5501
#260925 20:19:54 server id 1  end_log_pos 5587 CRC32 0xf8827ae2 	Query	thread_id=14	exec_time=0	error_code=0
SET TIMESTAMP=1790342394/*!*/;
BEGIN
/*!*/;
# at 5587
#260925 20:19:54 server id 1  end_log_pos 5657 CRC32 0xa47051b8 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 5657
#260925 20:19:54 server id 1  end_log_pos 5769 CRC32 0x2cef7b87 	Write_rows: table id 106 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`cache`
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1:timer'
###   @2='i:1790342454;'
###   @3=1790342454
# at 5769
#260925 20:19:54 server id 1  end_log_pos 5800 CRC32 0xdfab087d 	Xid = 134
COMMIT/*!*/;
# at 5800
#260925 20:19:54 server id 1  end_log_pos 5879 CRC32 0xc6583d87 	Anonymous_GTID	last_committed=8	sequence_number=9	rbr_only=yes	original_committed_timestamp=1790342394973347	immediate_commit_timestamp=1790342394973347	transaction_length=363
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342394973347 (2026-09-25 20:19:54.973347 SE Asia Standard Time)
# immediate_commit_timestamp=1790342394973347 (2026-09-25 20:19:54.973347 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342394973347*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 5879
#260925 20:19:54 server id 1  end_log_pos 5965 CRC32 0xfa97ed32 	Query	thread_id=14	exec_time=0	error_code=0
SET TIMESTAMP=1790342394/*!*/;
BEGIN
/*!*/;
# at 5965
#260925 20:19:54 server id 1  end_log_pos 6035 CRC32 0x0d2defde 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 6035
#260925 20:19:54 server id 1  end_log_pos 6132 CRC32 0x0b114789 	Write_rows: table id 106 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`cache`
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:0;'
###   @3=1790342454
# at 6132
#260925 20:19:54 server id 1  end_log_pos 6163 CRC32 0xd31088be 	Xid = 140
COMMIT/*!*/;
# at 6163
#260925 20:19:55 server id 1  end_log_pos 6242 CRC32 0xd2bc629b 	Anonymous_GTID	last_committed=9	sequence_number=10	rbr_only=yes	original_committed_timestamp=1790342395181467	immediate_commit_timestamp=1790342395181467	transaction_length=435
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342395181467 (2026-09-25 20:19:55.181467 SE Asia Standard Time)
# immediate_commit_timestamp=1790342395181467 (2026-09-25 20:19:55.181467 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342395181467*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 6242
#260925 20:19:55 server id 1  end_log_pos 6337 CRC32 0x246201c5 	Query	thread_id=14	exec_time=0	error_code=0
SET TIMESTAMP=1790342395/*!*/;
BEGIN
/*!*/;
# at 6337
#260925 20:19:55 server id 1  end_log_pos 6407 CRC32 0xa2e66d89 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 6407
#260925 20:19:55 server id 1  end_log_pos 6567 CRC32 0x1aa2e9d8 	Update_rows: table id 106 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:0;'
###   @3=1790342454
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:1;'
###   @3=1790342454
# at 6567
#260925 20:19:55 server id 1  end_log_pos 6598 CRC32 0x6bc5240c 	Xid = 144
COMMIT/*!*/;
# at 6598
#260925 20:19:55 server id 1  end_log_pos 6677 CRC32 0x53103548 	Anonymous_GTID	last_committed=10	sequence_number=11	rbr_only=yes	original_committed_timestamp=1790342395499623	immediate_commit_timestamp=1790342395499623	transaction_length=1384
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342395499623 (2026-09-25 20:19:55.499623 SE Asia Standard Time)
# immediate_commit_timestamp=1790342395499623 (2026-09-25 20:19:55.499623 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342395499623*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 6677
#260925 20:19:55 server id 1  end_log_pos 6772 CRC32 0x4a4c9a11 	Query	thread_id=14	exec_time=0	error_code=0
SET TIMESTAMP=1790342395/*!*/;
BEGIN
/*!*/;
# at 6772
#260925 20:19:55 server id 1  end_log_pos 6851 CRC32 0xf0e6af52 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 6851
#260925 20:19:55 server id 1  end_log_pos 7951 CRC32 0x2e12fe1e 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790342383
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790342395
# at 7951
#260925 20:19:55 server id 1  end_log_pos 7982 CRC32 0xfd128c35 	Xid = 151
COMMIT/*!*/;
# at 7982
#260925 20:19:56 server id 1  end_log_pos 8061 CRC32 0xbc5212f7 	Anonymous_GTID	last_committed=11	sequence_number=12	rbr_only=yes	original_committed_timestamp=1790342396994213	immediate_commit_timestamp=1790342396994213	transaction_length=1384
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790342396994213 (2026-09-25 20:19:56.994213 SE Asia Standard Time)
# immediate_commit_timestamp=1790342396994213 (2026-09-25 20:19:56.994213 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790342396994213*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 8061
#260925 20:19:56 server id 1  end_log_pos 8156 CRC32 0x6ebad17e 	Query	thread_id=15	exec_time=0	error_code=0
SET TIMESTAMP=1790342396/*!*/;
BEGIN
/*!*/;
# at 8156
#260925 20:19:56 server id 1  end_log_pos 8235 CRC32 0xb50c5604 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 8235
#260925 20:19:56 server id 1  end_log_pos 9335 CRC32 0x26846644 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790342395
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790342396
# at 9335
#260925 20:19:56 server id 1  end_log_pos 9366 CRC32 0x5b83773b 	Xid = 160
COMMIT/*!*/;
# at 9366
#260925 20:30:18 server id 1  end_log_pos 9443 CRC32 0x0d47f438 	Anonymous_GTID	last_committed=12	sequence_number=13	rbr_only=no	original_committed_timestamp=1790343018825364	immediate_commit_timestamp=1790343018825364	transaction_length=243
# original_commit_timestamp=1790343018825364 (2026-09-25 20:30:18.825364 SE Asia Standard Time)
# immediate_commit_timestamp=1790343018825364 (2026-09-25 20:30:18.825364 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343018825364*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 9443
#260925 20:30:18 server id 1  end_log_pos 9609 CRC32 0x0b43a705 	Query	thread_id=21	exec_time=0	error_code=0	Xid = 420
use `absensi_payroll_recovery`/*!*/;
SET TIMESTAMP=1790343018/*!*/;
SET @@session.pseudo_thread_id=21/*!*/;
DROP TABLE IF EXISTS `positions` /* generated by server */
/*!*/;
# at 9609
#260925 20:30:18 server id 1  end_log_pos 9688 CRC32 0xd5e1f3dc 	Anonymous_GTID	last_committed=13	sequence_number=14	rbr_only=yes	original_committed_timestamp=1790343018877689	immediate_commit_timestamp=1790343018877689	transaction_length=354
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343018877689 (2026-09-25 20:30:18.877689 SE Asia Standard Time)
# immediate_commit_timestamp=1790343018877689 (2026-09-25 20:30:18.877689 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343018877689*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 9688
#260925 20:30:18 server id 1  end_log_pos 9774 CRC32 0x1f38880f 	Query	thread_id=21	exec_time=0	error_code=0
SET TIMESTAMP=1790343018/*!*/;
BEGIN
/*!*/;
# at 9774
#260925 20:30:18 server id 1  end_log_pos 9848 CRC32 0x0d81d2da 	Table_map: `absensi_payroll_recovery`.`migrations` mapped to number 112
# at 9848
#260925 20:30:18 server id 1  end_log_pos 9932 CRC32 0x752da76a 	Write_rows: table id 112 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`migrations`
### SET
###   @1=32
###   @2='2026_09_25_202952_drop_positions_table'
###   @3=3
# at 9932
#260925 20:30:18 server id 1  end_log_pos 9963 CRC32 0x44b448c2 	Xid = 423
COMMIT/*!*/;
# at 9963
#260925 20:31:43 server id 1  end_log_pos 10042 CRC32 0x7eebedf1 	Anonymous_GTID	last_committed=14	sequence_number=15	rbr_only=yes	original_committed_timestamp=1790343103616422	immediate_commit_timestamp=1790343103616422	transaction_length=440
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343103616422 (2026-09-25 20:31:43.616422 SE Asia Standard Time)
# immediate_commit_timestamp=1790343103616422 (2026-09-25 20:31:43.616422 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343103616422*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 10042
#260925 20:31:43 server id 1  end_log_pos 10128 CRC32 0x1af99548 	Query	thread_id=24	exec_time=0	error_code=0
SET TIMESTAMP=1790343103/*!*/;
BEGIN
/*!*/;
# at 10128
#260925 20:31:43 server id 1  end_log_pos 10198 CRC32 0x694c862e 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 10198
#260925 20:31:43 server id 1  end_log_pos 10372 CRC32 0x0818038e 	Delete_rows: table id 106 flags: STMT_END_F
### DELETE FROM `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:1;'
###   @3=1790342454
### DELETE FROM `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1:timer'
###   @2='i:1790342454;'
###   @3=1790342454
# at 10372
#260925 20:31:43 server id 1  end_log_pos 10403 CRC32 0x39952345 	Xid = 450
COMMIT/*!*/;
# at 10403
#260925 20:34:26 server id 1  end_log_pos 10482 CRC32 0xe5ec74a5 	Anonymous_GTID	last_committed=15	sequence_number=16	rbr_only=yes	original_committed_timestamp=1790343266219677	immediate_commit_timestamp=1790343266219677	transaction_length=378
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343266219677 (2026-09-25 20:34:26.219677 SE Asia Standard Time)
# immediate_commit_timestamp=1790343266219677 (2026-09-25 20:34:26.219677 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343266219677*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 10482
#260925 20:34:26 server id 1  end_log_pos 10568 CRC32 0x7a427ddd 	Query	thread_id=27	exec_time=0	error_code=0
SET TIMESTAMP=1790343266/*!*/;
BEGIN
/*!*/;
# at 10568
#260925 20:34:26 server id 1  end_log_pos 10638 CRC32 0x2b6ba70b 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 10638
#260925 20:34:26 server id 1  end_log_pos 10750 CRC32 0x59c24785 	Write_rows: table id 106 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`cache`
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1:timer'
###   @2='i:1790343326;'
###   @3=1790343326
# at 10750
#260925 20:34:26 server id 1  end_log_pos 10781 CRC32 0x61c5aab1 	Xid = 482
COMMIT/*!*/;
# at 10781
#260925 20:34:26 server id 1  end_log_pos 10860 CRC32 0x3b86c6b0 	Anonymous_GTID	last_committed=16	sequence_number=17	rbr_only=yes	original_committed_timestamp=1790343266226923	immediate_commit_timestamp=1790343266226923	transaction_length=363
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343266226923 (2026-09-25 20:34:26.226923 SE Asia Standard Time)
# immediate_commit_timestamp=1790343266226923 (2026-09-25 20:34:26.226923 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343266226923*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 10860
#260925 20:34:26 server id 1  end_log_pos 10946 CRC32 0x231eb718 	Query	thread_id=27	exec_time=0	error_code=0
SET TIMESTAMP=1790343266/*!*/;
BEGIN
/*!*/;
# at 10946
#260925 20:34:26 server id 1  end_log_pos 11016 CRC32 0x01155568 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 11016
#260925 20:34:26 server id 1  end_log_pos 11113 CRC32 0xfee1f85c 	Write_rows: table id 106 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`cache`
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:0;'
###   @3=1790343326
# at 11113
#260925 20:34:26 server id 1  end_log_pos 11144 CRC32 0x4cf1d21f 	Xid = 488
COMMIT/*!*/;
# at 11144
#260925 20:34:26 server id 1  end_log_pos 11223 CRC32 0x83ab57c1 	Anonymous_GTID	last_committed=17	sequence_number=18	rbr_only=yes	original_committed_timestamp=1790343266340110	immediate_commit_timestamp=1790343266340110	transaction_length=435
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343266340110 (2026-09-25 20:34:26.340110 SE Asia Standard Time)
# immediate_commit_timestamp=1790343266340110 (2026-09-25 20:34:26.340110 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343266340110*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 11223
#260925 20:34:26 server id 1  end_log_pos 11318 CRC32 0x20142edf 	Query	thread_id=27	exec_time=0	error_code=0
SET TIMESTAMP=1790343266/*!*/;
BEGIN
/*!*/;
# at 11318
#260925 20:34:26 server id 1  end_log_pos 11388 CRC32 0x8f3fc778 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 11388
#260925 20:34:26 server id 1  end_log_pos 11548 CRC32 0xf8b32419 	Update_rows: table id 106 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:0;'
###   @3=1790343326
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:1;'
###   @3=1790343326
# at 11548
#260925 20:34:26 server id 1  end_log_pos 11579 CRC32 0x3c9a8db5 	Xid = 492
COMMIT/*!*/;
# at 11579
#260925 20:34:26 server id 1  end_log_pos 11658 CRC32 0x42d74774 	Anonymous_GTID	last_committed=18	sequence_number=19	rbr_only=yes	original_committed_timestamp=1790343266970093	immediate_commit_timestamp=1790343266970093	transaction_length=1384
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343266970093 (2026-09-25 20:34:26.970093 SE Asia Standard Time)
# immediate_commit_timestamp=1790343266970093 (2026-09-25 20:34:26.970093 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343266970093*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 11658
#260925 20:34:26 server id 1  end_log_pos 11753 CRC32 0x7b3d235d 	Query	thread_id=27	exec_time=0	error_code=0
SET TIMESTAMP=1790343266/*!*/;
BEGIN
/*!*/;
# at 11753
#260925 20:34:26 server id 1  end_log_pos 11832 CRC32 0x57e274cf 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 11832
#260925 20:34:26 server id 1  end_log_pos 12932 CRC32 0x47348fb9 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790342396
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343266
# at 12932
#260925 20:34:26 server id 1  end_log_pos 12963 CRC32 0xdcee1065 	Xid = 499
COMMIT/*!*/;
# at 12963
#260925 20:34:28 server id 1  end_log_pos 13042 CRC32 0x1c1e4480 	Anonymous_GTID	last_committed=19	sequence_number=20	rbr_only=yes	original_committed_timestamp=1790343268406854	immediate_commit_timestamp=1790343268406854	transaction_length=435
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343268406854 (2026-09-25 20:34:28.406854 SE Asia Standard Time)
# immediate_commit_timestamp=1790343268406854 (2026-09-25 20:34:28.406854 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343268406854*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 13042
#260925 20:34:28 server id 1  end_log_pos 13137 CRC32 0x25f9188f 	Query	thread_id=28	exec_time=0	error_code=0
SET TIMESTAMP=1790343268/*!*/;
BEGIN
/*!*/;
# at 13137
#260925 20:34:28 server id 1  end_log_pos 13207 CRC32 0xe1cedf8e 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 13207
#260925 20:34:28 server id 1  end_log_pos 13367 CRC32 0xd2684c95 	Update_rows: table id 106 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:1;'
###   @3=1790343326
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:2;'
###   @3=1790343326
# at 13367
#260925 20:34:28 server id 1  end_log_pos 13398 CRC32 0x72aeb2aa 	Xid = 521
COMMIT/*!*/;
# at 13398
#260925 20:34:28 server id 1  end_log_pos 13477 CRC32 0x9f9e55ed 	Anonymous_GTID	last_committed=20	sequence_number=21	rbr_only=yes	original_committed_timestamp=1790343268425156	immediate_commit_timestamp=1790343268425156	transaction_length=1692
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343268425156 (2026-09-25 20:34:28.425156 SE Asia Standard Time)
# immediate_commit_timestamp=1790343268425156 (2026-09-25 20:34:28.425156 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343268425156*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 13477
#260925 20:34:28 server id 1  end_log_pos 13572 CRC32 0xaf511162 	Query	thread_id=28	exec_time=0	error_code=0
SET TIMESTAMP=1790343268/*!*/;
BEGIN
/*!*/;
# at 13572
#260925 20:34:28 server id 1  end_log_pos 13651 CRC32 0x9245c3fe 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 13651
#260925 20:34:28 server id 1  end_log_pos 15059 CRC32 0x0192cc98 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343266
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343268
# at 15059
#260925 20:34:28 server id 1  end_log_pos 15090 CRC32 0xbc078c3b 	Xid = 528
COMMIT/*!*/;
# at 15090
#260925 20:34:29 server id 1  end_log_pos 15169 CRC32 0xab409171 	Anonymous_GTID	last_committed=21	sequence_number=22	rbr_only=yes	original_committed_timestamp=1790343269523474	immediate_commit_timestamp=1790343269523474	transaction_length=435
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343269523474 (2026-09-25 20:34:29.523474 SE Asia Standard Time)
# immediate_commit_timestamp=1790343269523474 (2026-09-25 20:34:29.523474 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343269523474*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 15169
#260925 20:34:29 server id 1  end_log_pos 15264 CRC32 0xa265165f 	Query	thread_id=29	exec_time=0	error_code=0
SET TIMESTAMP=1790343269/*!*/;
BEGIN
/*!*/;
# at 15264
#260925 20:34:29 server id 1  end_log_pos 15334 CRC32 0x62c661f6 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 15334
#260925 20:34:29 server id 1  end_log_pos 15494 CRC32 0x8f7d407d 	Update_rows: table id 106 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:2;'
###   @3=1790343326
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:3;'
###   @3=1790343326
# at 15494
#260925 20:34:29 server id 1  end_log_pos 15525 CRC32 0x730a7300 	Xid = 550
COMMIT/*!*/;
# at 15525
#260925 20:34:29 server id 1  end_log_pos 15604 CRC32 0x6a365757 	Anonymous_GTID	last_committed=22	sequence_number=23	rbr_only=yes	original_committed_timestamp=1790343269553873	immediate_commit_timestamp=1790343269553873	transaction_length=1692
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343269553873 (2026-09-25 20:34:29.553873 SE Asia Standard Time)
# immediate_commit_timestamp=1790343269553873 (2026-09-25 20:34:29.553873 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343269553873*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 15604
#260925 20:34:29 server id 1  end_log_pos 15699 CRC32 0x5af144e0 	Query	thread_id=29	exec_time=0	error_code=0
SET TIMESTAMP=1790343269/*!*/;
BEGIN
/*!*/;
# at 15699
#260925 20:34:29 server id 1  end_log_pos 15778 CRC32 0x7082d1a2 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 15778
#260925 20:34:29 server id 1  end_log_pos 17186 CRC32 0xa65e1c75 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343268
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343269
# at 17186
#260925 20:34:29 server id 1  end_log_pos 17217 CRC32 0xa5e62937 	Xid = 557
COMMIT/*!*/;
# at 17217
#260925 20:34:30 server id 1  end_log_pos 17296 CRC32 0xb2b80e76 	Anonymous_GTID	last_committed=23	sequence_number=24	rbr_only=yes	original_committed_timestamp=1790343270704550	immediate_commit_timestamp=1790343270704550	transaction_length=435
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343270704550 (2026-09-25 20:34:30.704550 SE Asia Standard Time)
# immediate_commit_timestamp=1790343270704550 (2026-09-25 20:34:30.704550 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343270704550*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 17296
#260925 20:34:30 server id 1  end_log_pos 17391 CRC32 0x849778ec 	Query	thread_id=30	exec_time=0	error_code=0
SET TIMESTAMP=1790343270/*!*/;
BEGIN
/*!*/;
# at 17391
#260925 20:34:30 server id 1  end_log_pos 17461 CRC32 0x022a6386 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 17461
#260925 20:34:30 server id 1  end_log_pos 17621 CRC32 0xe87f7723 	Update_rows: table id 106 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:3;'
###   @3=1790343326
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:4;'
###   @3=1790343326
# at 17621
#260925 20:34:30 server id 1  end_log_pos 17652 CRC32 0x0266751e 	Xid = 579
COMMIT/*!*/;
# at 17652
#260925 20:34:30 server id 1  end_log_pos 17731 CRC32 0x34bbceb4 	Anonymous_GTID	last_committed=24	sequence_number=25	rbr_only=yes	original_committed_timestamp=1790343270722015	immediate_commit_timestamp=1790343270722015	transaction_length=1692
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343270722015 (2026-09-25 20:34:30.722015 SE Asia Standard Time)
# immediate_commit_timestamp=1790343270722015 (2026-09-25 20:34:30.722015 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343270722015*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 17731
#260925 20:34:30 server id 1  end_log_pos 17826 CRC32 0xbefc61a8 	Query	thread_id=30	exec_time=0	error_code=0
SET TIMESTAMP=1790343270/*!*/;
BEGIN
/*!*/;
# at 17826
#260925 20:34:30 server id 1  end_log_pos 17905 CRC32 0x9ab8e676 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 17905
#260925 20:34:30 server id 1  end_log_pos 19313 CRC32 0xd6781b2e 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343269
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343270
# at 19313
#260925 20:34:30 server id 1  end_log_pos 19344 CRC32 0xaf28bb32 	Xid = 586
COMMIT/*!*/;
# at 19344
#260925 20:34:31 server id 1  end_log_pos 19423 CRC32 0x0624b899 	Anonymous_GTID	last_committed=25	sequence_number=26	rbr_only=yes	original_committed_timestamp=1790343271564650	immediate_commit_timestamp=1790343271564650	transaction_length=780
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343271564650 (2026-09-25 20:34:31.564650 SE Asia Standard Time)
# immediate_commit_timestamp=1790343271564650 (2026-09-25 20:34:31.564650 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343271564650*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 19423
#260925 20:34:31 server id 1  end_log_pos 19509 CRC32 0xb8ed26a5 	Query	thread_id=31	exec_time=0	error_code=0
SET TIMESTAMP=1790343271/*!*/;
BEGIN
/*!*/;
# at 19509
#260925 20:34:31 server id 1  end_log_pos 19588 CRC32 0x3e172476 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 19588
#260925 20:34:31 server id 1  end_log_pos 20093 CRC32 0xf0c827eb 	Delete_rows: table id 105 flags: STMT_END_F
### DELETE FROM `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='Ezv93tZMuX86X1hDMtgjAWFiGLUq8UGvjVO2FfkU'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiI2ajg3ZkhIRkkwdFN2TU1tUGtJeklxck9iSDc5azJHZ0JFMUpoQzJhIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9rYXJ5YXdhblwvY3JlYXRlIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0='
###   @6=1790270176
# at 20093
#260925 20:34:31 server id 1  end_log_pos 20124 CRC32 0x958aa84d 	Xid = 595
COMMIT/*!*/;
# at 20124
#260925 20:34:31 server id 1  end_log_pos 20203 CRC32 0xa3da2eea 	Anonymous_GTID	last_committed=26	sequence_number=27	rbr_only=yes	original_committed_timestamp=1790343271861684	immediate_commit_timestamp=1790343271861684	transaction_length=435
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343271861684 (2026-09-25 20:34:31.861684 SE Asia Standard Time)
# immediate_commit_timestamp=1790343271861684 (2026-09-25 20:34:31.861684 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343271861684*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 20203
#260925 20:34:31 server id 1  end_log_pos 20298 CRC32 0xca472130 	Query	thread_id=31	exec_time=0	error_code=0
SET TIMESTAMP=1790343271/*!*/;
BEGIN
/*!*/;
# at 20298
#260925 20:34:31 server id 1  end_log_pos 20368 CRC32 0x5fa11333 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 20368
#260925 20:34:31 server id 1  end_log_pos 20528 CRC32 0xf583c218 	Update_rows: table id 106 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:4;'
###   @3=1790343326
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:5;'
###   @3=1790343326
# at 20528
#260925 20:34:31 server id 1  end_log_pos 20559 CRC32 0x86bf50fe 	Xid = 611
COMMIT/*!*/;
# at 20559
#260925 20:34:31 server id 1  end_log_pos 20638 CRC32 0x4e77c35f 	Anonymous_GTID	last_committed=27	sequence_number=28	rbr_only=yes	original_committed_timestamp=1790343271881149	immediate_commit_timestamp=1790343271881149	transaction_length=1692
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343271881149 (2026-09-25 20:34:31.881149 SE Asia Standard Time)
# immediate_commit_timestamp=1790343271881149 (2026-09-25 20:34:31.881149 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343271881149*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 20638
#260925 20:34:31 server id 1  end_log_pos 20733 CRC32 0xaa9dbe36 	Query	thread_id=31	exec_time=0	error_code=0
SET TIMESTAMP=1790343271/*!*/;
BEGIN
/*!*/;
# at 20733
#260925 20:34:31 server id 1  end_log_pos 20812 CRC32 0xc2439ca6 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 20812
#260925 20:34:31 server id 1  end_log_pos 22220 CRC32 0x1e8419dc 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343270
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343271
# at 22220
#260925 20:34:31 server id 1  end_log_pos 22251 CRC32 0x6eae8c29 	Xid = 618
COMMIT/*!*/;
# at 22251
#260925 20:34:32 server id 1  end_log_pos 22330 CRC32 0xc84762b7 	Anonymous_GTID	last_committed=28	sequence_number=29	rbr_only=yes	original_committed_timestamp=1790343272821360	immediate_commit_timestamp=1790343272821360	transaction_length=1708
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343272821360 (2026-09-25 20:34:32.821360 SE Asia Standard Time)
# immediate_commit_timestamp=1790343272821360 (2026-09-25 20:34:32.821360 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343272821360*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 22330
#260925 20:34:32 server id 1  end_log_pos 22425 CRC32 0x991ad0b3 	Query	thread_id=32	exec_time=0	error_code=0
SET TIMESTAMP=1790343272/*!*/;
BEGIN
/*!*/;
# at 22425
#260925 20:34:32 server id 1  end_log_pos 22504 CRC32 0x77032d68 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 22504
#260925 20:34:32 server id 1  end_log_pos 23928 CRC32 0xf12d832b 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343271
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVG9vIG1hbnkgbG9naW4gYXR0ZW1wdHMuIFBsZWFzZSB0cnkgYWdhaW4gaW4gNTQgc2Vjb25kcy4iXX19fX0='
###   @6=1790343272
# at 23928
#260925 20:34:32 server id 1  end_log_pos 23959 CRC32 0xe37eb942 	Xid = 636
COMMIT/*!*/;
# at 23959
#260925 20:34:34 server id 1  end_log_pos 24038 CRC32 0x245fb564 	Anonymous_GTID	last_committed=29	sequence_number=30	rbr_only=yes	original_committed_timestamp=1790343274582643	immediate_commit_timestamp=1790343274582643	transaction_length=1400
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343274582643 (2026-09-25 20:34:34.582643 SE Asia Standard Time)
# immediate_commit_timestamp=1790343274582643 (2026-09-25 20:34:34.582643 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343274582643*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 24038
#260925 20:34:34 server id 1  end_log_pos 24133 CRC32 0x673c5773 	Query	thread_id=33	exec_time=0	error_code=0
SET TIMESTAMP=1790343274/*!*/;
BEGIN
/*!*/;
# at 24133
#260925 20:34:34 server id 1  end_log_pos 24212 CRC32 0x80ea38d4 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 24212
#260925 20:34:34 server id 1  end_log_pos 25328 CRC32 0x8019304e 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVG9vIG1hbnkgbG9naW4gYXR0ZW1wdHMuIFBsZWFzZSB0cnkgYWdhaW4gaW4gNTQgc2Vjb25kcy4iXX19fX0='
###   @6=1790343272
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343274
# at 25328
#260925 20:34:34 server id 1  end_log_pos 25359 CRC32 0xf545ac86 	Xid = 645
COMMIT/*!*/;
# at 25359
#260925 20:34:37 server id 1  end_log_pos 25438 CRC32 0x197771fc 	Anonymous_GTID	last_committed=30	sequence_number=31	rbr_only=yes	original_committed_timestamp=1790343277841738	immediate_commit_timestamp=1790343277841738	transaction_length=1076
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343277841738 (2026-09-25 20:34:37.841738 SE Asia Standard Time)
# immediate_commit_timestamp=1790343277841738 (2026-09-25 20:34:37.841738 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343277841738*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 25438
#260925 20:34:37 server id 1  end_log_pos 25533 CRC32 0xa5b765ac 	Query	thread_id=34	exec_time=0	error_code=0
SET TIMESTAMP=1790343277/*!*/;
BEGIN
/*!*/;
# at 25533
#260925 20:34:37 server id 1  end_log_pos 25612 CRC32 0xc054fb77 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 25612
#260925 20:34:37 server id 1  end_log_pos 26404 CRC32 0xdafc63cc 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343274
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343277
# at 26404
#260925 20:34:37 server id 1  end_log_pos 26435 CRC32 0xd10ffa1c 	Xid = 654
COMMIT/*!*/;
# at 26435
#260925 20:34:48 server id 1  end_log_pos 26514 CRC32 0x497c1439 	Anonymous_GTID	last_committed=31	sequence_number=32	rbr_only=yes	original_committed_timestamp=1790343288371374	immediate_commit_timestamp=1790343288371374	transaction_length=1400
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343288371374 (2026-09-25 20:34:48.371374 SE Asia Standard Time)
# immediate_commit_timestamp=1790343288371374 (2026-09-25 20:34:48.371374 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343288371374*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 26514
#260925 20:34:48 server id 1  end_log_pos 26609 CRC32 0xfd504b06 	Query	thread_id=35	exec_time=0	error_code=0
SET TIMESTAMP=1790343288/*!*/;
BEGIN
/*!*/;
# at 26609
#260925 20:34:48 server id 1  end_log_pos 26688 CRC32 0xa54d3c09 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 26688
#260925 20:34:48 server id 1  end_log_pos 27804 CRC32 0x2f9269c4 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343277
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVG9vIG1hbnkgbG9naW4gYXR0ZW1wdHMuIFBsZWFzZSB0cnkgYWdhaW4gaW4gMzggc2Vjb25kcy4iXX19fX0='
###   @6=1790343288
# at 27804
#260925 20:34:48 server id 1  end_log_pos 27835 CRC32 0xd1c6ac1b 	Xid = 672
COMMIT/*!*/;
# at 27835
#260925 20:34:49 server id 1  end_log_pos 27914 CRC32 0xb5197dcb 	Anonymous_GTID	last_committed=32	sequence_number=33	rbr_only=yes	original_committed_timestamp=1790343289226205	immediate_commit_timestamp=1790343289226205	transaction_length=1400
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343289226205 (2026-09-25 20:34:49.226205 SE Asia Standard Time)
# immediate_commit_timestamp=1790343289226205 (2026-09-25 20:34:49.226205 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343289226205*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 27914
#260925 20:34:49 server id 1  end_log_pos 28009 CRC32 0x4ffc2e5c 	Query	thread_id=36	exec_time=0	error_code=0
SET TIMESTAMP=1790343289/*!*/;
BEGIN
/*!*/;
# at 28009
#260925 20:34:49 server id 1  end_log_pos 28088 CRC32 0xbbe50ea5 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 28088
#260925 20:34:49 server id 1  end_log_pos 29204 CRC32 0x376d5736 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVG9vIG1hbnkgbG9naW4gYXR0ZW1wdHMuIFBsZWFzZSB0cnkgYWdhaW4gaW4gMzggc2Vjb25kcy4iXX19fX0='
###   @6=1790343288
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343289
# at 29204
#260925 20:34:49 server id 1  end_log_pos 29235 CRC32 0x162ef9ab 	Xid = 684
COMMIT/*!*/;
# at 29235
#260925 20:34:54 server id 1  end_log_pos 29314 CRC32 0x2026ee81 	Anonymous_GTID	last_committed=33	sequence_number=34	rbr_only=yes	original_committed_timestamp=1790343294444910	immediate_commit_timestamp=1790343294444910	transaction_length=1400
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343294444910 (2026-09-25 20:34:54.444910 SE Asia Standard Time)
# immediate_commit_timestamp=1790343294444910 (2026-09-25 20:34:54.444910 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343294444910*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 29314
#260925 20:34:54 server id 1  end_log_pos 29409 CRC32 0xf3114b01 	Query	thread_id=37	exec_time=0	error_code=0
SET TIMESTAMP=1790343294/*!*/;
BEGIN
/*!*/;
# at 29409
#260925 20:34:54 server id 1  end_log_pos 29488 CRC32 0x7c5dd64e 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 29488
#260925 20:34:54 server id 1  end_log_pos 30604 CRC32 0x41549a3e 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343289
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVG9vIG1hbnkgbG9naW4gYXR0ZW1wdHMuIFBsZWFzZSB0cnkgYWdhaW4gaW4gMzIgc2Vjb25kcy4iXX19fX0='
###   @6=1790343294
# at 30604
#260925 20:34:54 server id 1  end_log_pos 30635 CRC32 0x31d2f7d0 	Xid = 702
COMMIT/*!*/;
# at 30635
#260925 20:34:55 server id 1  end_log_pos 30714 CRC32 0x60d7124f 	Anonymous_GTID	last_committed=34	sequence_number=35	rbr_only=yes	original_committed_timestamp=1790343295324331	immediate_commit_timestamp=1790343295324331	transaction_length=1400
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343295324331 (2026-09-25 20:34:55.324331 SE Asia Standard Time)
# immediate_commit_timestamp=1790343295324331 (2026-09-25 20:34:55.324331 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343295324331*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 30714
#260925 20:34:55 server id 1  end_log_pos 30809 CRC32 0x4841e20b 	Query	thread_id=38	exec_time=0	error_code=0
SET TIMESTAMP=1790343295/*!*/;
BEGIN
/*!*/;
# at 30809
#260925 20:34:55 server id 1  end_log_pos 30888 CRC32 0x03d150bd 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 30888
#260925 20:34:55 server id 1  end_log_pos 32004 CRC32 0xda7c58d4 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVG9vIG1hbnkgbG9naW4gYXR0ZW1wdHMuIFBsZWFzZSB0cnkgYWdhaW4gaW4gMzIgc2Vjb25kcy4iXX19fX0='
###   @6=1790343294
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343295
# at 32004
#260925 20:34:55 server id 1  end_log_pos 32035 CRC32 0x6634f1d8 	Xid = 711
COMMIT/*!*/;
# at 32035
#260925 20:35:00 server id 1  end_log_pos 32114 CRC32 0x1e83ba55 	Anonymous_GTID	last_committed=35	sequence_number=36	rbr_only=yes	original_committed_timestamp=1790343300928986	immediate_commit_timestamp=1790343300928986	transaction_length=1400
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343300928986 (2026-09-25 20:35:00.928986 SE Asia Standard Time)
# immediate_commit_timestamp=1790343300928986 (2026-09-25 20:35:00.928986 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343300928986*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 32114
#260925 20:35:00 server id 1  end_log_pos 32209 CRC32 0xe834982b 	Query	thread_id=39	exec_time=0	error_code=0
SET TIMESTAMP=1790343300/*!*/;
BEGIN
/*!*/;
# at 32209
#260925 20:35:00 server id 1  end_log_pos 32288 CRC32 0x2ed0e604 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 32288
#260925 20:35:00 server id 1  end_log_pos 33404 CRC32 0xa580c8d2 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343295
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVG9vIG1hbnkgbG9naW4gYXR0ZW1wdHMuIFBsZWFzZSB0cnkgYWdhaW4gaW4gMjYgc2Vjb25kcy4iXX19fX0='
###   @6=1790343300
# at 33404
#260925 20:35:00 server id 1  end_log_pos 33435 CRC32 0x860916cf 	Xid = 729
COMMIT/*!*/;
# at 33435
#260925 20:35:01 server id 1  end_log_pos 33514 CRC32 0x76b6a901 	Anonymous_GTID	last_committed=36	sequence_number=37	rbr_only=yes	original_committed_timestamp=1790343301741476	immediate_commit_timestamp=1790343301741476	transaction_length=1400
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343301741476 (2026-09-25 20:35:01.741476 SE Asia Standard Time)
# immediate_commit_timestamp=1790343301741476 (2026-09-25 20:35:01.741476 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343301741476*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 33514
#260925 20:35:01 server id 1  end_log_pos 33609 CRC32 0x3e626424 	Query	thread_id=40	exec_time=0	error_code=0
SET TIMESTAMP=1790343301/*!*/;
BEGIN
/*!*/;
# at 33609
#260925 20:35:01 server id 1  end_log_pos 33688 CRC32 0x25080960 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 33688
#260925 20:35:01 server id 1  end_log_pos 34804 CRC32 0x479a2745 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVG9vIG1hbnkgbG9naW4gYXR0ZW1wdHMuIFBsZWFzZSB0cnkgYWdhaW4gaW4gMjYgc2Vjb25kcy4iXX19fX0='
###   @6=1790343300
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343301
# at 34804
#260925 20:35:01 server id 1  end_log_pos 34835 CRC32 0xba57d557 	Xid = 738
COMMIT/*!*/;
# at 34835
#260925 20:35:08 server id 1  end_log_pos 34914 CRC32 0x39195e51 	Anonymous_GTID	last_committed=37	sequence_number=38	rbr_only=yes	original_committed_timestamp=1790343308190243	immediate_commit_timestamp=1790343308190243	transaction_length=1104
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343308190243 (2026-09-25 20:35:08.190243 SE Asia Standard Time)
# immediate_commit_timestamp=1790343308190243 (2026-09-25 20:35:08.190243 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343308190243*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 34914
#260925 20:35:08 server id 1  end_log_pos 35009 CRC32 0x64ee66db 	Query	thread_id=41	exec_time=0	error_code=0
SET TIMESTAMP=1790343308/*!*/;
BEGIN
/*!*/;
# at 35009
#260925 20:35:08 server id 1  end_log_pos 35088 CRC32 0x709b6b49 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 35088
#260925 20:35:08 server id 1  end_log_pos 35908 CRC32 0x3aa754a7 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343301
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343308
# at 35908
#260925 20:35:08 server id 1  end_log_pos 35939 CRC32 0x23c0da64 	Xid = 747
COMMIT/*!*/;
# at 35939
#260925 20:35:21 server id 1  end_log_pos 36018 CRC32 0x2b12e2bd 	Anonymous_GTID	last_committed=38	sequence_number=39	rbr_only=yes	original_committed_timestamp=1790343321463590	immediate_commit_timestamp=1790343321463590	transaction_length=1372
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343321463590 (2026-09-25 20:35:21.463590 SE Asia Standard Time)
# immediate_commit_timestamp=1790343321463590 (2026-09-25 20:35:21.463590 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343321463590*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 36018
#260925 20:35:21 server id 1  end_log_pos 36113 CRC32 0x5ac00e72 	Query	thread_id=42	exec_time=0	error_code=0
SET TIMESTAMP=1790343321/*!*/;
BEGIN
/*!*/;
# at 36113
#260925 20:35:21 server id 1  end_log_pos 36192 CRC32 0x82378cd4 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 36192
#260925 20:35:21 server id 1  end_log_pos 37280 CRC32 0x5c0fc5da 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343308
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7ImVtYWlsIjoidmFubmVzLjIwNEBnbWFpbC5jb20ifSwiZXJyb3JzIjp7ImRlZmF1bHQiOnsiZm9ybWF0IjoiOm1lc3NhZ2UiLCJtZXNzYWdlcyI6eyJlbWFpbCI6WyJXZSBjYW4ndCBmaW5kIGEgdXNlciB3aXRoIHRoYXQgZW1haWwgYWRkcmVzcy4iXX19fX0='
###   @6=1790343321
# at 37280
#260925 20:35:21 server id 1  end_log_pos 37311 CRC32 0x24cb56a7 	Xid = 759
COMMIT/*!*/;
# at 37311
#260925 20:35:22 server id 1  end_log_pos 37390 CRC32 0xcd417049 	Anonymous_GTID	last_committed=39	sequence_number=40	rbr_only=yes	original_committed_timestamp=1790343322604329	immediate_commit_timestamp=1790343322604329	transaction_length=1612
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343322604329 (2026-09-25 20:35:22.604329 SE Asia Standard Time)
# immediate_commit_timestamp=1790343322604329 (2026-09-25 20:35:22.604329 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343322604329*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 37390
#260925 20:35:22 server id 1  end_log_pos 37485 CRC32 0x0dfc3d95 	Query	thread_id=43	exec_time=0	error_code=0
SET TIMESTAMP=1790343322/*!*/;
BEGIN
/*!*/;
# at 37485
#260925 20:35:22 server id 1  end_log_pos 37564 CRC32 0x325902ab 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 37564
#260925 20:35:22 server id 1  end_log_pos 38892 CRC32 0xe86c9921 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7ImVtYWlsIjoidmFubmVzLjIwNEBnbWFpbC5jb20ifSwiZXJyb3JzIjp7ImRlZmF1bHQiOnsiZm9ybWF0IjoiOm1lc3NhZ2UiLCJtZXNzYWdlcyI6eyJlbWFpbCI6WyJXZSBjYW4ndCBmaW5kIGEgdXNlciB3aXRoIHRoYXQgZW1haWwgYWRkcmVzcy4iXX19fX0='
###   @6=1790343321
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7ImVtYWlsIjoidmFubmVzLjIwNEBnbWFpbC5jb20ifSwiZXJyb3JzIjp7ImRlZmF1bHQiOnsiZm9ybWF0IjoiOm1lc3NhZ2UiLCJtZXNzYWdlcyI6eyJlbWFpbCI6WyJXZSBjYW4ndCBmaW5kIGEgdXNlciB3aXRoIHRoYXQgZW1haWwgYWRkcmVzcy4iXX19fX0='
###   @6=1790343322
# at 38892
#260925 20:35:22 server id 1  end_log_pos 38923 CRC32 0xfc9544c5 	Xid = 771
COMMIT/*!*/;
# at 38923
#260925 20:35:23 server id 1  end_log_pos 39002 CRC32 0x56762885 	Anonymous_GTID	last_committed=40	sequence_number=41	rbr_only=yes	original_committed_timestamp=1790343323473368	immediate_commit_timestamp=1790343323473368	transaction_length=1372
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343323473368 (2026-09-25 20:35:23.473368 SE Asia Standard Time)
# immediate_commit_timestamp=1790343323473368 (2026-09-25 20:35:23.473368 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343323473368*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 39002
#260925 20:35:23 server id 1  end_log_pos 39097 CRC32 0xc19cdc01 	Query	thread_id=44	exec_time=0	error_code=0
SET TIMESTAMP=1790343323/*!*/;
BEGIN
/*!*/;
# at 39097
#260925 20:35:23 server id 1  end_log_pos 39176 CRC32 0xb235bd2a 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 39176
#260925 20:35:23 server id 1  end_log_pos 40264 CRC32 0xd02c9fe3 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7ImVtYWlsIjoidmFubmVzLjIwNEBnbWFpbC5jb20ifSwiZXJyb3JzIjp7ImRlZmF1bHQiOnsiZm9ybWF0IjoiOm1lc3NhZ2UiLCJtZXNzYWdlcyI6eyJlbWFpbCI6WyJXZSBjYW4ndCBmaW5kIGEgdXNlciB3aXRoIHRoYXQgZW1haWwgYWRkcmVzcy4iXX19fX0='
###   @6=1790343322
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343323
# at 40264
#260925 20:35:23 server id 1  end_log_pos 40295 CRC32 0xf03ee03f 	Xid = 780
COMMIT/*!*/;
# at 40295
#260925 20:35:35 server id 1  end_log_pos 40374 CRC32 0xbe3b1cea 	Anonymous_GTID	last_committed=41	sequence_number=42	rbr_only=yes	original_committed_timestamp=1790343335185617	immediate_commit_timestamp=1790343335185617	transaction_length=363
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343335185617 (2026-09-25 20:35:35.185617 SE Asia Standard Time)
# immediate_commit_timestamp=1790343335185617 (2026-09-25 20:35:35.185617 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343335185617*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 40374
#260925 20:35:35 server id 1  end_log_pos 40460 CRC32 0x4b56f1a2 	Query	thread_id=45	exec_time=0	error_code=0
SET TIMESTAMP=1790343335/*!*/;
BEGIN
/*!*/;
# at 40460
#260925 20:35:35 server id 1  end_log_pos 40530 CRC32 0x6edaca06 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 40530
#260925 20:35:35 server id 1  end_log_pos 40627 CRC32 0x7ff60ffe 	Delete_rows: table id 106 flags: STMT_END_F
### DELETE FROM `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:5;'
###   @3=1790343326
# at 40627
#260925 20:35:35 server id 1  end_log_pos 40658 CRC32 0x585d362b 	Xid = 792
COMMIT/*!*/;
# at 40658
#260925 20:35:35 server id 1  end_log_pos 40737 CRC32 0x78c7e5dd 	Anonymous_GTID	last_committed=42	sequence_number=43	rbr_only=yes	original_committed_timestamp=1790343335407764	immediate_commit_timestamp=1790343335407764	transaction_length=378
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343335407764 (2026-09-25 20:35:35.407764 SE Asia Standard Time)
# immediate_commit_timestamp=1790343335407764 (2026-09-25 20:35:35.407764 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343335407764*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 40737
#260925 20:35:35 server id 1  end_log_pos 40823 CRC32 0xbe1b9236 	Query	thread_id=45	exec_time=0	error_code=0
SET TIMESTAMP=1790343335/*!*/;
BEGIN
/*!*/;
# at 40823
#260925 20:35:35 server id 1  end_log_pos 40893 CRC32 0xefc4c533 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 40893
#260925 20:35:35 server id 1  end_log_pos 41005 CRC32 0xac8aa1f5 	Delete_rows: table id 106 flags: STMT_END_F
### DELETE FROM `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1:timer'
###   @2='i:1790343326;'
###   @3=1790343326
# at 41005
#260925 20:35:35 server id 1  end_log_pos 41036 CRC32 0x111a19ec 	Xid = 801
COMMIT/*!*/;
# at 41036
#260925 20:35:35 server id 1  end_log_pos 41115 CRC32 0x54a8be6b 	Anonymous_GTID	last_committed=43	sequence_number=44	rbr_only=yes	original_committed_timestamp=1790343335410456	immediate_commit_timestamp=1790343335410456	transaction_length=378
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343335410456 (2026-09-25 20:35:35.410456 SE Asia Standard Time)
# immediate_commit_timestamp=1790343335410456 (2026-09-25 20:35:35.410456 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343335410456*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 41115
#260925 20:35:35 server id 1  end_log_pos 41201 CRC32 0x0d276e4a 	Query	thread_id=45	exec_time=0	error_code=0
SET TIMESTAMP=1790343335/*!*/;
BEGIN
/*!*/;
# at 41201
#260925 20:35:35 server id 1  end_log_pos 41271 CRC32 0xbc42a28e 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 41271
#260925 20:35:35 server id 1  end_log_pos 41383 CRC32 0x85eddec9 	Write_rows: table id 106 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`cache`
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1:timer'
###   @2='i:1790343395;'
###   @3=1790343395
# at 41383
#260925 20:35:35 server id 1  end_log_pos 41414 CRC32 0xd528fb74 	Xid = 804
COMMIT/*!*/;
# at 41414
#260925 20:35:35 server id 1  end_log_pos 41493 CRC32 0x16e9cb02 	Anonymous_GTID	last_committed=44	sequence_number=45	rbr_only=yes	original_committed_timestamp=1790343335414591	immediate_commit_timestamp=1790343335414591	transaction_length=363
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343335414591 (2026-09-25 20:35:35.414591 SE Asia Standard Time)
# immediate_commit_timestamp=1790343335414591 (2026-09-25 20:35:35.414591 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343335414591*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 41493
#260925 20:35:35 server id 1  end_log_pos 41579 CRC32 0x4f5cad8c 	Query	thread_id=45	exec_time=0	error_code=0
SET TIMESTAMP=1790343335/*!*/;
BEGIN
/*!*/;
# at 41579
#260925 20:35:35 server id 1  end_log_pos 41649 CRC32 0xebf11dd2 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 41649
#260925 20:35:35 server id 1  end_log_pos 41746 CRC32 0xb802165c 	Write_rows: table id 106 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`cache`
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:0;'
###   @3=1790343395
# at 41746
#260925 20:35:35 server id 1  end_log_pos 41777 CRC32 0xac2faa6a 	Xid = 810
COMMIT/*!*/;
# at 41777
#260925 20:35:35 server id 1  end_log_pos 41856 CRC32 0x29abc08a 	Anonymous_GTID	last_committed=45	sequence_number=46	rbr_only=yes	original_committed_timestamp=1790343335422271	immediate_commit_timestamp=1790343335422271	transaction_length=435
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343335422271 (2026-09-25 20:35:35.422271 SE Asia Standard Time)
# immediate_commit_timestamp=1790343335422271 (2026-09-25 20:35:35.422271 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343335422271*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 41856
#260925 20:35:35 server id 1  end_log_pos 41951 CRC32 0x4e4fa751 	Query	thread_id=45	exec_time=0	error_code=0
SET TIMESTAMP=1790343335/*!*/;
BEGIN
/*!*/;
# at 41951
#260925 20:35:35 server id 1  end_log_pos 42021 CRC32 0xe0ec3d62 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 42021
#260925 20:35:35 server id 1  end_log_pos 42181 CRC32 0xb0eb40c5 	Update_rows: table id 106 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:0;'
###   @3=1790343395
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:1;'
###   @3=1790343395
# at 42181
#260925 20:35:35 server id 1  end_log_pos 42212 CRC32 0x75cde8da 	Xid = 814
COMMIT/*!*/;
# at 42212
#260925 20:35:35 server id 1  end_log_pos 42291 CRC32 0x8c59a3ab 	Anonymous_GTID	last_committed=46	sequence_number=47	rbr_only=yes	original_committed_timestamp=1790343335446254	immediate_commit_timestamp=1790343335446254	transaction_length=1440
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343335446254 (2026-09-25 20:35:35.446254 SE Asia Standard Time)
# immediate_commit_timestamp=1790343335446254 (2026-09-25 20:35:35.446254 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343335446254*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 42291
#260925 20:35:35 server id 1  end_log_pos 42386 CRC32 0x7424be15 	Query	thread_id=45	exec_time=0	error_code=0
SET TIMESTAMP=1790343335/*!*/;
BEGIN
/*!*/;
# at 42386
#260925 20:35:35 server id 1  end_log_pos 42465 CRC32 0x498fc75d 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 42465
#260925 20:35:35 server id 1  end_log_pos 43621 CRC32 0xefec57c5 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343323
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343335
# at 43621
#260925 20:35:35 server id 1  end_log_pos 43652 CRC32 0x2227463e 	Xid = 821
COMMIT/*!*/;
# at 43652
#260925 20:35:36 server id 1  end_log_pos 43731 CRC32 0x06a9add5 	Anonymous_GTID	last_committed=47	sequence_number=48	rbr_only=yes	original_committed_timestamp=1790343336286635	immediate_commit_timestamp=1790343336286635	transaction_length=1412
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343336286635 (2026-09-25 20:35:36.286635 SE Asia Standard Time)
# immediate_commit_timestamp=1790343336286635 (2026-09-25 20:35:36.286635 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343336286635*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 43731
#260925 20:35:36 server id 1  end_log_pos 43826 CRC32 0x84d96db8 	Query	thread_id=46	exec_time=0	error_code=0
SET TIMESTAMP=1790343336/*!*/;
BEGIN
/*!*/;
# at 43826
#260925 20:35:36 server id 1  end_log_pos 43905 CRC32 0xc85e1b95 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 43905
#260925 20:35:36 server id 1  end_log_pos 45033 CRC32 0x25ece592 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9mb3Jnb3QtcGFzc3dvcmQiLCJyb3V0ZSI6InBhc3N3b3JkLnJlcXVlc3QifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343335
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343336
# at 45033
#260925 20:35:36 server id 1  end_log_pos 45064 CRC32 0x48c47457 	Xid = 830
COMMIT/*!*/;
# at 45064
#260925 20:35:40 server id 1  end_log_pos 45143 CRC32 0xcf4ed5bd 	Anonymous_GTID	last_committed=48	sequence_number=49	rbr_only=yes	original_committed_timestamp=1790343340613436	immediate_commit_timestamp=1790343340613436	transaction_length=435
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343340613436 (2026-09-25 20:35:40.613436 SE Asia Standard Time)
# immediate_commit_timestamp=1790343340613436 (2026-09-25 20:35:40.613436 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343340613436*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 45143
#260925 20:35:40 server id 1  end_log_pos 45238 CRC32 0x140e8b5d 	Query	thread_id=47	exec_time=0	error_code=0
SET TIMESTAMP=1790343340/*!*/;
BEGIN
/*!*/;
# at 45238
#260925 20:35:40 server id 1  end_log_pos 45308 CRC32 0xc6a3cc99 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 45308
#260925 20:35:40 server id 1  end_log_pos 45468 CRC32 0xe18b42a1 	Update_rows: table id 106 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:1;'
###   @3=1790343395
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:2;'
###   @3=1790343395
# at 45468
#260925 20:35:40 server id 1  end_log_pos 45499 CRC32 0xe1fcf469 	Xid = 852
COMMIT/*!*/;
# at 45499
#260925 20:35:40 server id 1  end_log_pos 45578 CRC32 0x10ec740c 	Anonymous_GTID	last_committed=49	sequence_number=50	rbr_only=yes	original_committed_timestamp=1790343340637929	immediate_commit_timestamp=1790343340637929	transaction_length=1384
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343340637929 (2026-09-25 20:35:40.637929 SE Asia Standard Time)
# immediate_commit_timestamp=1790343340637929 (2026-09-25 20:35:40.637929 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343340637929*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 45578
#260925 20:35:40 server id 1  end_log_pos 45673 CRC32 0x3b8ad620 	Query	thread_id=47	exec_time=0	error_code=0
SET TIMESTAMP=1790343340/*!*/;
BEGIN
/*!*/;
# at 45673
#260925 20:35:40 server id 1  end_log_pos 45752 CRC32 0x27fabadd 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 45752
#260925 20:35:40 server id 1  end_log_pos 46852 CRC32 0x2f6b17ed 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343336
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343340
# at 46852
#260925 20:35:40 server id 1  end_log_pos 46883 CRC32 0x4ea1f4a0 	Xid = 859
COMMIT/*!*/;
# at 46883
#260925 20:35:41 server id 1  end_log_pos 46962 CRC32 0x4bdad202 	Anonymous_GTID	last_committed=50	sequence_number=51	rbr_only=yes	original_committed_timestamp=1790343341468735	immediate_commit_timestamp=1790343341468735	transaction_length=1384
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343341468735 (2026-09-25 20:35:41.468735 SE Asia Standard Time)
# immediate_commit_timestamp=1790343341468735 (2026-09-25 20:35:41.468735 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343341468735*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 46962
#260925 20:35:41 server id 1  end_log_pos 47057 CRC32 0x23805e8a 	Query	thread_id=48	exec_time=0	error_code=0
SET TIMESTAMP=1790343341/*!*/;
BEGIN
/*!*/;
# at 47057
#260925 20:35:41 server id 1  end_log_pos 47136 CRC32 0x01100445 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 47136
#260925 20:35:41 server id 1  end_log_pos 48236 CRC32 0xe7d2563a 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343340
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343341
# at 48236
#260925 20:35:41 server id 1  end_log_pos 48267 CRC32 0xe647989f 	Xid = 868
COMMIT/*!*/;
# at 48267
#260925 20:36:13 server id 1  end_log_pos 48346 CRC32 0xeafd20cf 	Anonymous_GTID	last_committed=51	sequence_number=52	rbr_only=yes	original_committed_timestamp=1790343373047444	immediate_commit_timestamp=1790343373047444	transaction_length=435
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343373047444 (2026-09-25 20:36:13.047444 SE Asia Standard Time)
# immediate_commit_timestamp=1790343373047444 (2026-09-25 20:36:13.047444 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343373047444*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 48346
#260925 20:36:13 server id 1  end_log_pos 48441 CRC32 0x9a35fa77 	Query	thread_id=49	exec_time=0	error_code=0
SET TIMESTAMP=1790343373/*!*/;
BEGIN
/*!*/;
# at 48441
#260925 20:36:13 server id 1  end_log_pos 48511 CRC32 0x1213b507 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 48511
#260925 20:36:13 server id 1  end_log_pos 48671 CRC32 0xc5191444 	Update_rows: table id 106 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:2;'
###   @3=1790343395
### SET
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:3;'
###   @3=1790343395
# at 48671
#260925 20:36:13 server id 1  end_log_pos 48702 CRC32 0x5d663649 	Xid = 890
COMMIT/*!*/;
# at 48702
#260925 20:36:13 server id 1  end_log_pos 48781 CRC32 0x48bedf04 	Anonymous_GTID	last_committed=52	sequence_number=53	rbr_only=yes	original_committed_timestamp=1790343373066975	immediate_commit_timestamp=1790343373066975	transaction_length=1384
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343373066975 (2026-09-25 20:36:13.066975 SE Asia Standard Time)
# immediate_commit_timestamp=1790343373066975 (2026-09-25 20:36:13.066975 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343373066975*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 48781
#260925 20:36:13 server id 1  end_log_pos 48876 CRC32 0xc0301bae 	Query	thread_id=49	exec_time=0	error_code=0
SET TIMESTAMP=1790343373/*!*/;
BEGIN
/*!*/;
# at 48876
#260925 20:36:13 server id 1  end_log_pos 48955 CRC32 0x3f68b853 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 48955
#260925 20:36:13 server id 1  end_log_pos 50055 CRC32 0x28c5e0b1 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343341
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343373
# at 50055
#260925 20:36:13 server id 1  end_log_pos 50086 CRC32 0xd427ef17 	Xid = 897
COMMIT/*!*/;
# at 50086
#260925 20:36:13 server id 1  end_log_pos 50165 CRC32 0xd96082db 	Anonymous_GTID	last_committed=53	sequence_number=54	rbr_only=yes	original_committed_timestamp=1790343373987248	immediate_commit_timestamp=1790343373987248	transaction_length=1384
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343373987248 (2026-09-25 20:36:13.987248 SE Asia Standard Time)
# immediate_commit_timestamp=1790343373987248 (2026-09-25 20:36:13.987248 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343373987248*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 50165
#260925 20:36:13 server id 1  end_log_pos 50260 CRC32 0x5dd2547d 	Query	thread_id=50	exec_time=0	error_code=0
SET TIMESTAMP=1790343373/*!*/;
BEGIN
/*!*/;
# at 50260
#260925 20:36:13 server id 1  end_log_pos 50339 CRC32 0x4e8a78a8 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 50339
#260925 20:36:13 server id 1  end_log_pos 51439 CRC32 0x2445cacd 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJfb2xkX2lucHV0IiwiZXJyb3JzIl0sIm5ldyI6W119LCJfb2xkX2lucHV0Ijp7Il90b2tlbiI6Inl1ckRwdDIza1d0dE1Vd3JKa1R2WFpNWHVuSFpVT3pDOHJkdHlpSnQiLCJlbWFpbCI6InZhbm5lcy4yMDRAZ21haWwuY29tIn0sImVycm9ycyI6eyJkZWZhdWx0Ijp7ImZvcm1hdCI6IjptZXNzYWdlIiwibWVzc2FnZXMiOnsiZW1haWwiOlsiVGhlc2UgY3JlZGVudGlhbHMgZG8gbm90IG1hdGNoIG91ciByZWNvcmRzLiJdfX19fQ=='
###   @6=1790343373
### SET
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343373
# at 51439
#260925 20:36:13 server id 1  end_log_pos 51470 CRC32 0xce5c1c6b 	Xid = 906
COMMIT/*!*/;
# at 51470
#260925 20:37:51 server id 1  end_log_pos 51549 CRC32 0x49881643 	Anonymous_GTID	last_committed=54	sequence_number=55	rbr_only=yes	original_committed_timestamp=1790343471504124	immediate_commit_timestamp=1790343471504124	transaction_length=449
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343471504124 (2026-09-25 20:37:51.504124 SE Asia Standard Time)
# immediate_commit_timestamp=1790343471504124 (2026-09-25 20:37:51.504124 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343471504124*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 51549
#260925 20:37:51 server id 1  end_log_pos 51645 CRC32 0xb64c0f3e 	Query	thread_id=51	exec_time=0	error_code=0
SET TIMESTAMP=1790343471/*!*/;
SET @@session.time_zone='SYSTEM'/*!*/;
BEGIN
/*!*/;
# at 51645
#260925 20:37:51 server id 1  end_log_pos 51733 CRC32 0xd912b4ff 	Table_map: `absensi_payroll_recovery`.`users` mapped to number 102
# at 51733
#260925 20:37:51 server id 1  end_log_pos 51888 CRC32 0xfa36de52 	Write_rows: table id 102 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`users`
### SET
###   @1=1
###   @2=NULL
###   @3='Administrator'
###   @4='admin@gmail.com'
###   @5='admin'
###   @6=NULL
###   @7='$2y$12$evzaG9WnslE1VcVT4EempO8JRdAxfxpQ/vkUulrG4cyYh2Ek2MW9S'
###   @8=NULL
###   @9=1790343471
###   @10=1790343471
# at 51888
#260925 20:37:51 server id 1  end_log_pos 51919 CRC32 0xf5de9e01 	Xid = 915
COMMIT/*!*/;
# at 51919
#260925 20:38:46 server id 1  end_log_pos 51998 CRC32 0xcb166982 	Anonymous_GTID	last_committed=55	sequence_number=56	rbr_only=yes	original_committed_timestamp=1790343526389966	immediate_commit_timestamp=1790343526389966	transaction_length=440
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343526389966 (2026-09-25 20:38:46.389966 SE Asia Standard Time)
# immediate_commit_timestamp=1790343526389966 (2026-09-25 20:38:46.389966 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343526389966*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 51998
#260925 20:38:46 server id 1  end_log_pos 52084 CRC32 0x96cbb1de 	Query	thread_id=52	exec_time=0	error_code=0
SET TIMESTAMP=1790343526/*!*/;
BEGIN
/*!*/;
# at 52084
#260925 20:38:46 server id 1  end_log_pos 52154 CRC32 0x4858de16 	Table_map: `absensi_payroll_recovery`.`cache` mapped to number 106
# at 52154
#260925 20:38:46 server id 1  end_log_pos 52328 CRC32 0x5a981b1b 	Delete_rows: table id 106 flags: STMT_END_F
### DELETE FROM `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1'
###   @2='i:3;'
###   @3=1790343395
### DELETE FROM `absensi_payroll_recovery`.`cache`
### WHERE
###   @1='laravel-cache-vannes.204@gmail.com|127.0.0.1:timer'
###   @2='i:1790343395;'
###   @3=1790343395
# at 52328
#260925 20:38:46 server id 1  end_log_pos 52359 CRC32 0x7ed9db8a 	Xid = 927
COMMIT/*!*/;
# at 52359
#260925 20:39:00 server id 1  end_log_pos 52438 CRC32 0x34be732b 	Anonymous_GTID	last_committed=56	sequence_number=57	rbr_only=yes	original_committed_timestamp=1790343540813323	immediate_commit_timestamp=1790343540813323	transaction_length=688
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343540813323 (2026-09-25 20:39:00.813323 SE Asia Standard Time)
# immediate_commit_timestamp=1790343540813323 (2026-09-25 20:39:00.813323 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343540813323*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 52438
#260925 20:39:00 server id 1  end_log_pos 52524 CRC32 0xbea9d018 	Query	thread_id=53	exec_time=0	error_code=0
SET TIMESTAMP=1790343540/*!*/;
BEGIN
/*!*/;
# at 52524
#260925 20:39:00 server id 1  end_log_pos 52603 CRC32 0x8dffd705 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 52603
#260925 20:39:00 server id 1  end_log_pos 53016 CRC32 0xa934eb32 	Delete_rows: table id 105 flags: STMT_END_F
### DELETE FROM `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='eNVlZn2SRQZeLdpiJwkWxoV1EQeDwYaEY1jY45Zg'
###   @2=NULL
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJ5dXJEcHQyM2tXdHRNVXdySmtUdlhaTVh1bkhaVU96QzhyZHR5aUp0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ=='
###   @6=1790343373
# at 53016
#260925 20:39:00 server id 1  end_log_pos 53047 CRC32 0x21bdd226 	Xid = 942
COMMIT/*!*/;
# at 53047
#260925 20:39:00 server id 1  end_log_pos 53126 CRC32 0x737dd18a 	Anonymous_GTID	last_committed=57	sequence_number=58	rbr_only=yes	original_committed_timestamp=1790343540945906	immediate_commit_timestamp=1790343540945906	transaction_length=768
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343540945906 (2026-09-25 20:39:00.945906 SE Asia Standard Time)
# immediate_commit_timestamp=1790343540945906 (2026-09-25 20:39:00.945906 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343540945906*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 53126
#260925 20:39:00 server id 1  end_log_pos 53212 CRC32 0xef1b6f6c 	Query	thread_id=53	exec_time=0	error_code=0
SET TIMESTAMP=1790343540/*!*/;
BEGIN
/*!*/;
# at 53212
#260925 20:39:00 server id 1  end_log_pos 53291 CRC32 0x192cc8cf 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 53291
#260925 20:39:00 server id 1  end_log_pos 53784 CRC32 0x7efd6a78 	Write_rows: table id 105 flags: STMT_END_F
### INSERT INTO `absensi_payroll_recovery`.`sessions`
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790343540
# at 53784
#260925 20:39:00 server id 1  end_log_pos 53815 CRC32 0x2a672b53 	Xid = 954
COMMIT/*!*/;
# at 53815
#260925 20:39:01 server id 1  end_log_pos 53894 CRC32 0x1c94c138 	Anonymous_GTID	last_committed=58	sequence_number=59	rbr_only=yes	original_committed_timestamp=1790343541937413	immediate_commit_timestamp=1790343541937413	transaction_length=1248
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343541937413 (2026-09-25 20:39:01.937413 SE Asia Standard Time)
# immediate_commit_timestamp=1790343541937413 (2026-09-25 20:39:01.937413 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343541937413*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 53894
#260925 20:39:01 server id 1  end_log_pos 53989 CRC32 0x5622d9c5 	Query	thread_id=54	exec_time=0	error_code=0
SET TIMESTAMP=1790343541/*!*/;
BEGIN
/*!*/;
# at 53989
#260925 20:39:01 server id 1  end_log_pos 54068 CRC32 0x6a370ae9 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 54068
#260925 20:39:01 server id 1  end_log_pos 55032 CRC32 0x715a2827 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790343540
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790343541
# at 55032
#260925 20:39:01 server id 1  end_log_pos 55063 CRC32 0x6f5f7f06 	Xid = 966
COMMIT/*!*/;
# at 55063
#260925 20:39:24 server id 1  end_log_pos 55142 CRC32 0x6788d2ec 	Anonymous_GTID	last_committed=59	sequence_number=60	rbr_only=yes	original_committed_timestamp=1790343564861194	immediate_commit_timestamp=1790343564861194	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343564861194 (2026-09-25 20:39:24.861194 SE Asia Standard Time)
# immediate_commit_timestamp=1790343564861194 (2026-09-25 20:39:24.861194 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343564861194*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 55142
#260925 20:39:24 server id 1  end_log_pos 55237 CRC32 0x5a060050 	Query	thread_id=55	exec_time=0	error_code=0
SET TIMESTAMP=1790343564/*!*/;
BEGIN
/*!*/;
# at 55237
#260925 20:39:24 server id 1  end_log_pos 55316 CRC32 0x52f23a96 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 55316
#260925 20:39:24 server id 1  end_log_pos 56292 CRC32 0x37f90013 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790343541
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790343564
# at 56292
#260925 20:39:24 server id 1  end_log_pos 56323 CRC32 0x68f5957b 	Xid = 988
COMMIT/*!*/;
# at 56323
#260925 20:41:14 server id 1  end_log_pos 56402 CRC32 0x6ffd2a7a 	Anonymous_GTID	last_committed=60	sequence_number=61	rbr_only=yes	original_committed_timestamp=1790343674123589	immediate_commit_timestamp=1790343674123589	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343674123589 (2026-09-25 20:41:14.123589 SE Asia Standard Time)
# immediate_commit_timestamp=1790343674123589 (2026-09-25 20:41:14.123589 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343674123589*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 56402
#260925 20:41:14 server id 1  end_log_pos 56497 CRC32 0x8e28dc91 	Query	thread_id=57	exec_time=0	error_code=0
SET TIMESTAMP=1790343674/*!*/;
BEGIN
/*!*/;
# at 56497
#260925 20:41:14 server id 1  end_log_pos 56576 CRC32 0x7516d7dc 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 56576
#260925 20:41:14 server id 1  end_log_pos 57552 CRC32 0xa237ed21 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790343564
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790343674
# at 57552
#260925 20:41:14 server id 1  end_log_pos 57583 CRC32 0x74b56627 	Xid = 1025
COMMIT/*!*/;
# at 57583
#260925 20:44:15 server id 1  end_log_pos 57662 CRC32 0xe21490f2 	Anonymous_GTID	last_committed=61	sequence_number=62	rbr_only=yes	original_committed_timestamp=1790343855032626	immediate_commit_timestamp=1790343855032626	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790343855032626 (2026-09-25 20:44:15.032626 SE Asia Standard Time)
# immediate_commit_timestamp=1790343855032626 (2026-09-25 20:44:15.032626 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790343855032626*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 57662
#260925 20:44:15 server id 1  end_log_pos 57757 CRC32 0x690f9ad6 	Query	thread_id=59	exec_time=0	error_code=0
SET TIMESTAMP=1790343855/*!*/;
BEGIN
/*!*/;
# at 57757
#260925 20:44:15 server id 1  end_log_pos 57836 CRC32 0x10119b27 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 57836
#260925 20:44:15 server id 1  end_log_pos 58812 CRC32 0x4a772091 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790343674
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790343855
# at 58812
#260925 20:44:15 server id 1  end_log_pos 58843 CRC32 0x5f60d05a 	Xid = 1073
COMMIT/*!*/;
# at 58843
#260925 20:54:59 server id 1  end_log_pos 58922 CRC32 0xdbf20a55 	Anonymous_GTID	last_committed=62	sequence_number=63	rbr_only=yes	original_committed_timestamp=1790344499270738	immediate_commit_timestamp=1790344499270738	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344499270738 (2026-09-25 20:54:59.270738 SE Asia Standard Time)
# immediate_commit_timestamp=1790344499270738 (2026-09-25 20:54:59.270738 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344499270738*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 58922
#260925 20:54:59 server id 1  end_log_pos 59017 CRC32 0x414b44fd 	Query	thread_id=64	exec_time=0	error_code=0
SET TIMESTAMP=1790344499/*!*/;
BEGIN
/*!*/;
# at 59017
#260925 20:54:59 server id 1  end_log_pos 59096 CRC32 0xade2677e 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 59096
#260925 20:54:59 server id 1  end_log_pos 60072 CRC32 0x0704e207 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790343855
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344499
# at 60072
#260925 20:54:59 server id 1  end_log_pos 60103 CRC32 0xdf20ab2d 	Xid = 1241
COMMIT/*!*/;
# at 60103
#260925 20:56:35 server id 1  end_log_pos 60182 CRC32 0x6f70dbae 	Anonymous_GTID	last_committed=63	sequence_number=64	rbr_only=yes	original_committed_timestamp=1790344595492692	immediate_commit_timestamp=1790344595492692	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344595492692 (2026-09-25 20:56:35.492692 SE Asia Standard Time)
# immediate_commit_timestamp=1790344595492692 (2026-09-25 20:56:35.492692 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344595492692*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 60182
#260925 20:56:35 server id 1  end_log_pos 60277 CRC32 0x24592bf8 	Query	thread_id=65	exec_time=0	error_code=0
SET TIMESTAMP=1790344595/*!*/;
BEGIN
/*!*/;
# at 60277
#260925 20:56:35 server id 1  end_log_pos 60356 CRC32 0x03d2ec1e 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 60356
#260925 20:56:35 server id 1  end_log_pos 61332 CRC32 0xa61cbb1f 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344499
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344595
# at 61332
#260925 20:56:35 server id 1  end_log_pos 61363 CRC32 0x22b943c1 	Xid = 1283
COMMIT/*!*/;
# at 61363
#260925 20:57:08 server id 1  end_log_pos 61442 CRC32 0xa759f8c3 	Anonymous_GTID	last_committed=64	sequence_number=65	rbr_only=yes	original_committed_timestamp=1790344628615906	immediate_commit_timestamp=1790344628615906	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344628615906 (2026-09-25 20:57:08.615906 SE Asia Standard Time)
# immediate_commit_timestamp=1790344628615906 (2026-09-25 20:57:08.615906 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344628615906*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 61442
#260925 20:57:08 server id 1  end_log_pos 61537 CRC32 0x663bdb7c 	Query	thread_id=67	exec_time=0	error_code=0
SET TIMESTAMP=1790344628/*!*/;
BEGIN
/*!*/;
# at 61537
#260925 20:57:08 server id 1  end_log_pos 61616 CRC32 0xc56fe99b 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 61616
#260925 20:57:08 server id 1  end_log_pos 62592 CRC32 0xd66ff814 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344595
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344628
# at 62592
#260925 20:57:08 server id 1  end_log_pos 62623 CRC32 0x7d17f01c 	Xid = 1331
COMMIT/*!*/;
# at 62623
#260925 20:57:10 server id 1  end_log_pos 62702 CRC32 0xe1045376 	Anonymous_GTID	last_committed=65	sequence_number=66	rbr_only=yes	original_committed_timestamp=1790344630150571	immediate_commit_timestamp=1790344630150571	transaction_length=1236
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344630150571 (2026-09-25 20:57:10.150571 SE Asia Standard Time)
# immediate_commit_timestamp=1790344630150571 (2026-09-25 20:57:10.150571 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344630150571*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 62702
#260925 20:57:10 server id 1  end_log_pos 62797 CRC32 0x1a9425f6 	Query	thread_id=68	exec_time=0	error_code=0
SET TIMESTAMP=1790344630/*!*/;
BEGIN
/*!*/;
# at 62797
#260925 20:57:10 server id 1  end_log_pos 62876 CRC32 0x69074ef1 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 62876
#260925 20:57:10 server id 1  end_log_pos 63828 CRC32 0x6c5c1d8e 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344628
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790344630
# at 63828
#260925 20:57:10 server id 1  end_log_pos 63859 CRC32 0x95d74249 	Xid = 1343
COMMIT/*!*/;
# at 63859
#260925 20:57:11 server id 1  end_log_pos 63938 CRC32 0x8d50e823 	Anonymous_GTID	last_committed=66	sequence_number=67	rbr_only=yes	original_committed_timestamp=1790344631091353	immediate_commit_timestamp=1790344631091353	transaction_length=1224
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344631091353 (2026-09-25 20:57:11.091353 SE Asia Standard Time)
# immediate_commit_timestamp=1790344631091353 (2026-09-25 20:57:11.091353 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344631091353*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 63938
#260925 20:57:11 server id 1  end_log_pos 64033 CRC32 0x64e57649 	Query	thread_id=69	exec_time=0	error_code=0
SET TIMESTAMP=1790344631/*!*/;
BEGIN
/*!*/;
# at 64033
#260925 20:57:11 server id 1  end_log_pos 64112 CRC32 0x73336238 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 64112
#260925 20:57:11 server id 1  end_log_pos 65052 CRC32 0x9fa520d0 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790344630
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790344631
# at 65052
#260925 20:57:11 server id 1  end_log_pos 65083 CRC32 0xdcd229fd 	Xid = 1355
COMMIT/*!*/;
# at 65083
#260925 20:57:12 server id 1  end_log_pos 65162 CRC32 0x7652f2e3 	Anonymous_GTID	last_committed=67	sequence_number=68	rbr_only=yes	original_committed_timestamp=1790344632005198	immediate_commit_timestamp=1790344632005198	transaction_length=1248
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344632005198 (2026-09-25 20:57:12.005198 SE Asia Standard Time)
# immediate_commit_timestamp=1790344632005198 (2026-09-25 20:57:12.005198 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344632005198*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 65162
#260925 20:57:12 server id 1  end_log_pos 65257 CRC32 0xb5a7f9a7 	Query	thread_id=70	exec_time=0	error_code=0
SET TIMESTAMP=1790344632/*!*/;
BEGIN
/*!*/;
# at 65257
#260925 20:57:12 server id 1  end_log_pos 65336 CRC32 0x9e0f7186 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 65336
#260925 20:57:12 server id 1  end_log_pos 66300 CRC32 0x11991d89 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790344631
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790344632
# at 66300
#260925 20:57:12 server id 1  end_log_pos 66331 CRC32 0xece290cf 	Xid = 1367
COMMIT/*!*/;
# at 66331
#260925 20:57:23 server id 1  end_log_pos 66410 CRC32 0xa070cb71 	Anonymous_GTID	last_committed=68	sequence_number=69	rbr_only=yes	original_committed_timestamp=1790344643441990	immediate_commit_timestamp=1790344643441990	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344643441990 (2026-09-25 20:57:23.441990 SE Asia Standard Time)
# immediate_commit_timestamp=1790344643441990 (2026-09-25 20:57:23.441990 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344643441990*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 66410
#260925 20:57:23 server id 1  end_log_pos 66505 CRC32 0x965d3a9a 	Query	thread_id=71	exec_time=0	error_code=0
SET TIMESTAMP=1790344643/*!*/;
BEGIN
/*!*/;
# at 66505
#260925 20:57:23 server id 1  end_log_pos 66584 CRC32 0xfa18ce9d 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 66584
#260925 20:57:23 server id 1  end_log_pos 67560 CRC32 0xa6e890e0 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790344632
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344643
# at 67560
#260925 20:57:23 server id 1  end_log_pos 67591 CRC32 0xb6365015 	Xid = 1409
COMMIT/*!*/;
# at 67591
#260925 20:57:24 server id 1  end_log_pos 67670 CRC32 0x60ec1f2e 	Anonymous_GTID	last_committed=69	sequence_number=70	rbr_only=yes	original_committed_timestamp=1790344644621163	immediate_commit_timestamp=1790344644621163	transaction_length=1236
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344644621163 (2026-09-25 20:57:24.621163 SE Asia Standard Time)
# immediate_commit_timestamp=1790344644621163 (2026-09-25 20:57:24.621163 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344644621163*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 67670
#260925 20:57:24 server id 1  end_log_pos 67765 CRC32 0xb93a41fe 	Query	thread_id=72	exec_time=0	error_code=0
SET TIMESTAMP=1790344644/*!*/;
BEGIN
/*!*/;
# at 67765
#260925 20:57:24 server id 1  end_log_pos 67844 CRC32 0x91c7f381 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 67844
#260925 20:57:24 server id 1  end_log_pos 68796 CRC32 0x5e2fab83 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344643
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790344644
# at 68796
#260925 20:57:24 server id 1  end_log_pos 68827 CRC32 0x7d78dc18 	Xid = 1421
COMMIT/*!*/;
# at 68827
#260925 20:57:25 server id 1  end_log_pos 68906 CRC32 0xbaa58f6b 	Anonymous_GTID	last_committed=70	sequence_number=71	rbr_only=yes	original_committed_timestamp=1790344645526157	immediate_commit_timestamp=1790344645526157	transaction_length=1224
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344645526157 (2026-09-25 20:57:25.526157 SE Asia Standard Time)
# immediate_commit_timestamp=1790344645526157 (2026-09-25 20:57:25.526157 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344645526157*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 68906
#260925 20:57:25 server id 1  end_log_pos 69001 CRC32 0x33bd9976 	Query	thread_id=73	exec_time=0	error_code=0
SET TIMESTAMP=1790344645/*!*/;
BEGIN
/*!*/;
# at 69001
#260925 20:57:25 server id 1  end_log_pos 69080 CRC32 0x4e922831 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 69080
#260925 20:57:25 server id 1  end_log_pos 70020 CRC32 0x5b7d4043 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790344644
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790344645
# at 70020
#260925 20:57:25 server id 1  end_log_pos 70051 CRC32 0xc118935f 	Xid = 1433
COMMIT/*!*/;
# at 70051
#260925 20:57:26 server id 1  end_log_pos 70130 CRC32 0x18ecfc40 	Anonymous_GTID	last_committed=71	sequence_number=72	rbr_only=yes	original_committed_timestamp=1790344646385368	immediate_commit_timestamp=1790344646385368	transaction_length=1248
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344646385368 (2026-09-25 20:57:26.385368 SE Asia Standard Time)
# immediate_commit_timestamp=1790344646385368 (2026-09-25 20:57:26.385368 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344646385368*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 70130
#260925 20:57:26 server id 1  end_log_pos 70225 CRC32 0x4db5098c 	Query	thread_id=74	exec_time=0	error_code=0
SET TIMESTAMP=1790344646/*!*/;
BEGIN
/*!*/;
# at 70225
#260925 20:57:26 server id 1  end_log_pos 70304 CRC32 0xa76ce82c 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 70304
#260925 20:57:26 server id 1  end_log_pos 71268 CRC32 0x152c78f7 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790344645
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790344646
# at 71268
#260925 20:57:26 server id 1  end_log_pos 71299 CRC32 0x10f9862e 	Xid = 1445
COMMIT/*!*/;
# at 71299
#260925 20:57:31 server id 1  end_log_pos 71378 CRC32 0xe6386dde 	Anonymous_GTID	last_committed=72	sequence_number=73	rbr_only=yes	original_committed_timestamp=1790344651854138	immediate_commit_timestamp=1790344651854138	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344651854138 (2026-09-25 20:57:31.854138 SE Asia Standard Time)
# immediate_commit_timestamp=1790344651854138 (2026-09-25 20:57:31.854138 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344651854138*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 71378
#260925 20:57:31 server id 1  end_log_pos 71473 CRC32 0x7191915b 	Query	thread_id=75	exec_time=0	error_code=0
SET TIMESTAMP=1790344651/*!*/;
BEGIN
/*!*/;
# at 71473
#260925 20:57:31 server id 1  end_log_pos 71552 CRC32 0x528fb8f6 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 71552
#260925 20:57:31 server id 1  end_log_pos 72528 CRC32 0xf0f0b848 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790344646
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344651
# at 72528
#260925 20:57:31 server id 1  end_log_pos 72559 CRC32 0xfeea0d4b 	Xid = 1487
COMMIT/*!*/;
# at 72559
#260925 20:57:44 server id 1  end_log_pos 72638 CRC32 0xade37561 	Anonymous_GTID	last_committed=73	sequence_number=74	rbr_only=yes	original_committed_timestamp=1790344664148179	immediate_commit_timestamp=1790344664148179	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344664148179 (2026-09-25 20:57:44.148179 SE Asia Standard Time)
# immediate_commit_timestamp=1790344664148179 (2026-09-25 20:57:44.148179 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344664148179*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 72638
#260925 20:57:44 server id 1  end_log_pos 72733 CRC32 0xab44feb0 	Query	thread_id=76	exec_time=0	error_code=0
SET TIMESTAMP=1790344664/*!*/;
BEGIN
/*!*/;
# at 72733
#260925 20:57:44 server id 1  end_log_pos 72812 CRC32 0xe2382d7b 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 72812
#260925 20:57:44 server id 1  end_log_pos 73788 CRC32 0x7d9100d9 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344651
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344664
# at 73788
#260925 20:57:44 server id 1  end_log_pos 73819 CRC32 0x4a824660 	Xid = 1532
COMMIT/*!*/;
# at 73819
#260925 20:57:47 server id 1  end_log_pos 73898 CRC32 0x5df9223a 	Anonymous_GTID	last_committed=74	sequence_number=75	rbr_only=yes	original_committed_timestamp=1790344667685333	immediate_commit_timestamp=1790344667685333	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344667685333 (2026-09-25 20:57:47.685333 SE Asia Standard Time)
# immediate_commit_timestamp=1790344667685333 (2026-09-25 20:57:47.685333 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344667685333*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 73898
#260925 20:57:47 server id 1  end_log_pos 73993 CRC32 0xe95e0c9a 	Query	thread_id=77	exec_time=0	error_code=0
SET TIMESTAMP=1790344667/*!*/;
BEGIN
/*!*/;
# at 73993
#260925 20:57:47 server id 1  end_log_pos 74072 CRC32 0x7a516292 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 74072
#260925 20:57:47 server id 1  end_log_pos 75048 CRC32 0x4334c389 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344664
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344667
# at 75048
#260925 20:57:47 server id 1  end_log_pos 75079 CRC32 0x0e4b05b8 	Xid = 1574
COMMIT/*!*/;
# at 75079
#260925 20:57:55 server id 1  end_log_pos 75158 CRC32 0xa32228db 	Anonymous_GTID	last_committed=75	sequence_number=76	rbr_only=yes	original_committed_timestamp=1790344675569036	immediate_commit_timestamp=1790344675569036	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790344675569036 (2026-09-25 20:57:55.569036 SE Asia Standard Time)
# immediate_commit_timestamp=1790344675569036 (2026-09-25 20:57:55.569036 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790344675569036*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 75158
#260925 20:57:55 server id 1  end_log_pos 75253 CRC32 0x976a999a 	Query	thread_id=78	exec_time=0	error_code=0
SET TIMESTAMP=1790344675/*!*/;
BEGIN
/*!*/;
# at 75253
#260925 20:57:55 server id 1  end_log_pos 75332 CRC32 0xded3a94c 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 75332
#260925 20:57:55 server id 1  end_log_pos 76308 CRC32 0x401ba0ce 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344667
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344675
# at 76308
#260925 20:57:55 server id 1  end_log_pos 76339 CRC32 0x90d85fb1 	Xid = 1616
COMMIT/*!*/;
# at 76339
#260925 21:03:39 server id 1  end_log_pos 76418 CRC32 0x54086b0f 	Anonymous_GTID	last_committed=76	sequence_number=77	rbr_only=yes	original_committed_timestamp=1790345019590593	immediate_commit_timestamp=1790345019590593	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790345019590593 (2026-09-25 21:03:39.590593 SE Asia Standard Time)
# immediate_commit_timestamp=1790345019590593 (2026-09-25 21:03:39.590593 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790345019590593*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 76418
#260925 21:03:39 server id 1  end_log_pos 76513 CRC32 0x37145abc 	Query	thread_id=79	exec_time=0	error_code=0
SET TIMESTAMP=1790345019/*!*/;
BEGIN
/*!*/;
# at 76513
#260925 21:03:39 server id 1  end_log_pos 76592 CRC32 0xbaabd496 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 76592
#260925 21:03:39 server id 1  end_log_pos 77568 CRC32 0x8f08f606 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790344675
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790345019
# at 77568
#260925 21:03:39 server id 1  end_log_pos 77599 CRC32 0xb7f9b607 	Xid = 1658
COMMIT/*!*/;
# at 77599
#260925 21:04:47 server id 1  end_log_pos 77678 CRC32 0x8dce64b4 	Anonymous_GTID	last_committed=77	sequence_number=78	rbr_only=yes	original_committed_timestamp=1790345087074569	immediate_commit_timestamp=1790345087074569	transaction_length=1260
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790345087074569 (2026-09-25 21:04:47.074569 SE Asia Standard Time)
# immediate_commit_timestamp=1790345087074569 (2026-09-25 21:04:47.074569 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790345087074569*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 77678
#260925 21:04:47 server id 1  end_log_pos 77773 CRC32 0xa2ef0a75 	Query	thread_id=81	exec_time=0	error_code=0
SET TIMESTAMP=1790345087/*!*/;
BEGIN
/*!*/;
# at 77773
#260925 21:04:47 server id 1  end_log_pos 77852 CRC32 0xc12f0ad7 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 77852
#260925 21:04:47 server id 1  end_log_pos 78828 CRC32 0x727d1604 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790345019
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790345087
# at 78828
#260925 21:04:47 server id 1  end_log_pos 78859 CRC32 0xb3ad87a6 	Xid = 1712
COMMIT/*!*/;
# at 78859
#260925 21:05:19 server id 1  end_log_pos 78938 CRC32 0x994777b5 	Anonymous_GTID	last_committed=78	sequence_number=79	rbr_only=yes	original_committed_timestamp=1790345119635681	immediate_commit_timestamp=1790345119635681	transaction_length=1308
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790345119635681 (2026-09-25 21:05:19.635681 SE Asia Standard Time)
# immediate_commit_timestamp=1790345119635681 (2026-09-25 21:05:19.635681 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790345119635681*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 78938
#260925 21:05:19 server id 1  end_log_pos 79033 CRC32 0x77efa6b5 	Query	thread_id=83	exec_time=0	error_code=0
SET TIMESTAMP=1790345119/*!*/;
BEGIN
/*!*/;
# at 79033
#260925 21:05:19 server id 1  end_log_pos 79112 CRC32 0x42e1d636 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 79112
#260925 21:05:19 server id 1  end_log_pos 80136 CRC32 0x75a43017 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790345087
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvZW1wbG95ZWUtc2NoZWR1bGVzIiwicm91dGUiOiJhZG1pbi5lbXBsb3llZS1zY2hlZHVsZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790345119
# at 80136
#260925 21:05:19 server id 1  end_log_pos 80167 CRC32 0xc7cd0db8 	Xid = 1748
COMMIT/*!*/;
# at 80167
#260925 21:05:22 server id 1  end_log_pos 80246 CRC32 0x0edb4da6 	Anonymous_GTID	last_committed=79	sequence_number=80	rbr_only=yes	original_committed_timestamp=1790345122051949	immediate_commit_timestamp=1790345122051949	transaction_length=1308
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790345122051949 (2026-09-25 21:05:22.051949 SE Asia Standard Time)
# immediate_commit_timestamp=1790345122051949 (2026-09-25 21:05:22.051949 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790345122051949*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 80246
#260925 21:05:22 server id 1  end_log_pos 80341 CRC32 0x1b28afd7 	Query	thread_id=84	exec_time=0	error_code=0
SET TIMESTAMP=1790345122/*!*/;
BEGIN
/*!*/;
# at 80341
#260925 21:05:22 server id 1  end_log_pos 80420 CRC32 0x21d4879e 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 80420
#260925 21:05:22 server id 1  end_log_pos 81444 CRC32 0xb0d21dfe 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvZW1wbG95ZWUtc2NoZWR1bGVzIiwicm91dGUiOiJhZG1pbi5lbXBsb3llZS1zY2hlZHVsZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790345119
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790345122
# at 81444
#260925 21:05:22 server id 1  end_log_pos 81475 CRC32 0xa0772d0b 	Xid = 1796
COMMIT/*!*/;
# at 81475
#260925 21:05:26 server id 1  end_log_pos 81554 CRC32 0x2066cbeb 	Anonymous_GTID	last_committed=80	sequence_number=81	rbr_only=yes	original_committed_timestamp=1790345126786392	immediate_commit_timestamp=1790345126786392	transaction_length=1308
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790345126786392 (2026-09-25 21:05:26.786392 SE Asia Standard Time)
# immediate_commit_timestamp=1790345126786392 (2026-09-25 21:05:26.786392 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790345126786392*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 81554
#260925 21:05:26 server id 1  end_log_pos 81649 CRC32 0xb7e4dfcb 	Query	thread_id=85	exec_time=0	error_code=0
SET TIMESTAMP=1790345126/*!*/;
BEGIN
/*!*/;
# at 81649
#260925 21:05:26 server id 1  end_log_pos 81728 CRC32 0x608240b8 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 81728
#260925 21:05:26 server id 1  end_log_pos 82752 CRC32 0x2187e4fb 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790345122
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvZW1wbG95ZWUtc2NoZWR1bGVzIiwicm91dGUiOiJhZG1pbi5lbXBsb3llZS1zY2hlZHVsZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790345126
# at 82752
#260925 21:05:26 server id 1  end_log_pos 82783 CRC32 0x4fb09c24 	Xid = 1826
COMMIT/*!*/;
# at 82783
#260925 21:05:30 server id 1  end_log_pos 82862 CRC32 0xa26c0f88 	Anonymous_GTID	last_committed=81	sequence_number=82	rbr_only=yes	original_committed_timestamp=1790345130375162	immediate_commit_timestamp=1790345130375162	transaction_length=1324
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790345130375162 (2026-09-25 21:05:30.375162 SE Asia Standard Time)
# immediate_commit_timestamp=1790345130375162 (2026-09-25 21:05:30.375162 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790345130375162*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 82862
#260925 21:05:30 server id 1  end_log_pos 82957 CRC32 0x2c66c0ee 	Query	thread_id=86	exec_time=0	error_code=0
SET TIMESTAMP=1790345130/*!*/;
BEGIN
/*!*/;
# at 82957
#260925 21:05:30 server id 1  end_log_pos 83036 CRC32 0x009fe1b2 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 83036
#260925 21:05:30 server id 1  end_log_pos 84076 CRC32 0xcd11b23e 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvZW1wbG95ZWUtc2NoZWR1bGVzIiwicm91dGUiOiJhZG1pbi5lbXBsb3llZS1zY2hlZHVsZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790345126
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvc2hpZnQiLCJyb3V0ZSI6ImFkbWluLnNoaWZ0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790345130
# at 84076
#260925 21:05:30 server id 1  end_log_pos 84107 CRC32 0x82350a63 	Xid = 1847
COMMIT/*!*/;
# at 84107
#260925 21:05:33 server id 1  end_log_pos 84186 CRC32 0x07f9d3d6 	Anonymous_GTID	last_committed=82	sequence_number=83	rbr_only=yes	original_committed_timestamp=1790345133817197	immediate_commit_timestamp=1790345133817197	transaction_length=1304
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790345133817197 (2026-09-25 21:05:33.817197 SE Asia Standard Time)
# immediate_commit_timestamp=1790345133817197 (2026-09-25 21:05:33.817197 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790345133817197*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 84186
#260925 21:05:33 server id 1  end_log_pos 84281 CRC32 0x21e9ffd8 	Query	thread_id=87	exec_time=0	error_code=0
SET TIMESTAMP=1790345133/*!*/;
BEGIN
/*!*/;
# at 84281
#260925 21:05:33 server id 1  end_log_pos 84360 CRC32 0x400de714 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 84360
#260925 21:05:33 server id 1  end_log_pos 85380 CRC32 0xc0523191 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvc2hpZnQiLCJyb3V0ZSI6ImFkbWluLnNoaWZ0cy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ=='
###   @6=1790345130
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvZGVwYXJ0ZW1lbiIsInJvdXRlIjoiYWRtaW4uZGVwYXJ0bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790345133
# at 85380
#260925 21:05:33 server id 1  end_log_pos 85411 CRC32 0x213c3ede 	Xid = 1877
COMMIT/*!*/;
# at 85411
#260925 21:05:48 server id 1  end_log_pos 85490 CRC32 0x356a61f4 	Anonymous_GTID	last_committed=83	sequence_number=84	rbr_only=yes	original_committed_timestamp=1790345148680634	immediate_commit_timestamp=1790345148680634	transaction_length=1288
/*!50718 SET TRANSACTION ISOLATION LEVEL READ COMMITTED*//*!*/;
# original_commit_timestamp=1790345148680634 (2026-09-25 21:05:48.680634 SE Asia Standard Time)
# immediate_commit_timestamp=1790345148680634 (2026-09-25 21:05:48.680634 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790345148680634*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
# at 85490
#260925 21:05:48 server id 1  end_log_pos 85585 CRC32 0xd0593b07 	Query	thread_id=88	exec_time=0	error_code=0
SET TIMESTAMP=1790345148/*!*/;
BEGIN
/*!*/;
# at 85585
#260925 21:05:48 server id 1  end_log_pos 85664 CRC32 0xcec5b9ec 	Table_map: `absensi_payroll_recovery`.`sessions` mapped to number 105
# at 85664
#260925 21:05:48 server id 1  end_log_pos 86668 CRC32 0x0a2cdfa6 	Update_rows: table id 105 flags: STMT_END_F
### UPDATE `absensi_payroll_recovery`.`sessions`
### WHERE
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvZGVwYXJ0ZW1lbiIsInJvdXRlIjoiYWRtaW4uZGVwYXJ0bWVudHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0='
###   @6=1790345133
### SET
###   @1='iK6oqclsxPXRRmCCfqQBsHeQwWK8q50lGkG8Gqd6'
###   @2=1
###   @3='127.0.0.1'
###   @4='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36'
###   @5='eyJfdG9rZW4iOiJwc25LalVqME5xZXR0M01qV3pFdFVqZ2gxZ3E2N3loRG9iWEdBREZSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9'
###   @6=1790345148
# at 86668
#260925 21:05:48 server id 1  end_log_pos 86699 CRC32 0xb7f7950f 	Xid = 1925
COMMIT/*!*/;
# at 86699
#260925 21:06:30 server id 1  end_log_pos 86778 CRC32 0x8a36c177 	Anonymous_GTID	last_committed=84	sequence_number=85	rbr_only=no	original_committed_timestamp=1790345190845025	immediate_commit_timestamp=1790345190845025	transaction_length=636
# original_commit_timestamp=1790345190845025 (2026-09-25 21:06:30.845025 SE Asia Standard Time)
# immediate_commit_timestamp=1790345190845025 (2026-09-25 21:06:30.845025 SE Asia Standard Time)
/*!80001 SET @@session.original_commit_timestamp=1790345190845025*//*!*/;
/*!80014 SET @@session.original_server_version=80030*//*!*/;
/*!80014 SET @@session.immediate_server_version=80030*//*!*/;
SET @@SESSION.GTID_NEXT= 'ANONYMOUS'/*!*/;
BEGIN /*added by mysqlbinlog */ /*!*/;
ROLLBACK /* added by mysqlbinlog */ /*!*/;
SET @@SESSION.GTID_NEXT= 'AUTOMATIC' /* added by mysqlbinlog */ /*!*/;
DELIMITER ;
# End of log file
/*!50003 SET COMPLETION_TYPE=@OLD_COMPLETION_TYPE*/;
/*!50530 SET @@SESSION.PSEUDO_SLAVE_MODE=0*/;
