CREATE DATABASE IF NOT EXISTS project_1 ;
USE project_1 ;
CREATE TABLE IF NOT EXISTS table_project_1 
(
    id int AUTO_INCREMENT PRIMARY KEY ,
    name_table VARCHAR(255) NOT NULL ,
    description_table VARCHAR(255) NOT NULL 
);

INSERT INTO table_project_1 (name_table , description_table) VALUES
                           ('badr' , 'he is a loyal soldier for him self') ,
                           ('locas' , 'loyal soldier') ;