-- Add approval_status column to messages_new table
ALTER TABLE messages_new 
ADD COLUMN approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' AFTER status;

-- Update existing messages to have 'pending' status
UPDATE messages_new SET approval_status = 'pending' WHERE approval_status IS NULL;
