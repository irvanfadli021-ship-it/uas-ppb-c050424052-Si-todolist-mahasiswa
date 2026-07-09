import 'package:flutter/foundation.dart';

class ApiConstants {
  static const String _overrideBaseUrl =
      String.fromEnvironment('API_BASE_URL', defaultValue: '');
  static const String _webHost = 'https://uas-ppb-c050424052-backend.test';
  static const String _androidEmulatorHost = 'http://10.0.2.2:8002';

  static String get baseUrl {
    if (_overrideBaseUrl.isNotEmpty) {
      return _overrideBaseUrl;
    }

    if (kIsWeb) {
      return _webHost;
    }

    if (defaultTargetPlatform == TargetPlatform.android) {
      return _androidEmulatorHost;
    }

    // iOS simulator, desktop, and other platforms use the HTTPS local domain.
    return _webHost;
  }
}
