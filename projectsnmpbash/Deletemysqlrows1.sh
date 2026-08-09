#!/bin/bash

echo 'delete from Chart where id < (select max(id) from Chart)-14 and cpuusage is not null and ramusagepercent is not null;' | mysql -uroot -p12345678 Device_Information;
