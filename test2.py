# Importation des bibliothèques
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.linear_model import LinearRegression
from sklearn.metrics import mean_squared_error, r2_score
import matplotlib.pyplot as plt

# 1. Génération de données synthétiques (3 variables explicatives)
np.random.seed(42)
X = np.random.rand(100, 3) * 10  # 100 échantillons, 3 features
y = 2.5 * X[:,0] + 1.8 * X[:,1] - 0.7 * X[:,2] + np.random.normal(0, 1, 100)

# 2. Séparation des données (70% train, 30% test)
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.3, random_state=42)

# 3. Création et entraînement du modèle
model = LinearRegression()
model.fit(X_train, y_train)

# 4. Prédictions sur l'ensemble de test
y_pred = model.predict(X_test)

# 5. Évaluation du modèle
mse = mean_squared_error(y_test, y_pred)
r2 = r2_score(y_test, y_pred)

print(f"Coefficients: {model.coef_}")
print(f"Intercept: {model.intercept_}")
print(f"MSE: {mse:.2f}")
print(f"R²: {r2:.2f}")

# 6. Visualisation des résultats
plt.figure(figsize=(12, 5))

# Graphique 3D pour deux premières variables
ax = plt.subplot(121, projection='3d')
ax.scatter(X_test[:,0], X_test[:,1], y_test, c='blue', label='Valeurs réelles')
ax.scatter(X_test[:,0], X_test[:,1], y_pred, c='red', marker='x', label='Prédictions')
ax.set_xlabel('X1')
ax.set_ylabel('X2')
ax.set_zlabel('Y')
ax.legend()

# Graphique des résidus
plt.subplot(122)
residuals = y_test - y_pred
plt.scatter(y_pred, residuals)
plt.hlines(0, y_pred.min(), y_pred.max(), colors='red')
plt.xlabel('Prédictions')
plt.ylabel('Résidus')
plt.title('Analyse des résidus')

plt.tight_layout()
plt.show()