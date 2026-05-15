"""
============================================================
etl/config.py
------------------------------------------------------------
Configuration centralisee pour tous les scripts Python.
Toute modification de credentials se fait UNIQUEMENT ici.
============================================================
"""

# ===== Base de donnees cible (Data Warehouse) =====
DB_CONFIG = {
    "host":     "127.0.0.1",
    "user":     "root",
    "password": "",
    "database": "helios_db",
    "port":     3307,
}

# ===== Sources de donnees brutes =====
SOURCE1_CONFIG = {
    "host":     "127.0.0.1",
    "user":     "root",
    "password": "",
    "database": "helios_raw",
    "port":     3307,
}

SOURCE2_CONFIG = {
    "host":     "127.0.0.1",
    "user":     "root",
    "password": "",
    "database": "helios_raw_2",
    "port":     3307,
}

# ===== Parametres ETL =====
ETL_CONNECT_TIMEOUT = 5

# ===== Parametres ML =====
ML_RANDOM_STATE = 42
ML_N_CLUSTERS = 4
