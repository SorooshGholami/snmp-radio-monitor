#!/bin/bash

ipvalidate='([1-9]?[0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])'

numbervalidate='^[0-9]+$'

emailvalidate="^[a-z0-9!#\$%&'*+/=?^_\`{|}~-]+(\.[a-z0-9!#$%&'*+/=?^_\`{|}~-]+)*@([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z0-9]([a-z0-9-]*[a-z0-9])?\$"

stringvalidate="^[a-zA-Z0-9]+$"

string_special_character_validate="^[a-zA-Z0-9.-_@]+$"
