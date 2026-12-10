CS3425 PHP bug hunt
-------------------
1. Put php_bughunt.zip in your classdb folder and unzip it there:
       unzip php_bughunt.zip
       chmod o+rx php_bughunt
       chmod o+r php_bughunt/*.php
   This creates the folder php_bughunt with login.php, main.php and debug.php.
2. Open https://classdb.it.mtu.edu/~yourusername/php_bughunt/login.php
   (replace yourusername with your own username).
3. Goal: Mary / Hello logs in and main.php says "Welcome Mary".
   Any other password must show the red error message.
There are 5 bugs. Fix one at a time, then test again.

Tip: test in a private window
   Chrome may fill in the login form for you, or keep you logged in
   from an earlier test. A private window starts clean: no saved
   passwords, no cookies, no old login. Close it and open a new one
   to start logged out again.
     Chrome:   Ctrl+Shift+N (Windows), Cmd+Shift+N (Mac)   "Incognito window"
     Edge:     Ctrl+Shift+N                                "InPrivate window"
     Firefox:  Ctrl+Shift+P (Windows), Cmd+Shift+P (Mac)   "Private Window"
     Safari:   Cmd+Shift+N                                 "Private Window"
