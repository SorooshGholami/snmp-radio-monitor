#!/bin/bash

echo 'DELETE FROM Information WHERE `LastUpdate` < (NOW() - INTERVAL 7 DAY);' | mysql -uroot -p12345678 Device_Information;

echo 'DELETE FROM ip WHERE `timestamp` < (NOW() - INTERVAL 6 MONTH);' | mysql -uroot -p12345678 User_Information;


