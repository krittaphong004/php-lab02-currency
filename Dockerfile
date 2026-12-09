FROM php:8.3-apache

# คัดลอกไฟล์ทั้งหมดไปยังโฟลเดอร์เว็บของ Apache
COPY . /var/www/html/

# ตั้งค่าให้รองรับ Port ของ Render (Default 80 หรือตามตัวแปร $PORT)
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# เปิดใช้งาน Apache
CMD ["apache2-foreground"]