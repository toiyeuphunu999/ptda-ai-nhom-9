UPDATE books
SET cover = CONCAT('/assets/images/books/', slug, '.jpg')
WHERE cover IS NULL OR TRIM(cover) = '';
