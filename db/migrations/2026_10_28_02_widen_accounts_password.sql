-- password_hash() output needs up to 255 characters.
ALTER TABLE `accounts` MODIFY `Password` varchar(255) NOT NULL;
