# PHP Mini Framework
 - What it is this: a training HTTP-framework in pure php.

## Requirements
 - Docker, Docker Compose

## Quick start
 - docker compose up -d\
 - curl http://localhost:8080/health

## Services / ports
 - 8080 — app (nginx), 3307 — MySQL, 8025 — Mailpit UI

## Structure
 - public/ — entry point, src/ — code, docker/ — env configs

## Tests
 - docker compose exec app ./vendor/bin/pest

## Sensors and Devices
You can track on your Sensors and Devices of Sensors. 
 - __Sensors__ are anything that can be measured and monitored for Devices. 
 - __Device__ is a piece of your equipment that needs to be monitored using sensors.
## _Request_ and _Response_ 
- For now __Request__ and __Response__:
- For Request Devices:
- ❯ curl -X GET http://localhost:8080/devices
- Get all devices
- ❯ curl -X POST http://localhost:8080/devices/create
- Create your new devices. Now I use postman for test and output data. This the structure of your device:
```
    name  - this name your Device,
    location - where found your Device(home or your industrial facility),
    status - your can leave the field empty. Default value is "active",
    owner  - Owner your devices. This may be you or your electric,
    taken_by - in case repairs are needed, who carries them out,
    created_at - automatically fills in the current time and date,
```
- ❯ curl -X GET http://localhost:8080/devices/{nameyourdevices}
- You can also search by name your devices. Also I will search by all name of table.
- For Request Sensors: