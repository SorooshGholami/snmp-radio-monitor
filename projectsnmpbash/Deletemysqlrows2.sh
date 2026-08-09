#!/bin/bash

echo 'DELETE FROM Chart WHERE bellnumber is not null;' | mysql -uroot -p12345678 Device_Information; 
