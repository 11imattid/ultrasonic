import serial
import requests
ser = serial.Serial("COM",9600);#example
while True:
    data = ser.readLine().decode().strip()
    try:
        distance, zone = data.split(',')
        url = f"http://localhost/iot/insert.php?distance={distance}&zone={zone}"
        requests.get(url)
        print("sent" ,distance, zone)
    except:
        print("error")