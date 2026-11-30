<?php
// Services/GoogleAuthService.php - SIMPLE CURL VERSION
namespace Services;

class GoogleAuthService {
    private $clientId;
    private $clientSecret;
    private $redirectUri;
    
    public function __construct() {
        $this->clientId = $_ENV['GOOGLE_CLIENT_ID'] ?? '';
        $this->clientSecret = $_ENV['GOOGLE_CLIENT_SECRET'] ?? '';
        $this->redirectUri = $_ENV['GOOGLE_REDIRECT_URI'] ?? '';
        
        if (empty($this->clientId) || empty($this->clientSecret)) {
            throw new \Exception('Google OAuth not configured');
        }
    }
    
    /**
     * Get Google login URL
     */
    public function getAuthUrl() {
        $params = [
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => 'email profile',
            'access_type' => 'online',
        ];
        
        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }
    
    /**
     * Authenticate user with code
     */
    public function authenticate($code) {
        try {
            // Exchange code for access token
            $tokenData = $this->getAccessToken($code);
            
            if (!$tokenData || isset($tokenData['error'])) {
                return [
                    'success' => false,
                    'message' => $tokenData['error_description'] ?? 'Failed to get access token'
                ];
            }
            
            // Get user info
            $userInfo = $this->getUserInfo($tokenData['access_token']);
            
            if (!$userInfo || isset($userInfo['error'])) {
                return [
                    'success' => false,
                    'message' => 'Failed to get user info'
                ];
            }
            
            return [
                'success' => true,
                'data' => [
                    'google_id' => $userInfo['id'],
                    'email' => $userInfo['email'],
                    'name' => $userInfo['name'],
                    'picture' => $userInfo['picture'] ?? null
                ]
            ];
            
        } catch (\Exception $e) {
            error_log("Google Auth Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Authentication error: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get access token from Google
     */
    private function getAccessToken($code) {
        $url = 'https://oauth2.googleapis.com/token';
        
        $data = [
            'code' => $code,
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri' => $this->redirectUri,
            'grant_type' => 'authorization_code'
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For localhost
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            error_log("cURL Error: " . $error);
            return null;
        }
        
        return json_decode($response, true);
    }
    
    /**
     * Get user info from Google
     */
    private function getUserInfo($accessToken) {
        $url = 'https://www.googleapis.com/oauth2/v2/userinfo';
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            error_log("cURL Error: " . $error);
            return null;
        }
        
        return json_decode($response, true);
    }
}