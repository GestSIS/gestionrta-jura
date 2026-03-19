import requests
import subprocess

# SIS Liste
sis_mapping = {
    "Test SIS": "test",
    "SIS Haute-Sorne": "hs",
    # "SIS 6/12": "612",
    # "SIS Baroche": "lb",
    # "SIS Basse-Allaine": "ba",
    # "SIS Calabri": "ca",
    # "SIS Clos du Doubs": "cdd",
    # "SIS Courtine": "lc",
    # "SIS FM Centre": "fmc",
    # "SIS FM Est": "fme",
    # "SIS FM Ouest": "fmo",
    # "SIS Haute-Ajoie Centre": "hac",
    # "SIS Haut-Plateau": "hp",
    # "SIS Mont-Terri": "mt",
    # "SIS Val-Terbi": "vt",
    # "SIS Vendline": "ve",
    # "CRISM": "crism",
}
# rta_api_url = "http://api.gestionrta-jura.ch/api/v2/"
# gestsis_api_url = "http://apis.gestsis.ch/api/v2/"
rta_api_url = "http://localhost:9091/api/v2/"
gestsis_api_url = "http://api:8000/api/v2/"

for sis_name, sis_key in sis_mapping.items():
    print(f"Generating token for {sis_name} ({sis_key})")
    res = subprocess.run(
        ["php", "artisan", "tokens:generate", str(1), sis_name], stdout=subprocess.PIPE
    )
    token = res.stdout.decode("UTF-8").strip().split(" ")[-1]
    print(f"Generated token: {token} END\n")
    # token = "64|5mx28S1z70I3gn6v5NN4KrXJiZRMCtFG3AGc9eSta3c50ff9"
    # print(f"Token to use {token}\n")

    print("Validating token")
    res = requests.get(
        rta_api_url + "demandes", headers={"Authorization": f"Bearer {token}"}
    )
    print(res.json())
    if res.status_code != 200:
        print(f"X Error validating token for {sis_name} ({sis_key})")
        exit(1)
    print(f"y Token validated for {sis_name} ({sis_key})\n")

    print("Setting RTA token in GestSIS")
    res = requests.post(
        gestsis_api_url + "rta-param",
        headers={
            "Authorization": "Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJpc3MiOiJHZXN0U0lTX0F1dGgiLCJhdWQiOiJHZXN0U0lTX0FQSSIsImlhdCI6MTc2NDc2NzgyMywibmJmIjoxNzY0NzY3ODEzLCJleHAiOjE3NjQ3OTY2MjMsImRhdGEiOnsiaWQiOjEsImFkbWluIjp0cnVlLCJ2YWxpZGF0ZWQiOnRydWUsInBzZXVkbyI6ImFkbWluIiwiZW1haWwiOiJ0ZXN0QGdtYWlsLmNvbSIsInBlcm1pc3Npb25zIjp7ImhzIjpbImFkbWluIl0sInRlc3QiOlsiYWRtaW4iXX0sIm1vYmlsZXMiOlsiaHMiLCJ0ZXN0Il0sInNhcGV1cnMiOnsiaHMiOjF9fX0.fATByLOTdxfKAp6-Y-yxquecYDJ8e-bVirBRFaIiz7qVjqAWRtDxXdMg2lkVOF4QATYXV6rKYaE_06JSBI1LZAl_W1iC7N7ginBbaTmhSmOuAwv21ePU2b3K612DYlEGLqEguHmXE7nRuDFt7CXFu1JP-N6FVcvLAtt350iDpek",
            "Sis-Key": sis_key,
        },
        data={"token": token},
    )
    if res.status_code != 200:
        print(f"x Error setting RTA token in GestSIS for {sis_name} ({sis_key})")
        print(res.text)
        exit(1)
    print(f" RTA token set in GestSIS for {sis_name} ({sis_key})\n")
