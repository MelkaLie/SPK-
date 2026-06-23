import pickle
import pandas as pd

with open('model_bullying.pkl', 'rb') as f:
    model = pickle.load(f)

test_cases = [
    # [Bullied, Age, Sex, Attacked, Fighting, Lonely, Friends, Miss]
    [0, 12, 1, 0, 0, 1, 3, 0],  # Paling ringan
    [0, 14, 0, 0, 0, 1, 3, 0],  # Ringan perempuan
    [1, 14, 0, 0, 0, 2, 2, 1],  # Sedang
    [1, 15, 0, 5, 5, 3, 1, 5],  # Berat
    [1, 15, 0, 12, 10, 4, 0, 12], # Sangat Berat
]

labels = {0: "RINGAN", 1: "SEDANG", 2: "BERAT", 3: "SANGAT BERAT"}
columns = ["Bullied_on_school", "Custom_Age", "Sex",
           "Physically_attacked", "Physical_fighting",
           "Felt_lonely", "Close_friends", "Miss_school_no_permission"]

print("="*60)
for i, t in enumerate(test_cases):
    df = pd.DataFrame([t], columns=columns)
    pred = int(model.predict(df)[0])
    proba = model.predict_proba(df)[0]
    print(f"Test {i+1}: Prediksi = {pred} ({labels.get(pred,'?')})")
    print(f"         Probabilitas: {[round(p,3) for p in proba]}")
    print()
print("="*60)
