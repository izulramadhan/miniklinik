-- 1.	Total biaya kunjungan per pasien, hanya menampilkan pasien dengan total biaya lebih dari 1.000.000.

SELECT p.nama, SUM(k.biaya) AS Total_Biaya FROM kunjungan AS k
LEFT JOIN pasien AS p ON p.id = k.pasien_id
GROUP BY k.pasien_id
HAVING SUM(k.biaya) > 1000000
ORDER BY Total_Biaya DESC ;

-- 2.	5 diagnosis terbanyak pada bulan ini, beserta jumlahnya.

SELECT d.kode AS Kode, d.nama AS Diagnosa, COUNT(k.id) AS Jumlah  FROM kunjungan AS k
LEFT JOIN diagnosis AS d ON k.diagnosis = d.id
WHERE MONTH(k.tanggal) = MONTH(NOW()) AND YEAR(k.tanggal) = YEAR(NOW())
GROUP BY d.`id` ORDER BY COUNT(k.id) DESC LIMIT 5;
