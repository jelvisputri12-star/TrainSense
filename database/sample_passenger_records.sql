-- TrainSense DEMO DATA (opsional, jalankan manual hanya untuk pengujian)
-- Membutuhkan setidaknya satu stasiun yang sudah ada.
-- Menggunakan station pertama; tidak membuat/mengubah/menghapus data stasiun.
-- Contoh untuk dua Senin terakhir agar halaman Prediction memiliki histori.
INSERT INTO passenger_records
    (station_id, record_date, record_time, passengers_in, passengers_out, notes)
SELECT s.id, CURDATE() - INTERVAL 7 DAY, '07:00:00', 120, 85, 'DEMO DATA - jam sibuk pagi'
FROM stations s ORDER BY s.id LIMIT 1;

INSERT INTO passenger_records
    (station_id, record_date, record_time, passengers_in, passengers_out, notes)
SELECT s.id, CURDATE() - INTERVAL 7 DAY, '08:00:00', 160, 110, 'DEMO DATA - jam sibuk pagi'
FROM stations s ORDER BY s.id LIMIT 1;

INSERT INTO passenger_records
    (station_id, record_date, record_time, passengers_in, passengers_out, notes)
SELECT s.id, CURDATE() - INTERVAL 14 DAY, '07:00:00', 100, 75, 'DEMO DATA - sampel historis'
FROM stations s ORDER BY s.id LIMIT 1;

INSERT INTO passenger_records
    (station_id, record_date, record_time, passengers_in, passengers_out, notes)
SELECT s.id, CURDATE() - INTERVAL 14 DAY, '08:00:00', 140, 95, 'DEMO DATA - sampel historis'
FROM stations s ORDER BY s.id LIMIT 1;
