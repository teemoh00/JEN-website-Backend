ALTER TABLE meetings
ADD COLUMN end_date DATE,
ADD COLUMN meeting_type VARCHAR(50) DEFAULT 'Physical',
ADD COLUMN meeting_link TEXT,
ADD COLUMN facilitator_id INTEGER REFERENCES members(id) ON DELETE SET NULL,
ADD COLUMN status VARCHAR(50) DEFAULT 'Upcoming',
ADD COLUMN portal_link VARCHAR(255);
