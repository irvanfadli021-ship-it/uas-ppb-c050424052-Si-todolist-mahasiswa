import 'package:flutter/material.dart';

class AppTheme {
  static ThemeData get darkTheme {
    final ColorScheme colorScheme = const ColorScheme(
      brightness: Brightness.dark,
      primary: Color(0xFF6366F1),
      onPrimary: Color(0xFFF8FAFC),
      secondary: Color(0xFFA855F7),
      onSecondary: Color(0xFFFFFFFF),
      background: Color(0xFF0B0F19),
      onBackground: Color(0xFFE5E7EB),
      surface: Color(0xFF131A2A),
      onSurface: Color(0xFFE5E7EB),
      error: Color(0xFFEF4444),
      onError: Color(0xFFFFFFFF),
      surfaceVariant: Color(0xFF1B2438),
      outline: Color(0xFF475569),
      shadow: Colors.black,
      inverseSurface: Color(0xFF1F2937),
      inversePrimary: Color(0xFFD8B4FE),
      tertiary: Color(0xFF22D3EE),
      onTertiary: Color(0xFF000000),
    );

    return ThemeData.dark().copyWith(
      colorScheme: colorScheme,
      scaffoldBackgroundColor: colorScheme.background,
      appBarTheme: AppBarTheme(
        backgroundColor: colorScheme.surface,
        foregroundColor: colorScheme.onSurface,
        elevation: 0,
      ),
      cardColor: colorScheme.surface,
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: colorScheme.primary,
          foregroundColor: colorScheme.onPrimary,
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: const Color(0xFF1B2438),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: BorderSide.none,
        ),
      ),
    );
  }
}
