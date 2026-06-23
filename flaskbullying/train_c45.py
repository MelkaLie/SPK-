import pandas as pd
import pickle
from sklearn.tree import DecisionTreeClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import classification_report

# =====================================================
# GANTI PATH INI sesuai lokasi file Bullying.csv kamu
# =====================================================
CSV_PATH = 'Bullying.csv'

df = pd.read_csv(CSV_PATH, sep=';')

# Encoding
df['Bullied_on_school'] = df['Diintimidasi'].map({'No': 0, 'Yes': 1})
df['Sex']               = df['Jenis kelamin'].map({'Male': 1, 'Female': 0})

age_map = {
    '11 years old or younger': 11, '12 years old': 12, '13 years old': 13,
    '14 years old': 14, '15 years old': 15, '16 years old': 16,
    '17 years old': 17, '18 years old or older': 18
}
df['Custom_Age'] = df['Usia anak'].map(age_map)

times_map = {
    '0 times': 0, '1 time': 1, '2 or 3 times': 2, '4 or 5 times': 4,
    '6 or 7 times': 6, '8 or 9 times': 8, '10 or 11 times': 10, '12 or more times': 12
}
df['Physically_attacked'] = df['Diserang'].map(times_map)
df['Physical_fighting']   = df['Berkelahi'].map(times_map)

lonely_map = {'Never': 1, 'Rarely': 2, 'Sometimes': 3, 'Most of the time': 4, 'Always': 4}
df['Felt_lonely'] = df['Kesepian'].map(lonely_map)

friends_map = {'0': 0, '1': 1, '2': 2, '3 or more': 3}
df['Close_friends'] = df['Teman dekat'].map(friends_map)

miss_map = {'0 days': 0, '1 or 2 days': 1, '3 to 5 days': 3, '6 to 9 days': 6, '10 or more days': 10}
df['Miss_school_no_permission'] = df['Bolos'].map(miss_map)

feature_cols = [
    'Bullied_on_school', 'Custom_Age', 'Sex',
    'Physically_attacked', 'Physical_fighting',
    'Felt_lonely', 'Close_friends', 'Miss_school_no_permission'
]

X = df[feature_cols]
y = df['Tingkat Risiko']

print("Distribusi data asli:")
print(y.value_counts().sort_index().to_dict())


X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42, stratify=y
)

# =====================================================
# C4.5 = DecisionTreeClassifier dengan criterion='entropy'

# =====================================================
model = DecisionTreeClassifier(
    criterion='entropy',        # C4.5 menggunakan Information Gain / Gain Ratio
    splitter='best',            # Pilih split terbaik di setiap node
    max_depth=10,               # Kedalaman pohon maksimal
    min_samples_split=10,       # Minimal sampel untuk split node
    min_samples_leaf=5,         # Minimal sampel di setiap daun
    class_weight='balanced',   
    random_state=42
)
model.fit(X_train, y_train)

# Evaluasi
y_pred = model.predict(X_test)
print("\nAkurasi:", round((y_pred == y_test).mean(), 4))
print(classification_report(y_test, y_pred, target_names=['Ringan','Sedang','Berat','Sangat Berat']))

# Test manual
print("Test Manual:")
labels = {0:'RINGAN', 1:'SEDANG', 2:'BERAT', 3:'SANGAT BERAT'}
tests = [
    [1, 14, 0, 4, 0, 4, 3, 0],
    [0, 11, 1, 0, 0, 1, 1, 0],
    [1, 14, 0, 2, 2, 3, 2, 1],
    [1, 15, 0, 5, 5, 4, 1, 5],
    [1, 15, 0, 12, 10, 4, 0, 10],
]
for i, t in enumerate(tests):
    df_t = pd.DataFrame([t], columns=feature_cols)
    pred = int(model.predict(df_t)[0])
    proba = model.predict_proba(df_t)[0]
    print(f"Test {i+1}: {pred} ({labels[pred]}) | {[round(p,3) for p in proba]}")

# Simpan model
with open('model_bullying.pkl', 'wb') as f:
    pickle.dump(model, f)

print("\n✅ Model C4.5 berhasil disimpan! Siap dipakai di app.py")
