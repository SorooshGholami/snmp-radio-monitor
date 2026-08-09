#!/bin/bash

mysql -u root -p12345678 User_Information -e "DELETE FROM ip WHERE address LIKE '$1' AND timestamp > (now() - interval 5 minute)";
