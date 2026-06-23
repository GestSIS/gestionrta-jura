import sys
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
rta_api_url = "https://gestionrta-jura.ch/api/v2/"
gestsis_api_url = "https://apis.gestsis.ch/api/v2/"
rta_api_url = "http://localhost:9091/api/v2/"
gestsis_api_url = "http://api:8000/api/v2/"
if len(sys.argv) < 2:
    print("Usage: python gestsis_token_config.py <gestsis_token>")
    sys.exit(1)
gestsis_token = sys.argv[1]

for sis_name, sis_key in sis_mapping.items():
    print(f"Generating token for {sis_name} ({sis_key})")
    res = subprocess.run(
        ["php", "artisan", "tokens:generate", str(1), sis_name], stdout=subprocess.PIPE
    )
    token = res.stdout.decode("UTF-8").strip().split(" ")[-1]
    print(f"Generated token: {token} END\n")
    # token = "TODO"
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
        gestsis_api_url + "rta/param",
        headers={
            "Authorization": f"Bearer {gestsis_token}",
            "Sis-Key": sis_key,
        },
        data={"token": token},
    )
    if res.status_code != 200:
        print(f"x Error setting RTA token in GestSIS for {sis_name} ({sis_key})")
        print(res.text)
        exit(1)
    print(f" RTA token set in GestSIS for {sis_name} ({sis_key})\n")
