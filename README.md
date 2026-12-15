# RetroGaming
DYNAMIC WEB DEVELOPMENT FRAMEWORK Project Yr 3

Gaming Capsule

Gaming Capsule is a retro gaming website developed for the Dynamic Web Development Framework module. It allows users to explore handheld consoles and discover the games associated with them. The project uses HTML, CSS, JavaScript, PHP and MySQL, with a design inspired by retro gaming.


Website Features
- Simple welcome page with a View Consoles button.
- Console catalogue using data from MySQL.
- Games page showing which consoles games are available on.
- Account page for user registration and login (in development).
- Retro-inspired design and consistent navigation.


How to Run
- Start WampServer and ensure Apache and MySQL are running.
- Place the project folder inside C:\wamp64\www\retrogaming.
- Import sql/schema.sql into a fresh gaming_capsule database using phpMyAdmin. Do not overwrite an existing database containing data you need.
- Check the database settings in db_connect.php.
- Create a virtual host named retrogaming and open http://retrogaming/, or visit http://localhost/retrogaming/.