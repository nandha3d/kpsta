import 'package:flutter/material.dart';
import 'package:url_launcher/url_launcher.dart';

/// Launches WhatsApp with pre-filled share text (matching the KPSTA website share format).
Future<void> launchWhatsAppShare(
  BuildContext context, {
  required String text,
}) async {
  final cleaned = text.trim();
  if (cleaned.isEmpty) return;

  final waSendUri = Uri(
    scheme: 'https',
    host: 'api.whatsapp.com',
    path: '/send',
    queryParameters: {'text': cleaned},
  );
  final waMeUri = Uri(
    scheme: 'https',
    host: 'wa.me',
    path: '/',
    queryParameters: {'text': cleaned},
  );

  bool launched = false;
  try {
    launched = await launchUrl(waSendUri, mode: LaunchMode.externalApplication);
    if (!launched) {
      launched = await launchUrl(waMeUri, mode: LaunchMode.externalApplication);
    }
  } catch (_) {
    launched = false;
  }

  if (!launched && context.mounted) {
    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(
        content: Text('Could not open WhatsApp on this device.'),
      ),
    );
  }
}

/// Reusable WhatsApp green share button (circular badge or "Share on WhatsApp" pill).
class WhatsAppShareButton extends StatelessWidget {
  final String shareText;
  final bool isPill;
  final double circleSize;
  final String label;

  const WhatsAppShareButton({
    super.key,
    required this.shareText,
    this.isPill = false,
    this.circleSize = 34,
    this.label = 'Share on WhatsApp',
  });

  @override
  Widget build(BuildContext context) {
    if (isPill) {
      return Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () => launchWhatsAppShare(context, text: shareText),
          borderRadius: BorderRadius.circular(24),
          child: Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
            decoration: BoxDecoration(
              color: const Color(0xFF25D366),
              borderRadius: BorderRadius.circular(24),
              boxShadow: [
                BoxShadow(
                  color: const Color(0xFF25D366).withValues(alpha: 0.32),
                  blurRadius: 8,
                  offset: const Offset(0, 3),
                ),
              ],
            ),
            child: Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                const _WhatsAppLogoIcon(size: 18, color: Colors.white),
                const SizedBox(width: 8),
                Text(
                  label,
                  style: const TextStyle(
                    color: Colors.white,
                    fontWeight: FontWeight.w700,
                    fontSize: 13.5,
                  ),
                ),
              ],
            ),
          ),
        ),
      );
    }

    return Tooltip(
      message: 'Share on WhatsApp',
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () => launchWhatsAppShare(context, text: shareText),
          customBorder: const CircleBorder(),
          child: Container(
            width: circleSize,
            height: circleSize,
            decoration: BoxDecoration(
              color: const Color(0xFF25D366),
              shape: BoxShape.circle,
              boxShadow: [
                BoxShadow(
                  color: const Color(0xFF25D366).withValues(alpha: 0.3),
                  blurRadius: 6,
                  offset: const Offset(0, 2),
                ),
              ],
            ),
            child: Center(
              child: _WhatsAppLogoIcon(
                size: circleSize * 0.56,
                color: Colors.white,
              ),
            ),
          ),
        ),
      ),
    );
  }
}

class _WhatsAppLogoIcon extends StatelessWidget {
  final double size;
  final Color color;

  const _WhatsAppLogoIcon({required this.size, required this.color});

  @override
  Widget build(BuildContext context) {
    return CustomPaint(
      size: Size(size, size),
      painter: _WhatsAppGlyphPainter(color: color),
    );
  }
}

class _WhatsAppGlyphPainter extends CustomPainter {
  final Color color;

  const _WhatsAppGlyphPainter({required this.color});

  @override
  void paint(Canvas canvas, Size size) {
    final w = size.width;
    final h = size.height;

    final ringPaint = Paint()
      ..color = color
      ..style = PaintingStyle.stroke
      ..strokeWidth = w * 0.13
      ..strokeCap = StrokeCap.round
      ..strokeJoin = StrokeJoin.round;

    // Speech bubble outline + bottom-left tail
    final bubble = Path()
      ..addArc(
        Rect.fromCircle(center: Offset(w * 0.52, h * 0.48), radius: w * 0.38),
        2.45,
        5.55,
      )
      ..lineTo(w * 0.14, h * 0.88)
      ..close();
    canvas.drawPath(bubble, ringPaint);

    // Phone receiver handset inside bubble
    final handsetPaint = Paint()
      ..color = color
      ..style = PaintingStyle.stroke
      ..strokeWidth = w * 0.115
      ..strokeCap = StrokeCap.round;

    final handset = Path()
      ..moveTo(w * 0.39, h * 0.34)
      ..quadraticBezierTo(w * 0.35, h * 0.52, w * 0.62, h * 0.61);
    canvas.drawPath(handset, handsetPaint);
  }

  @override
  bool shouldRepaint(covariant _WhatsAppGlyphPainter oldDelegate) =>
      oldDelegate.color != color;
}
