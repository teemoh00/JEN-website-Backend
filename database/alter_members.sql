ALTER TABLE members DROP COLUMN first_name;
ALTER TABLE members DROP COLUMN last_name;
ALTER TABLE members ADD COLUMN full_name VARCHAR(255);
ALTER TABLE members ADD COLUMN about_me TEXT;
