-- Users table: stores all platform users (clients, freelancers, administrators)
CREATE TABLE fiverr_clone_users (
    user_id           INT AUTO_INCREMENT PRIMARY KEY,
    username          VARCHAR(50) NOT NULL UNIQUE,
    email             VARCHAR(100) NOT NULL UNIQUE,
    password_hash     VARCHAR(255) NOT NULL, -- securely hashed password
    role              ENUM('client','freelancer','fiverr_administrator') NOT NULL,
    display_picture   VARCHAR(255), -- URL/path to profile image
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    contact_number    VARCHAR(20);

);

-- Categories table: top-level classification for proposals
CREATE TABLE categories (
    category_id       INT AUTO_INCREMENT PRIMARY KEY,
    category_name     VARCHAR(100) NOT NULL UNIQUE,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Subcategories table: belongs to a category
CREATE TABLE subcategories (
    subcategory_id    INT AUTO_INCREMENT PRIMARY KEY,
    category_id       INT NOT NULL,
    subcategory_name  VARCHAR(100) NOT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_subcategories_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE CASCADE,
    CONSTRAINT uq_subcategory_per_category
        UNIQUE (category_id, subcategory_name) -- enforce uniqueness within a category
);

-- Proposals table: created by freelancers, classified under category + subcategory
CREATE TABLE proposals (
    proposal_id       INT AUTO_INCREMENT PRIMARY KEY,
    freelancer_id     INT NOT NULL,
    category_id       INT NOT NULL,
    subcategory_id    INT NOT NULL,
    title             VARCHAR(150) NOT NULL,
    description       TEXT NOT NULL,
    price             DECIMAL(10,2) NOT NULL,
    image_url         VARCHAR(255), -- main image or preview
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_proposals_freelancer
        FOREIGN KEY (freelancer_id) REFERENCES fiverr_clone_users(user_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_proposals_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_proposals_subcategory
        FOREIGN KEY (subcategory_id) REFERENCES subcategories(subcategory_id)
        ON DELETE CASCADE,
    CONSTRAINT chk_proposals_category_match
        CHECK (subcategory_id IS NOT NULL AND category_id IS NOT NULL)
);

-- Offers table: clients (and admins) send offers to proposals
CREATE TABLE offers (
    offer_id          INT AUTO_INCREMENT PRIMARY KEY,
    proposal_id       INT NOT NULL,
    client_id         INT NOT NULL, -- client or admin acting as client
    offer_details     TEXT NOT NULL,
    offered_price     DECIMAL(10,2) NOT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_offers_proposal
        FOREIGN KEY (proposal_id) REFERENCES proposals(proposal_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_offers_client
        FOREIGN KEY (client_id) REFERENCES fiverr_clone_users(user_id)
        ON DELETE CASCADE,
    CONSTRAINT uq_one_offer_per_client_proposal
        UNIQUE (proposal_id, client_id) -- prevent multiple offers from same client to one proposal
);
