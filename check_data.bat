@echo off
C:\xampp\mysql\bin\mysql -u root -e "USE skilla; SELECT COUNT(*) as total FROM provincias; SELECT COUNT(*) as total FROM categorias; SELECT COUNT(*) as total FROM habilidades;"