from flask import Flask, request, jsonify
import pickle
import pandas as pd
from flask_cors import CORS

# Inisialisasi Flask
app = Flask(__name__)
CORS(app)

# Load model
with open('model_bullying.pkl', 'rb') as f:
    model = pickle.load(f)

@app.route('/')
def home():
    return jsonify({"message": "API Prediksi Bullying aktif ✅"})

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json()
        
        # 1. Definisi FITUR sesuai urutan saat TRAINING model .pkl Anda
        # Pastikan urutan di bawah ini SAMA PERSIS dengan saat Anda melakukan model.fit()
        feature_order = [
            "Bullied_on_school", 
            "Custom_Age", 
            "Sex", 
            "Physically_attacked", 
            "Physical_fighting", 
            "Felt_lonely", 
            "Close_friends", 
            "Miss_school_no_permission"
        ]

        # 2. Ambil data dari request dengan urutan yang sama
        input_values = [
            data.get('Pernah diintimidasi diSekolah dalam 12 bulan terakhir', 0),
            data.get('Usia siswa', 0),
            data.get('Jenis kelamin', 0),
            data.get('Pernah diserang secara fisik', 0),
            data.get('Pernah berkelahi secara Fisik', 0),
            data.get('Merasa Kesepian', 0),
            data.get('Jumlah Teman Dekat', 0),
            data.get('Tidak Masuk Sekolah Tanpa Izin', 0)
        ]

        # Membuat DataFrame untuk prediksi
        features = pd.DataFrame([input_values], columns=feature_order)
        
        # DEBUG: Print ke terminal agar Anda bisa lihat angka yang masuk
        print("Data yang diproses model:", features)

        # 3. Jalankan Prediksi
        pred = int(model.predict(features)[0])
        
        # Status Labeling
        status_label = {0: "RINGAN", 1: "SEDANG", 2: "BERAT", 3: "SANGAT BERAT"}

        return jsonify({
            "prediction": pred,
            "status": status_label.get(pred, "TIDAK DIKETAHUI")
        })

    except Exception as e:
        print("Error:", str(e))
        return jsonify({"error": str(e)})

if __name__ == '__main__':
    app.run(debug=True)