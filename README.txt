24/7 HOTEL RESERVATION SYSTEM
Technologies: HTML, CSS, JavaScript, PHP, MySQL, XAMPP

INSTALLATION (Windows / XAMPP)
1. Extract the hotel_reservation_system folder into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel.
3. Start Apache and MySQL.
4. Open http://localhost/phpmyadmin
5. Select Import, choose database.sql, and click Import.
6. Check config.php. Default XAMPP settings are host=localhost, user=root, blank password.
7. Open http://localhost/hotel_reservation_system/setup_admin.php
8. Create your moderator account. Use a strong password.
9. DELETE setup_admin.php after the moderator account is created.
10. Open http://localhost/hotel_reservation_system/

CUSTOMER USE
- Register a customer account.
- Log in.
- Choose room type, check-in date, check-in time, and 3/10/22-hour duration.
- Submit the reservation. The system assigns an available room.
- The booking appears as Pending until the moderator approves it.

MODERATOR USE
- Create the moderator account through setup_admin.php.
- Log in with that account.
- Approve/cancel/update booking status.
- Edit booking dates and duration.
- Update room prices.

INITIAL ROOM INVENTORY
10 Single Bedroom: S01-S10
3 Double Bedroom: D01-D03
5 Triple Bedroom: T01-T05
2 Deluxe Room: DX01-DX02
TOTAL: 20 rooms

INITIAL PRICES
Single: 3h ₱525, 10h ₱1,750, 22h ₱3,850
Double: 3h ₱600, 10h ₱2,000, 22h ₱4,400
Triple: 3h ₱675, 10h ₱2,250, 22h ₱4,950
Deluxe: 3h ₱750, 10h ₱2,500, 22h ₱5,500

IMPORTANT NOTES
- The hotel is shown as open 24 hours, every day.
- Availability is checked against overlapping date/time reservations.
- Pending and Approved reservations both block the selected room/time.
- This is a starter school project. Before public deployment, add CSRF protection,
  stronger validation, rate limiting, HTTPS, backups, and more detailed audit logs.
