from flask import Flask, request, jsonify
from torchvision import transforms
from PIL import Image
import torch
import torch.nn as nn
from torchvision.models import resnet101
import io

# Initialize Flask app
app = Flask(__name__)

# Use GPU if available
device = torch.device("cuda" if torch.cuda.is_available() else "cpu")


# === TRANSFORMATIONS ===

common_transform = transforms.Compose([
    transforms.Resize((320, 320)),
    transforms.ToTensor(),
    transforms.Normalize(mean=[0.485, 0.456, 0.406],
                         std=[0.229, 0.224, 0.225])
])


# === MODEL LOADER FUNCTIONS ===

def load_resnet101_model(model_path, num_classes):
    model = resnet101(pretrained=False)

    num_ftrs = model.fc.in_features
    model.fc = nn.Sequential(
        nn.Linear(num_ftrs, 512),
        nn.ReLU(),
        nn.Dropout(0.5),
        nn.Linear(512, num_classes)
    )

    model.load_state_dict(torch.load(model_path, map_location=device))
    model.to(device)
    model.eval()
    return model


# === LOAD MODELS ===
classification_model = load_resnet101_model('Chest_Disease_Classification_Model.pth', num_classes=6)


# === HELPER FUNCTION TO PREDICT ===

def predict_image(model, image, threshold=0.60):
    image = Image.open(image).convert('RGB')
    image = common_transform(image).unsqueeze(0).to(device)
    with torch.no_grad():
        outputs = model(image)
        probabilities = torch.nn.functional.softmax(outputs, dim=1)
        max_prob, predicted = torch.max(probabilities, 1)
        
    confidence = max_prob.item()
    confidence = round(max_prob.item(), 4)
    if confidence < threshold:
        return None, confidence  # If confidence is low, return pridiction as None and confidence score
    
    return predicted.item(), confidence


# === Labels ===


CLASSIFICATION_LABELS = {
    0: 'Covid-19',
    1: 'Emphysema',
    2: 'Normal',
    3: 'Pneumonia-Bacterial',
    4: 'Pneumonia-Viral',
    5: 'Tuberculosis',
}



# === CLASSIFICATION DESCRIPTIONS ===


CLASSIFICATION_DESCRIPTIONS = {
    0: "COVID-19 is a contagious viral respiratory disease caused by SARS-CoV-2 that can range from mild flu-like symptoms to severe pneumonia and breathing complications. Treatment focuses on supportive care, antiviral medications in high-risk cases, oxygen therapy when needed, and preventive vaccination to reduce severity and transmission.",

    1: "Emphysema is a chronic lung disease characterized by irreversible damage to the air sacs (alveoli), leading to reduced oxygen exchange and progressive shortness of breath. Although the structural damage cannot be reversed, treatment includes smoking cessation, bronchodilators, pulmonary rehabilitation, oxygen therapy, and lifestyle management to control symptoms.",

    2: "Normal indicates a chest X-ray without visible signs of infection, inflammation, lung collapse, or abnormal fluid accumulation in the lungs or surrounding structures. No medical treatment is required, but clinical correlation is recommended if symptoms persist despite normal radiographic findings.",

    3: "Bacterial pneumonia is a lung infection caused by bacteria that leads to inflammation, consolidation, fever, productive cough, and difficulty breathing. It is typically treated with appropriate antibiotic therapy, supportive care, hydration, and oxygen supplementation in moderate to severe cases.",

    4: "Viral pneumonia is a respiratory infection caused by viruses that results in lung inflammation, cough, fever, fatigue, and diffuse infiltrates on chest imaging. Management primarily involves supportive care, rest, hydration, oxygen therapy if required, and antiviral medications in specific cases.",

    5: "Tuberculosis is a contagious bacterial infection caused by Mycobacterium tuberculosis that primarily affects the lungs and may cause chronic cough, weight loss, fever, and night sweats. Treatment requires a prolonged course of combination antibiotic therapy under medical supervision to ensure complete recovery and prevent drug resistance."
}



 
# Add more when trained model are available

# === ROUTES ===

@app.route('/predict/classification', methods=['POST'])
def predict_classification():
    if 'image' not in request.files:
        return jsonify({'error': 'No image provided'}), 400

    image = request.files['image']
    prediction, confidence  = predict_image(classification_model, image, threshold=0.60)

    if prediction is None:
        return jsonify({
            'prediction': 'Unknown',
            'description': 'The model confidence is low. Please upload a clearer chest X-ray image.',
            'confidence': confidence
        })

    class_name = CLASSIFICATION_LABELS.get(prediction, "Unknown")
    description = CLASSIFICATION_DESCRIPTIONS.get(prediction, "No description available.")

    return jsonify({
        'prediction': class_name,
        'description': description,
        'confidence': round(confidence, 2)
    })


# === MAIN ===

if __name__ == '__main__':
    app.run(debug=True)
