import numpy as np
from sklearn.ensemble import RandomForestClassifier
from sklearn.preprocessing import StandardScaler

class SimplePredictor:
    def __init__(self):
        self.model = RandomForestClassifier()
        self.scaler = StandardScaler()
        self.is_trained = False

    def train_demo_model(self):
        # Générer des données factices
        X = np.random.randn(100, 4)
        y = np.random.randint(0, 2, 100)
        
        # Entraîner scaler et modèle
        self.scaler.fit(X)
        X_scaled = self.scaler.transform(X)
        self.model.fit(X_scaled, y)
        
        self.is_trained = True

    def predict(self, features):
        if not self.is_trained:
            self.train_demo_model()
        
        features_array = np.array(features).reshape(1, -1)
        features_scaled = self.scaler.transform(features_array)
        
        prediction = self.model.predict(features_scaled)[0]
        confidence = max(self.model.predict_proba(features_scaled)[0])
        
        return {"prediction": int(prediction), "confidence": float(confidence)}