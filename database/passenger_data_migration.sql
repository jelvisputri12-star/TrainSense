-- TrainSense Passenger Data migration. Jalankan sekali pada mrtsense_db.
-- Foreign key mengacu pada stations.id (sesuai Station Management saat ini).
CREATE TABLE IF NOT EXISTS passenger_records (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    -- Match the exact integer type/UNSIGNED attribute of stations.id.
    station_id INT UNSIGNED NOT NULL,
    record_date DATE NOT NULL,
    record_time TIME NOT NULL,
    passengers_in INT UNSIGNED NOT NULL,
    passengers_out INT UNSIGNED NOT NULL,
    notes VARCHAR(500) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_passenger_station_datetime (station_id, record_date, record_time),
    KEY idx_passenger_date (record_date),
    CONSTRAINT fk_passenger_station FOREIGN KEY (station_id) REFERENCES stations(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
