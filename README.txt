CÓMO USAR:

Tener activo un servidor SQL. Abrir y ejecutar el script "script.sql", por ejemplo en MySQL Workbench.

Abrir la carpeta PHP_FCT-main en un editor de código (por ejemplo Visual Studio Code) y validar el ejecutable PHP_FCT-main/php/php.exe en los ajustes del IDE si es necesario.

En el editor, abrir el archivo apache/Apache24/conf/httpd.conf y cambiar las siguientes líneas:

Línea 33: Editar con tu dirección absoluta a esta carpeta ".....PHP_FCT-main\apache\Apache24"
Línea 232: Editar con tu dirección IPV4, se puede comprobar utilizando el comando "ipconfig" en tu cmd
Línea 543: Editar con tu dirección absoluta a este archivo ".....PHP_FCT-main\php\php8apache2_4.dll"
Línea 545: Editar con tu dirección absoluta a esta carpeta ".....PHP_FCT-main\php"

En el editor, abrir el archivo php/php.ini y cambiar la siguiente línea:

Línea 758: Editar con tu dirección absoluta a esta carpeta ".....PHP_FCT-main\php\ext"

Abrir tu cmd:

Usar el comando "cd" para navegar a tu ruta absoluta a esta carpeta "...\Apache24\bin"
Usar el comando "httpd.exe -k install" para instalar el servidor Apache (después puedes usar "httpd.exe -k uninstall" para desinstalarlo)
Usar el comando "net start Apache2.4" para comenzar el servidor ("net stop Apache2.4" para detenerlo)

En el editor, abre el archivo python "library_client\library_client.py". Si hay un error sobre "requests":

Descarga e instala Python. Importante activar la casilla en el instalador para añadir Python an PATH.
En el editor, Ctrl + Mayusc + P y selecciona la opción para cambiar el intérprete de Python, selecciona el que acabas de instalar.
Click derecho en library_client.py para abrirlo en un terminal. Si da error usa el comando "pip install requests", debería funcionar.