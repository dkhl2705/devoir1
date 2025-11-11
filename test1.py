# Importation des bibliothèques
import numpy as np
import matplotlib.pyplot as plt
from sklearn.linear_model import LinearRegression
from sklearn.metrics import mean_squared_error, r2_score

# 1. Génération de données aléatoires
np.random.seed(42)
X = 2 * np.random.rand(100, 1)  # 100 valeurs entre 0 et 2
y = 3 + 1.5 * X + np.random.randn(100, 1)  # Relation linéaire avec bruit

# 2. Création du modèle
model = LinearRegression()

# 3. Entraînement du modèle
model.fit(X, y)

# 4. Prédictions
X_new = np.array([[0], [2]])  # Points extrêmes pour la ligne de régression
y_pred = model.predict(X_new)

# 5. Visualisation
plt.figure(figsize=(10,6))
plt.scatter(X, y, color='blue', label='Données réelles')
plt.plot(X_new, y_pred, 'r-', linewidth=2, label='Prédictions')
plt.title('Régression Linéaire Simple')
plt.xlabel('Variable X')
plt.ylabel('Variable y')
plt.legend()
plt.grid(True)
plt.show()

# 6. Évaluation du modèle
y_hat = model.predict(X)
print(f"Coefficient (pente): {model.coef_[0][0]:.2f}")
print(f"Interception: {model.intercept_[0]:.2f}")
print(f"Erreur quadratique moyenne (MSE): {mean_squared_error(y, y_hat):.2f}")
print(f"Score R²: {r2_score(y, y_hat):.2f}")