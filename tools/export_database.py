import os
import mysql.connector
import pandas as pd

# --------------------------------------------------
# 1. Create the database export folder
# --------------------------------------------------

project_folder = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
export_folder = os.path.join(project_folder, "database")

os.makedirs(export_folder, exist_ok=True)

# --------------------------------------------------
# 2. Connect to MySQL
# --------------------------------------------------

try:
    connection = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",              # Add password if your MySQL has one
        database="vehicle_assist",  # Change this if your database has another name
        port = 3307
    )

    print("Connected to MySQL successfully.")
    print("Database: vehicle_assist")
    print()

    # --------------------------------------------------
    # 3. Get all tables from the selected database
    # --------------------------------------------------

    cursor = connection.cursor()
    cursor.execute("SHOW TABLES")

    tables = cursor.fetchall()

    if not tables:
        print("No tables found in the database.")

    # --------------------------------------------------
    # 4. Export every table as a CSV file
    # --------------------------------------------------

    for table in tables:
        table_name = table[0]

        try:
            query = f"SELECT * FROM `{table_name}`"

            dataframe = pd.read_sql(query, connection)

            csv_file = os.path.join(
                export_folder,
                f"{table_name}.csv"
            )

            dataframe.to_csv(csv_file, index=False, encoding="utf-8-sig")

            print(f"Exported: {table_name}.csv")

        except Exception as error:
            print(f"Could not export table {table_name}: {error}")

    cursor.close()
    connection.close()

    print()
    print("Database export completed successfully.")
    print(f"CSV files are saved in: {export_folder}")

except mysql.connector.Error as error:
    print("Database connection failed.")
    print("Error:", error)