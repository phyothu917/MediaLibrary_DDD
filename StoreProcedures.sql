-- =========================================
-- VIEW: CATALOG
-- =========================================

CREATE OR REPLACE VIEW view_catalog AS
SELECT
    m.media_id,
    m.title,
    m.img,
    m.format,
    m.year,
    g.genre,
    mt.category
FROM Media m
JOIN Genres g
    ON m.genre_id = g.genre_id
JOIN Media_Types mt
    ON m.media_types_id = mt.media_types_id;



-- =========================================
-- VIEW: RANDOM
-- =========================================

CREATE OR REPLACE VIEW view_random AS
SELECT
    media_id,
    title,
    category,
    img
FROM view_catalog
ORDER BY RAND()
LIMIT 4;



-- =========================================
-- VIEW: ITEM DETAIL
-- =========================================

CREATE OR REPLACE VIEW view_item_detail AS
SELECT
    m.media_id,
    m.title,
    m.img,
    m.format,
    m.year,
    mt.category,
    g.genre,
    b.publisher,
    b.isbn,
    p.fullname,
    r.role
FROM Media m

JOIN Genres g
    ON m.genre_id = g.genre_id

JOIN Media_Types mt
    ON m.media_types_id = mt.media_types_id

LEFT JOIN Books b
    ON m.media_id = b.media_id

LEFT JOIN Media_People mp
    ON m.media_id = mp.media_id

LEFT JOIN People p
    ON mp.people_id = p.people_id

LEFT JOIN Role r
    ON mp.role_id = r.role_id;



-- =========================================
-- PROCEDURE: GET FORMATS BY CATEGORY
-- =========================================

DROP PROCEDURE IF EXISTS sp_get_formats_by_category;

DELIMITER $$

CREATE PROCEDURE sp_get_formats_by_category (
    IN p_category VARCHAR(100)
)
BEGIN
    SELECT DISTINCT
        LOWER(category) AS category,
        format
    FROM view_catalog
    WHERE
        p_category IS NULL
        OR LOWER(category) = LOWER(p_category)
    ORDER BY category, format;
END$$

DELIMITER ;



-- =========================================
-- PROCEDURE: GET GENRES BY CATEGORY
-- =========================================

DROP PROCEDURE IF EXISTS sp_get_genres_by_category;

DELIMITER $$

CREATE PROCEDURE sp_get_genres_by_category (
    IN p_category VARCHAR(100)
)
BEGIN
    SELECT DISTINCT
        LOWER(category) AS category,
        genre
    FROM view_catalog
    WHERE
        p_category IS NULL
        OR LOWER(category) = LOWER(p_category)
    ORDER BY category, genre;
END$$

DELIMITER ;



-- =========================================
-- PROCEDURE: GET FULL CATALOG
-- =========================================

DROP PROCEDURE IF EXISTS sp_get_full_catalog;

DELIMITER $$

CREATE PROCEDURE sp_get_full_catalog (
    IN p_limit  INT,
    IN p_offset INT
)
BEGIN
    DECLARE v_limit  BIGINT;
    DECLARE v_offset INT;

    SET v_limit  = IFNULL(p_limit, 18446744073709551615);
    SET v_offset = IFNULL(p_offset, 0);

    SELECT
        media_id,
        title,
        category,
        img
    FROM view_catalog
    ORDER BY
        REPLACE(
            REPLACE(
                REPLACE(title, 'The ', ''),
            'An ', ''),
        'A ', '')
    LIMIT v_limit OFFSET v_offset;
END$$

DELIMITER ;



-- =========================================
-- PROCEDURE: GET CATALOG
-- =========================================

DROP PROCEDURE IF EXISTS sp_get_catalog;

DELIMITER $$

CREATE PROCEDURE sp_get_catalog (
    IN p_category VARCHAR(100),
    IN p_limit    INT,
    IN p_offset   INT
)
BEGIN
    SELECT
        media_id,
        title,
        category,
        img
    FROM view_catalog
    WHERE
        (
            p_category IS NULL
            OR LOWER(category) = LOWER(p_category)
        )
    ORDER BY
        REPLACE(
            REPLACE(
                REPLACE(title, 'The ', ''),
            'An ', ''),
        'A ', '')
    LIMIT p_limit OFFSET p_offset;
END$$

DELIMITER ;



-- =========================================
-- PROCEDURE: SEARCH CATALOG
-- =========================================

DROP PROCEDURE IF EXISTS sp_search_catalog;

DELIMITER $$

CREATE PROCEDURE sp_search_catalog (
    IN p_search   VARCHAR(255),
    IN p_category VARCHAR(100),
    IN p_limit    INT,
    IN p_offset   INT
)
BEGIN
    SELECT DISTINCT
        vc.media_id,
        vc.title,
        vc.category,
        vc.img
    FROM view_catalog vc
    WHERE
        (
            p_search IS NULL
            OR p_search = ''
            OR vc.title LIKE CONCAT('%', p_search, '%')
            OR EXISTS (
                SELECT 1
                FROM Media_People mp
                JOIN People p
                    ON p.people_id = mp.people_id
                WHERE
                    mp.media_id = vc.media_id
                    AND p.fullname LIKE CONCAT('%', p_search, '%')
            )
        )
        AND (
            p_category IS NULL
            OR LOWER(vc.category) = LOWER(p_category)
        )
    ORDER BY
        REPLACE(
            REPLACE(
                REPLACE(vc.title, 'The ', ''),
            'An ', ''),
        'A ', '')
    LIMIT p_limit OFFSET p_offset;
END$$

DELIMITER ;



-- =========================================
-- PROCEDURE: GET ITEM FULL DETAIL
-- =========================================

DROP PROCEDURE IF EXISTS sp_get_item_full_detail;

DELIMITER $$

CREATE PROCEDURE sp_get_item_full_detail (
    IN p_media_id INT
)
BEGIN
    SELECT
        media_id,
        title,
        category,
        img,
        format,
        year,
        genre,
        publisher,
        isbn
    FROM view_item_detail
    WHERE media_id = p_media_id
    LIMIT 1;

    SELECT
        fullname,
        role
    FROM view_item_detail
    WHERE media_id = p_media_id;
END$$

DELIMITER ;

/** 2 */
DROP PROCEDURE IF EXISTS sp_get_item_full_detail;

DELIMITER $$

CREATE PROCEDURE sp_get_item_full_detail(IN p_media_id INT)
BEGIN

    SELECT
        m.media_id,
        m.title,
        m.img,
        m.format,
        m.year,
        mt.category,
        g.genre,
        b.publisher,
        b.isbn,

        GROUP_CONCAT(
            DISTINCT CONCAT(r.role, ':', p.fullname)
            SEPARATOR '|'
        ) AS people

    FROM Media m

    JOIN Genres g
        ON m.genre_id = g.genre_id

    JOIN Media_Types mt
        ON m.media_types_id = mt.media_types_id

    LEFT JOIN Books b
        ON m.media_id = b.media_id

    LEFT JOIN Media_People mp
        ON m.media_id = mp.media_id

    LEFT JOIN People p
        ON mp.people_id = p.people_id

    LEFT JOIN Role r
        ON mp.role_id = r.role_id

    WHERE m.media_id = p_media_id

    GROUP BY
        m.media_id,
        m.title,
        m.img,
        m.format,
        m.year,
        mt.category,
        g.genre,
        b.publisher,
        b.isbn;

END $$

DELIMITER ;
-- =========================================
-- PROCEDURE: SEARCH CATALOG COUNT
-- =========================================

DROP PROCEDURE IF EXISTS sp_search_catalog_count;

DELIMITER $$

CREATE PROCEDURE sp_search_catalog_count (
    IN p_search   VARCHAR(255),
    IN p_category VARCHAR(100)
)
BEGIN
    SELECT COUNT(DISTINCT vc.media_id) AS total
    FROM view_catalog vc
    WHERE
        (
            p_search IS NULL
            OR p_search = ''
            OR vc.title LIKE CONCAT('%', p_search, '%')
            OR EXISTS (
                SELECT 1
                FROM Media_People mp
                JOIN People p
                    ON p.people_id = mp.people_id
                WHERE
                    mp.media_id = vc.media_id
                    AND p.fullname LIKE CONCAT('%', p_search, '%')
            )
        )
        AND (
            p_category IS NULL
            OR LOWER(vc.category) = LOWER(p_category)
        );
END$$

DELIMITER ;



-- =========================================
-- INDEXES
-- =========================================

CREATE INDEX idx_media_title
ON Media(title);

CREATE INDEX idx_people_fullname
ON People(fullname);

CREATE INDEX idx_media_types_category
ON Media_Types(category);

-- =========================================
-- Create User
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_create_user(
    IN p_username VARCHAR(100),
    IN p_email VARCHAR(150),
    IN p_password_hash VARCHAR(255)
)
BEGIN
    INSERT INTO users (
        username,
        email,
        password_hash
    )
    VALUES (
        p_username,
        p_email,
        p_password_hash
    );
END $$

DELIMITER ;

-- =========================================
-- Find User By Email
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_find_user_by_email(
    IN p_email VARCHAR(150)
)
BEGIN
    SELECT 
    id,
    username,
    email,
    password_hash,
    role
FROM users
WHERE email = p_email
LIMIT 1;
END $$

DELIMITER ;

-- =========================================
-- Get User By Id
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_get_user_by_id(
    IN p_id INT
)
BEGIN
    SELECT id, username, email
    FROM users
    WHERE id = p_id
    LIMIT 1;
END $$

DELIMITER ;


-- =========================================
-- Get All User
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_get_all_users(
    IN p_limit INT,
    IN p_offset INT
)
BEGIN
    IF p_limit IS NULL THEN
        SELECT
            user_id,
            username,
            email,
            created_at
        FROM users
        ORDER BY user_id DESC;
    ELSE
        SELECT
            user_id,
            username,
            email,
            created_at
        FROM users
        ORDER BY user_id DESC
        LIMIT p_limit OFFSET p_offset;
    END IF;
END $$

DELIMITER ;

-- =========================================
-- Count All User
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_count_users()
BEGIN
    SELECT COUNT(*) FROM users;
END $$

DELIMITER ;


-- =========================================
-- Upate User
-- =========================================
DELIMITER //

CREATE PROCEDURE sp_update_user(
    IN p_id INT,
    IN p_username VARCHAR(100),
    IN p_email VARCHAR(150)
)
BEGIN
    UPDATE users
    SET
        username = p_username,
        email = p_email
    WHERE id = p_id;
END //

DELIMITER ;

-- =========================================
-- Delete User
-- =========================================
DELIMITER //

CREATE PROCEDURE sp_delete_user(
    IN p_id INT
)
BEGIN
    DELETE FROM users
    WHERE id = p_id;
END //

DELIMITER ;

-- =========================================
-- Create Catalog Item
-- =========================================
DELIMITER //

CREATE PROCEDURE sp_create_catalog(
    IN p_title VARCHAR(255),
    IN p_category VARCHAR(100),
    IN p_year INT
)
BEGIN
    INSERT INTO catalog (title, category, year)
    VALUES (p_title, p_category, p_year);
END //

DELIMITER ;

-- =========================================
-- Update Catalog Item
-- =========================================
DELIMITER //

CREATE PROCEDURE sp_update_catalog(
    IN p_id INT,
    IN p_title VARCHAR(255),
    IN p_category VARCHAR(100),
    IN p_year INT
)
BEGIN
    UPDATE catalog
    SET
        title = p_title,
        category = p_category,
        year = p_year
    WHERE id = p_id;
END //

DELIMITER ;

-- =========================================
-- Create Reservation
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_create_reservation(
    IN p_user_id INT,
    IN p_media_id INT
)
BEGIN
    IF EXISTS (
        SELECT 1 FROM reservations
        WHERE user_id = p_user_id
        AND media_id = p_media_id
        AND status IN ('PENDING','APPROVED')
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Reservation already exists';
    ELSE
        INSERT INTO reservations (user_id, media_id, status, pending_at)
        VALUES (p_user_id, p_media_id, 'PENDING', NOW());

        SELECT 'SUCCESS' AS result;
    END IF;
END;

DELIMITER ;

-- =========================================
-- Get User Reservation
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_get_user_reservations(
    IN p_user_id INT
)
BEGIN
    SELECT
        r.reservation_id,
        r.media_id,
        m.title AS media_title,
        r.status,
        r.created_at,
        r.pending_at,
        r.approved_at,
        r.rejected_at,
        r.paid_at,

        a.username AS approved_by_name,
        b.username AS rejected_by_name

    FROM reservations r
    JOIN media m ON m.media_id = r.media_id
    LEFT JOIN users a ON a.id = r.approved_by
    LEFT JOIN users b ON b.id = r.rejected_by

    WHERE r.user_id = p_user_id
    ORDER BY r.created_at DESC;
END;

DELIMITER ;

-- =========================================
-- Get Pending Reservation for Admin
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_get_pending_reservations()
BEGIN
    SELECT
        r.reservation_id,
        u.username,
        m.title AS media_title,
        r.created_at,
        r.pending_at
    FROM reservations r
    JOIN users u ON u.id = r.user_id
    JOIN media m ON m.media_id = r.media_id
    WHERE r.status = 'PENDING'
    ORDER BY r.created_at DESC;
END;

DELIMITER ;

-- =========================================
-- Approve Reservation
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_approve_reservation(
    IN p_reservation_id INT,
    IN p_admin_id INT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM reservations
        WHERE reservation_id = p_reservation_id
        AND status = 'PENDING'
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Only pending reservations can be approved';
    ELSE
        UPDATE reservations
        SET
            status = 'APPROVED',
            approved_by = p_admin_id,
            approved_at = NOW()
        WHERE reservation_id = p_reservation_id;
    END IF;
END;

DELIMITER ;

-- =========================================
-- Reject Reservation
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_reject_reservation(
    IN p_reservation_id INT,
    IN p_admin_id INT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM reservations
        WHERE reservation_id = p_reservation_id
        AND status = 'PENDING'
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Only pending reservations can be rejected';
    ELSE
        UPDATE reservations
        SET
            status = 'REJECTED',
            rejected_by = p_admin_id,
            rejected_at = NOW()
        WHERE reservation_id = p_reservation_id;
    END IF;
END;

DELIMITER ;

-- =========================================
-- Get Reservation History for Admin
-- =========================================
DELIMITER $$

CREATE PROCEDURE sp_get_reservation_history()
BEGIN
    SELECT
        r.reservation_id,
        u.username,
        m.title,

        r.status,
        r.created_at,

        r.approved_by,
        r.approved_at,

        r.rejected_by,
        r.rejected_at,

        r.paid_at

    FROM reservations r
    JOIN users u ON u.id = r.user_id
    JOIN media m ON m.media_id = r.media_id

    WHERE r.status IN ('APPROVED','REJECTED','PAID')

    ORDER BY r.created_at DESC;
END$$

DELIMITER ;

-- =========================================
-- Update Reservation
-- =========================================
DELIMITER //

CREATE PROCEDURE sp_update_reservation (
    IN p_reservation_id INT,
    IN p_admin_id INT,
    IN p_status VARCHAR(20)
)
BEGIN
    UPDATE reservations
    SET status = p_status,
        updated_by = p_admin_id,
        updated_at = NOW()
    WHERE reservation_id = p_reservation_id;
END //

DELIMITER ;