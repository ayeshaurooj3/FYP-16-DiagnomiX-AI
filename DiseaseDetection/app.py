from flask import Flask, flash, request, redirect, url_for, render_template
import urllib.request
import os
from werkzeug.utils import secure_filename
import cv2
import pickle 
import imutils
import sklearn
from keras.models import load_model
import joblib
import numpy as np
from keras.applications.vgg16 import preprocess_input

# Loading Models
covid_model = load_model('models/covid.h5')
braintumor_model = load_model('models/braintumor.h5')
alzheimer_model = load_model('models/alzheimer_model.h5')
pneumonia_model = load_model('models/pneumonia_model.h5')

# Configuring Flask
UPLOAD_FOLDER = 'static/uploads'
ALLOWED_EXTENSIONS = set(['png', 'jpg', 'jpeg'])

app = Flask(__name__)
app.config['SEND_FILE_MAX_AGE_DEFAULT'] = 0
app.config['UPLOAD_FOLDER'] = UPLOAD_FOLDER
app.secret_key = "secret key"

def allowed_file(filename):
    return '.' in filename and filename.rsplit('.', 1)[1].lower() in ALLOWED_EXTENSIONS

############################################# VALIDATION FUNCTION ################################################

def is_likely_mri(img):
    """
    Checks if the image matches basic MRI characteristics:
    1. Mostly dark/black background (Low mean pixel intensity).
    2. Not purely white or very bright (like a document).
    """
    try:
        # Convert to grayscale
        gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
        
        # Calculate average brightness (0 is black, 255 is white)
        mean_brightness = np.mean(gray)
        
        # MRI scans typically have a mean brightness between 20 and 100 due to the black background.
        # Documents usually have a mean brightness > 150 (white paper).
        if mean_brightness > 130: 
            return False, "Image is too bright. It appears to be a document or non-MRI image."
        
        if mean_brightness < 5:
            return False, "Image is too dark/black."
            
        return True, "Valid"
    except Exception as e:
        return False, "Could not analyze image properties."

############################################# BRAIN TUMOR FUNCTIONS ################################################

def preprocess_imgs(set_name, img_size):
    """
    Resize and apply VGG-15 preprocessing
    """
    set_new = []
    for img in set_name:
        img = cv2.resize(img,dsize=img_size,interpolation=cv2.INTER_CUBIC)
        set_new.append(preprocess_input(img))
    return np.array(set_new)

def crop_imgs(set_name, add_pixels_value=0):
    """
    Finds the extreme points on the image and crops the rectangular out of them
    """
    set_new = []
    for img in set_name:
        gray = cv2.cvtColor(img, cv2.COLOR_RGB2GRAY)
        gray = cv2.GaussianBlur(gray, (5, 5), 0)

        # threshold the image, then perform a series of erosions +
        # dilations to remove any small regions of noise
        thresh = cv2.threshold(gray, 45, 255, cv2.THRESH_BINARY)[1]
        thresh = cv2.erode(thresh, None, iterations=2)
        thresh = cv2.dilate(thresh, None, iterations=2)

        # find contours in thresholded image, then grab the largest one
        cnts = cv2.findContours(
            thresh.copy(), cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
        cnts = imutils.grab_contours(cnts)
        
        # If no contours found (e.g. blank image), just return original
        if not cnts:
            set_new.append(img)
            continue

        c = max(cnts, key=cv2.contourArea)

        # find the extreme points
        extLeft = tuple(c[c[:, :, 0].argmin()][0])
        extRight = tuple(c[c[:, :, 0].argmax()][0])
        extTop = tuple(c[c[:, :, 1].argmin()][0])
        extBot = tuple(c[c[:, :, 1].argmax()][0])

        ADD_PIXELS = add_pixels_value
        new_img = img[extTop[1]-ADD_PIXELS:extBot[1]+ADD_PIXELS,
                      extLeft[0]-ADD_PIXELS:extRight[0]+ADD_PIXELS].copy()
        set_new.append(new_img)

    return np.array(set_new)

########################### Routing Functions ########################################

@app.route('/')
def home():
    return render_template('homepage.html')


@app.route('/covid')
def covid():
    return render_template('covid.html')


@app.route('/braintumor')
def brain_tumor():
    return render_template('braintumor.html')


@app.route('/alzheimer')
def alzheimer():
    return render_template('alzheimer.html')


@app.route('/pneumonia')
def pneumonia():
    return render_template('pneumonia.html')



########################### Result Functions ########################################


@app.route('/resultc', methods=['POST'])
def resultc():
    if request.method == 'POST':
        firstname = request.form['firstname']
        lastname = request.form['lastname']
        email = request.form['email']
        phone = request.form['phone']
        gender = request.form['gender']
        age = request.form['age']
        file = request.files['file']
        
        if file and allowed_file(file.filename):
            filename = secure_filename(file.filename)
            file_path = os.path.join(app.config['UPLOAD_FOLDER'], filename)
            file.save(file_path)
            
            # --- STEP 1: LOAD IMAGE ---
            img = cv2.imread(file_path)
            
            # --- STEP 2: CHECK IF VALID IMAGE ---
            if img is None:
                flash('The file is corrupted or not a valid image.')
                return redirect(url_for('covid'))

            # --- STEP 3: MRI/X-RAY VALIDATION CHECK ---
            # NOTE: We reuse is_likely_mri here as X-rays also share similar dark background properties
            is_valid_med_img, error_msg = is_likely_mri(img)
            if not is_valid_med_img:
                print(f"Validation Failed: {error_msg}")
                flash(f'Invalid Image: {error_msg} Please upload a proper Chest X-ray.')
                return redirect(url_for('covid'))

            # --- STEP 4: PREDICTION ---
            try:
                img = cv2.resize(img, (224, 224))
                img = img.reshape(1, 224, 224, 3)
                img = img/255.0
                
                pred = covid_model.predict(img)
                if pred < 0.5:
                    pred = 0
                else:
                    pred = 1
                    
                return render_template('resultc.html', filename=filename, fn=firstname, ln=lastname, age=age, r=pred, gender=gender)
                
            except Exception as e:
                print(f"Error during prediction: {e}")
                flash('An error occurred during image processing. Please try a clearer X-ray image.')
                return redirect(url_for('covid'))

        else:
            flash('Allowed image types are - png, jpg, jpeg')
            return redirect(url_for('covid'))

@app.route('/resultbt', methods=['POST'])
def resultbt():
    if request.method == 'POST':
        firstname = request.form['firstname']
        lastname = request.form['lastname']
        email = request.form['email']
        phone = request.form['phone']
        gender = request.form['gender']
        age = request.form['age']
        file = request.files['file']

        if file and allowed_file(file.filename):
            filename = secure_filename(file.filename)
            file_path = os.path.join(app.config['UPLOAD_FOLDER'], filename)
            file.save(file_path)

            # --- STEP 1: LOAD IMAGE ---
            img = cv2.imread(file_path)
            
            # --- STEP 2: CHECK IF VALID IMAGE FILE ---
            if img is None:
                flash('The file is corrupted or not a valid image.')
                return redirect(url_for('brain_tumor')) # Fix: Redirect to form

            # --- STEP 3: MRI VALIDATION CHECK ---
            is_mri, error_msg = is_likely_mri(img)
            if not is_mri:
                print(f"Validation Failed: {error_msg}")
                flash(f'Invalid Image: {error_msg} Please upload a proper Brain MRI scan.')
                return redirect(url_for('brain_tumor')) # Fix: Redirect to form

            # --- STEP 4: PREDICTION ---
            try:
                img_cropped = crop_imgs([img])
                img_final = img_cropped.reshape(img_cropped.shape[1:])
                img_final = preprocess_imgs([img_final], (224, 224))
                
                pred = braintumor_model.predict(img_final)
                if pred < 0.5:
                    pred = 0
                else:
                    pred = 1
                
                return render_template('resultbt.html', filename=filename, fn=firstname, ln=lastname, age=age, r=pred, gender=gender)
            
            except Exception as e:
                print(f"Error during prediction: {e}")
                flash('An error occurred during image processing. Please try a clearer MRI image.')
                return redirect(url_for('brain_tumor')) # Fix: Redirect to form

        else:
            flash('Invalid file type! Allowed types are: .png, .jpg, .jpeg')
            return redirect(url_for('brain_tumor')) # Fix: Redirect to form
        
@app.route('/resulta', methods=['GET', 'POST'])
def resulta():
    if request.method == 'POST':
        firstname = request.form['firstname']
        lastname = request.form['lastname']
        email = request.form['email']
        phone = request.form['phone']
        gender = request.form['gender']
        age = request.form['age']
        file = request.files['file']
        
        if file and allowed_file(file.filename):
            filename = secure_filename(file.filename)
            file_path = os.path.join(app.config['UPLOAD_FOLDER'], filename)
            file.save(file_path)
            
            # --- STEP 1: LOAD IMAGE ---
            img = cv2.imread(file_path)
            
            # --- STEP 2: CHECK IF VALID IMAGE ---
            if img is None:
                flash('The file is corrupted or not a valid image.')
                return redirect(url_for('alzheimer'))

            # --- STEP 3: MRI VALIDATION CHECK ---
            is_mri, error_msg = is_likely_mri(img)
            if not is_mri:
                print(f"Validation Failed: {error_msg}")
                flash(f'Invalid Image: {error_msg} Please upload a proper Brain MRI scan.')
                return redirect(url_for('alzheimer'))
            
            # --- STEP 4: PREDICTION ---
            try:
                # Alzheimer model requires 176x176 input
                img = cv2.resize(img, (176, 176))
                img = img.reshape(1, 176, 176, 3)
                img = img/255.0
                
                # Get Prediction (Returns 0, 1, 2, or 3)
                pred_raw = alzheimer_model.predict(img)
                pred_index = pred_raw[0].argmax()
                
                # DIRECT PASS: No mapping needed.
                # 0=Mild, 1=Moderate, 2=Non, 3=Very Mild

                return render_template('resulta.html', 
                                     filename=filename, 
                                     fn=firstname, 
                                     ln=lastname, 
                                     age=age, 
                                     r=pred_index, 
                                     gender=gender)
                
            except Exception as e:
                print(f"Error during prediction: {e}")
                flash('An error occurred during image processing. Please try a clearer MRI image.')
                return redirect(url_for('alzheimer'))

        else:
            flash('Allowed image types are - png, jpg, jpeg')
            return redirect(url_for('alzheimer'))
            
    return redirect(url_for('alzheimer'))

@app.route('/resultp', methods=['POST'])
def resultp():
    if request.method == 'POST':
        firstname = request.form['firstname']
        lastname = request.form['lastname']
        email = request.form['email']
        phone = request.form['phone']
        gender = request.form['gender']
        age = request.form['age']
        file = request.files['file']
        
        if file and allowed_file(file.filename):
            filename = secure_filename(file.filename)
            file_path = os.path.join(app.config['UPLOAD_FOLDER'], filename)
            file.save(file_path)
            
            # --- STEP 1: LOAD IMAGE ---
            img = cv2.imread(file_path)
            
            # --- STEP 2: CHECK IF VALID IMAGE ---
            if img is None:
                flash('The file is corrupted or not a valid image.')
                return redirect(url_for('pneumonia'))

            # --- STEP 3: MRI/X-RAY VALIDATION CHECK ---
            is_valid_med_img, error_msg = is_likely_mri(img)
            if not is_valid_med_img:
                print(f"Validation Failed: {error_msg}")
                flash(f'Invalid Image: {error_msg} Please upload a proper Chest X-ray.')
                return redirect(url_for('pneumonia'))

            # --- STEP 4: PREDICTION ---
            try:
                img = cv2.resize(img, (150, 150))
                img = img.reshape(1, 150, 150, 3)
                img = img/255.0
                
                pred = pneumonia_model.predict(img)
                if pred < 0.5:
                    pred = 0
                else:
                    pred = 1
                return render_template('resultp.html', filename=filename, fn=firstname, ln=lastname, age=age, r=pred, gender=gender)

            except Exception as e:
                print(f"Error during prediction: {e}")
                flash('An error occurred during image processing. Please try a clearer X-ray image.')
                return redirect(url_for('pneumonia'))

        else:
            flash('Allowed image types are - png, jpg, jpeg')
            return redirect(url_for('pneumonia'))
        
@app.after_request
def add_header(response):
    """
    Add headers to both force latest IE rendering engine or Chrome Frame,
    and also to cache the rendered page for 10 minutes.
    """
    response.headers['X-UA-Compatible'] = 'IE=Edge,chrome=1'
    response.headers['Cache-Control'] = 'public, max-age=0'
    return response


if __name__ == '__main__':
    app.run(debug=True)