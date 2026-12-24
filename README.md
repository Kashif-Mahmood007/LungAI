# LungAI: Six-Class Chest X-ray Classification

LungAI classifies a chest X-ray into one of six conditions: **COVID-19, emphysema, normal, bacterial pneumonia, viral pneumonia and tuberculosis**. The project compares six CNN architectures under one training setup and serves the best model, a ResNet-101 fine-tuned in two phases, through a Flask web application.

> **Research prototype.** LungAI is built for research and education. It is not a medical device, has not been clinically validated, and must not be used for diagnosis. Every result in the app carries this notice.

![LungAI web interface](assets/main.png)

## Highlights

- Six architectures compared under the same preprocessing and hyperparameters: ResNet-50, ResNet-101, EfficientNet-B0, EfficientNet-B2, ConvNeXt-Tiny and ConvNeXt-Small.
- Two-phase transfer learning for ResNet-101: frozen ImageNet backbone first, then full fine-tuning with separate learning rates.
- Flask REST API and web interface: upload a chest X-ray, get the predicted class, a confidence score and a short description.
- Predictions with a confidence below 0.60 are returned as **"Unknown"** instead of a forced label.

## Results (held-out test set)

| Model | Accuracy (%) | Macro precision (%) | Macro recall (%) | Macro F1 (%) |
|---|---|---|---|---|
| EfficientNet-B0 | 82.82 | 84.42 | 82.87 | 81.89 |
| ResNet-50 | 87.36 | 88.15 | 87.33 | 86.88 |
| EfficientNet-B2 | 87.75 | 87.97 | 87.58 | 87.53 |
| ResNet-101 | 88.14 | 88.66 | 88.10 | 87.73 |
| ConvNeXt-Tiny | 88.47 | 89.46 | 88.41 | 88.07 |
| ConvNeXt-Small | 89.97 | 90.36 | 89.81 | 89.82 |
| **ResNet-101, two-phase transfer learning (deployed)** | **94.40** | **94.51** | **94.34** | **94.38** |

Per-class results of the deployed model (computed from its confusion matrix, 1,804 test images):

| Class | Precision (%) | Recall (%) | F1 (%) | Test images |
|---|---|---|---|---|
| COVID-19 | 97.98 | 96.68 | 97.32 | 301 |
| Emphysema | 99.60 | 96.86 | 98.21 | 255 |
| Normal | 93.95 | 99.39 | 96.59 | 328 |
| Bacterial pneumonia | 87.10 | 90.00 | 88.52 | 300 |
| Viral pneumonia | 89.96 | 83.11 | 86.40 | 302 |
| Tuberculosis | 98.45 | 100.00 | 99.22 | 318 |

Most errors are confusions between bacterial and viral pneumonia (63 of the 101 misclassified test images), two classes with very similar radiographic appearance.

**Please read the limitations below before comparing these numbers with other work.**

## Limitations

- **Random split, no duplicate control.** The images were split at random (stratified 80/10/10, seed 42) without checking for near-identical images shared between the training and test sets. The scores above are therefore probably optimistic.
- **Augmented tuberculosis images.** A later public description of what appears to be the same source collection ([Mendeley Data, DOI 10.17632/4v8vm4rv3y.2](https://doi.org/10.17632/4v8vm4rv3y.2)) states that its tuberculosis class was expanded from about 700 original images by augmentation. Variants of one image can then fall into both the training and test sets, so the perfect tuberculosis recall (318 of 318) should be read with care.
- **Mixed sources.** The collection combines several public sources, so the model may partly learn source-specific image features (scanner, borders, text marks) rather than signs of disease.
- **No external validation and no explainability analysis** (for example Grad-CAM). Only the ResNet-101 was trained with the two-phase schedule.

A fair next step is to re-split the data with near-duplicate groups kept in a single split and report the scores again.

## Method

**Data.** A public six-class Kaggle collection of 18,036 chest X-rays: COVID-19 3,017; emphysema 2,550; normal 3,271; bacterial pneumonia 3,000; viral pneumonia 3,013; tuberculosis 3,185. Split into training, validation and test sets (80/10/10) by stratified random sampling with seed 42. The dataset is **not included** in this repository.

**Preprocessing and augmentation.** Images resized to 320×320 and normalised with ImageNet statistics. Training augmentation: RandomResizedCrop (scale 0.75 to 1.0), horizontal flip (p = 0.5), rotation (±10°), MixUp (α = 0.3) and CutMix (α = 1.0). Validation and test images only resized and normalised.

**Training setup (all models).** AdamW (learning rate 1e-4, weight decay 1e-4), cosine annealing, batch size 32, 30 epochs, cross-entropy with label smoothing 0.1, WeightedRandomSampler for class balance, and a two-layer head (512 units, ReLU, dropout 0.5). Trained on an NVIDIA T4 GPU (Google Colab) with PyTorch.

**Two-phase transfer learning (ResNet-101).**
1. Epochs 1 to 6: ImageNet-pretrained backbone frozen; only the new head trained (learning rate 1e-3).
2. From epoch 7: whole network fine-tuned, backbone learning rate 1e-4 and head learning rate 1e-3.

## Repository structure

```
LungAI/
├── CSV/                   Per-epoch training logs for all seven runs
├── Jupyter Notebooks/     Training and evaluation notebooks, one per model
├── Model Details/         Test metrics, confusion matrix, classification report,
│                          accuracy and loss curves for each model
├── Flask_API/
│   ├── app.py             Flask API that loads the trained model and returns predictions
│   ├── utils.py           Helper functions used by app.py
│   └── requirements.txt   Python dependencies
├── Interface/
│   ├── index.php          Web interface (upload and result page)
│   ├── css/
│   ├── js/
│   └── Images/
├── assets/                Screenshots used in this README
├── LICENSE
└── README.md
```

Not included: the dataset and the trained model weights (`.pth` files).

## Getting started

You need Python 3 and PHP with the curl extension enabled (PHP serves the web interface and forwards each upload to the Flask API).

**1. Clone the repository and install the API dependencies**

```bash
git clone https://github.com/Kashif-Mahmood007/LungAI.git
cd LungAI/Flask_API
python -m venv venv
# Windows: venv\Scripts\activate    macOS/Linux: source venv/bin/activate
pip install -r requirements.txt
```

**2. Add the model weights**

The trained weights (about 166 MB) are **not included** in this repository because of their size. Train the deployed model with the transfer learning ResNet-101 notebook in `Jupyter Notebooks/`, then save the checkpoint as `Flask_API/Chest_Disease_Classification_Model.pth`, the file name that `app.py` loads. To ask about the trained weights, contact me (see below).

**3. Start the API**

```bash
python app.py
```

The API runs at http://127.0.0.1:5000 and exposes `POST /predict/classification` (form field `image`), which returns the predicted class, a short description and the confidence.

**4. Start the web interface** (in a second terminal, while the API keeps running)

```bash
cd LungAI/Interface
php -S localhost:8000
```

Open http://localhost:8000, upload a chest X-ray (PNG, JPG or JPEG) and click **Analyse Lung Scan**.

![Upload page](assets/upload.png)

## Built with

Python, PyTorch and Flask. The full list of packages is in `requirements.txt`.

## Licence

Released under the [MIT Licence](LICENSE).

## Author

**Kashif Mahmood**, Research Assistant, Department of Software Engineering, University of Sargodha
Portfolio: https://kashif-mahmood007.github.io/Kashif-Mahmood-Portfolio/ · Email: kashifmahmood.scholar@gmail.com
