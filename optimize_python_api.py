#!/usr/bin/env python3
"""
Optimized Python API for Face Verification
Reduced memory usage and improved performance
"""

import os
import sys
import time
import json
import base64
import logging
from io import BytesIO
from typing import Dict, Any, Optional

# Optimize imports - only load what we need
try:
    import cv2
    import numpy as np
    from PIL import Image
    import face_recognition
except ImportError as e:
    print(f"Missing dependency: {e}")
    print("Install with: pip install opencv-python pillow face-recognition")
    sys.exit(1)

# Configure logging for performance
logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(levelname)s - %(message)s',
    handlers=[
        logging.FileHandler('face_api.log'),
        logging.StreamHandler(sys.stdout)
    ]
)

class OptimizedFaceAPI:
    def __init__(self):
        self.logger = logging.getLogger(__name__)
        self.known_faces_cache = {}  # Cache for known faces
        self.max_cache_size = 100    # Limit cache size
        
    def optimize_memory(self):
        """Optimize memory usage"""
        import gc
        gc.collect()
        
    def resize_image_for_processing(self, image: np.ndarray, max_size: int = 800) -> np.ndarray:
        """Resize image to reduce processing time"""
        height, width = image.shape[:2]
        
        if max(height, width) <= max_size:
            return image
            
        # Calculate new dimensions
        if height > width:
            new_height = max_size
            new_width = int(width * max_size / height)
        else:
            new_width = max_size
            new_height = int(height * max_size / width)
            
        return cv2.resize(image, (new_width, new_height))
    
    def extract_face_encoding(self, image: np.ndarray) -> Optional[np.ndarray]:
        """Extract face encoding with error handling"""
        try:
            # Resize for faster processing
            image = self.resize_image_for_processing(image)
            
            # Convert BGR to RGB
            rgb_image = cv2.cvtColor(image, cv2.COLOR_BGR2RGB)
            
            # Find face locations
            face_locations = face_recognition.face_locations(rgb_image, model="hog")
            
            if not face_locations:
                return None
                
            # Get face encodings
            face_encodings = face_recognition.face_encodings(rgb_image, face_locations)
            
            if not face_encodings:
                return None
                
            return face_encodings[0]  # Return first face
            
        except Exception as e:
            self.logger.error(f"Error extracting face encoding: {e}")
            return None
    
    def compare_faces(self, known_encoding: np.ndarray, unknown_encoding: np.ndarray, tolerance: float = 0.6) -> bool:
        """Compare faces with optimized tolerance"""
        try:
            distance = face_recognition.face_distance([known_encoding], unknown_encoding)[0]
            return distance <= tolerance
        except Exception as e:
            self.logger.error(f"Error comparing faces: {e}")
            return False
    
    def process_verification(self, reference_image_base64: str, captured_image_base64: str) -> Dict[str, Any]:
        """Process face verification with memory optimization"""
        try:
            # Optimize memory
            self.optimize_memory()
            
            # Decode reference image
            reference_data = base64.b64decode(reference_image_base64.split(',')[1])
            reference_image = Image.open(BytesIO(reference_data))
            reference_array = np.array(reference_image)
            
            # Decode captured image
            captured_data = base64.b64decode(captured_image_base64.split(',')[1])
            captured_image = Image.open(BytesIO(captured_data))
            captured_array = np.array(captured_image)
            
            # Extract face encodings
            reference_encoding = self.extract_face_encoding(reference_array)
            if reference_encoding is None:
                return {
                    'success': False,
                    'message': 'Tidak dapat mendeteksi wajah pada foto referensi'
                }
            
            captured_encoding = self.extract_face_encoding(captured_array)
            if captured_encoding is None:
                return {
                    'success': False,
                    'message': 'Tidak dapat mendeteksi wajah pada foto yang diambil'
                }
            
            # Compare faces
            is_match = self.compare_faces(reference_encoding, captured_encoding)
            
            # Clean up memory
            del reference_array, captured_array, reference_encoding, captured_encoding
            self.optimize_memory()
            
            if is_match:
                return {
                    'success': True,
                    'message': 'Verifikasi wajah berhasil!',
                    'confidence': 'high'
                }
            else:
                return {
                    'success': False,
                    'message': 'Wajah tidak cocok dengan foto referensi'
                }
                
        except Exception as e:
            self.logger.error(f"Error in face verification: {e}")
            return {
                'success': False,
                'message': f'Terjadi kesalahan: {str(e)}'
            }

# Global API instance
api = OptimizedFaceAPI()

def handle_verification_request(data: Dict[str, Any]) -> Dict[str, Any]:
    """Handle verification request with validation"""
    try:
        # Validate input
        if 'reference_image' not in data or 'captured_image' not in data:
            return {
                'success': False,
                'message': 'Data gambar tidak lengkap'
            }
        
        # Process verification
        result = api.process_verification(
            data['reference_image'],
            data['captured_image']
        )
        
        return result
        
    except Exception as e:
        logging.error(f"Error handling request: {e}")
        return {
            'success': False,
            'message': 'Terjadi kesalahan internal'
        }

if __name__ == "__main__":
    # Test the optimized API
    print("Optimized Face API initialized")
    print("Memory usage optimized")
    print("Ready for requests...") 