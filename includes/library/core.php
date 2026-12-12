<?php
/**
 * Starter library: WordPress essentials.
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

$hintwise_block_theme = wp_is_block_theme();

$hintwise_guides = array();

$hintwise_guides[] = array(
	'id'      => 'core/welcome',
	'section' => 'start',
	'title'   => __( 'Welcome to your website', 'cedar-hintwise' ),
	'screens' => array( 'id:dashboard' ),
	'body'    =>
		Hintwise_Blocks::p( __( 'This guide explains how to look after <strong>{{site}}</strong> yourself: editing pages, publishing news, adding images and more. Every guide is written for this site, so the links take you straight to the right screen.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::h( __( 'Logging in', 'cedar-hintwise' ) )
		. Hintwise_Blocks::p( __( 'Bookmark the login page. It is your site address followed by <code>/wp-admin</code>. After logging in you land on the <strong>Dashboard</strong>, the start page of the admin area.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::h( __( 'Finding your way around', 'cedar-hintwise' ) )
		. Hintwise_Blocks::bullets(
			array(
				__( 'The <strong>menu on the left</strong> lists everything you can manage: Posts, Media, Pages and so on. Hover over an item to see its sub-pages.', 'cedar-hintwise' ),
				__( 'The <strong>black bar at the top</strong> switches between the admin area and the live website: click the site name to view the site.', 'cedar-hintwise' ),
				__( 'Look for the round <strong>?</strong> button in the corner of a screen. It opens the guides that belong to that screen.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::tip( __( 'You cannot break the site by looking around. Changes are only saved when you press a button such as Save, Update or Publish.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::h( __( 'Getting help', 'cedar-hintwise' ) )
		. Hintwise_Blocks::p( __( 'If something is not covered here, contact {{contact}}. Their details are on the Dashboard and at the bottom of every guide.', 'cedar-hintwise' ) ),
);

$hintwise_guides[] = array(
	'id'      => 'core/edit-page',
	'section' => 'content',
	'title'   => __( 'Edit a page', 'cedar-hintwise' ),
	'screens' => array( 'list:page', 'edit:page' ),
	'body'    =>
		Hintwise_Blocks::p( __( 'Pages hold the content that rarely changes, such as Home, About or Contact. Pages are built from <strong>blocks</strong>: every paragraph, heading, image or button is a block you can edit, move or remove.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::steps(
			array(
				/* translators: %s: link to the Pages screen */
				sprintf( __( 'Go to %s and click the title of the page you want to change.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'edit.php?post_type=page', __( 'Pages', 'cedar-hintwise' ) ) ),
				__( 'Click into any text and type, just like in a word processor.', 'cedar-hintwise' ),
				__( 'To add something new, click the <strong>+</strong> button (top left, or between two blocks) and choose a block such as Paragraph, Heading, Image or Button. You can also type <code>/</code> followed by the block name, e.g. <code>/image</code>.', 'cedar-hintwise' ),
				__( 'To move a block, select it and use the up and down arrows in the small toolbar above it. To remove it, open the three-dots menu in that toolbar and choose <strong>Delete</strong>.', 'cedar-hintwise' ),
				__( 'Click <strong>Save</strong> (top right). Changes go live straight away; use <strong>Preview</strong> first if you want to check them.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::tip( __( 'Made a mistake? Press Ctrl+Z (Cmd+Z on a Mac) to undo, or restore an earlier version as described in “Undo changes with revisions”.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::h( __( 'Settings in the sidebar', 'cedar-hintwise' ) )
		. Hintwise_Blocks::p( __( 'The panel on the right has two tabs. <strong>Page</strong> holds settings for the whole page: its web address (slug), featured image and parent page. <strong>Block</strong> shows the options of the block you selected, such as text size or colors. If the panel is hidden, click the square icon next to Save.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::warn( __( 'Some parts of a page, such as the header, footer or special layout sections, may be locked or shared across pages. If you cannot select something, it is managed elsewhere. Ask {{contact}} before changing it.', 'cedar-hintwise' ) ),
);

$hintwise_guides[] = array(
	'id'      => 'core/write-post',
	'section' => 'content',
	'title'   => __( 'Write and publish a news post', 'cedar-hintwise' ),
	'screens' => array( 'list:post', 'edit:post' ),
	'body'    =>
		Hintwise_Blocks::p( __( 'Posts are dated articles such as news, blog entries or announcements. The newest appear first on the blog or news page.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::steps(
			array(
				/* translators: %s: link to the new post screen */
				sprintf( __( 'Go to %s.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'post-new.php', __( 'Posts → Add New', 'cedar-hintwise' ) ) ),
				__( 'Type the title, then press Enter and start writing. Add images, headings and lists with the <strong>+</strong> button.', 'cedar-hintwise' ),
				__( 'In the sidebar on the right, under <strong>Post</strong>, choose one or more <strong>Categories</strong> and add a <strong>Featured image</strong>. The featured image is what appears on the news page and when the post is shared.', 'cedar-hintwise' ),
				__( 'Optional: write a short <strong>Excerpt</strong>. It is the summary shown in post lists.', 'cedar-hintwise' ),
				__( 'Click <strong>Publish</strong>, then <strong>Publish</strong> again to confirm.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::h( __( 'Publish later', 'cedar-hintwise' ) )
		. Hintwise_Blocks::p( __( 'To schedule a post, click the date next to <strong>Publish</strong> in the sidebar (it says “Immediately”), pick a date and time, then click <strong>Schedule</strong>. The post goes live on its own.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::h( __( 'Not finished yet?', 'cedar-hintwise' ) )
		. Hintwise_Blocks::p( __( 'Click <strong>Save draft</strong>. Drafts are private, and you can find them later under Posts, where they are marked “Draft”.', 'cedar-hintwise' ) ),
);

$hintwise_guides[] = array(
	'id'      => 'core/media',
	'section' => 'media',
	'title'   => __( 'Add images and files', 'cedar-hintwise' ),
	'screens' => array( 'id:upload', 'id:media' ),
	'body'    =>
		Hintwise_Blocks::p( __( 'Every image, PDF or video you upload is stored in the <strong>Media Library</strong> and can be used on any page.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::h( __( 'Upload', 'cedar-hintwise' ) )
		. Hintwise_Blocks::steps(
			array(
				/* translators: %s: link to the Media Library */
				sprintf( __( 'Go to %s, or add an Image block in the editor and click <strong>Upload</strong>.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'upload.php', __( 'Media → Library', 'cedar-hintwise' ) ) ),
				__( 'Drag files onto the page, or click <strong>Add New</strong> / <strong>Select Files</strong>.', 'cedar-hintwise' ),
				__( 'Click the uploaded image and fill in <strong>Alternative Text</strong>: a short description of what the image shows, e.g. “Our team at the 2025 open day”. Screen readers and search engines use it.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::h( __( 'Good habits', 'cedar-hintwise' ) )
		. Hintwise_Blocks::bullets(
			array(
				__( 'Photos straight from a phone or camera are often 5–10 MB. Resize them to about 2000 pixels wide before uploading so pages load quickly.', 'cedar-hintwise' ),
				__( 'Give files clear names before uploading (<code>summer-menu-2026.pdf</code> rather than <code>IMG_4821.pdf</code>).', 'cedar-hintwise' ),
				__( 'Only upload images you have the right to use.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::h( __( 'Replace a PDF or image', 'cedar-hintwise' ) )
		. Hintwise_Blocks::p( __( 'Upload the new file, then edit the page and point the link or Image block to the new file (click the block, then <strong>Replace</strong>). Deleting a file from the library breaks every page that still uses it.', 'cedar-hintwise' ) ),
);

if ( $hintwise_block_theme ) {
	$hintwise_guides[] = array(
		'id'      => 'core/menus',
		'section' => 'site',
		'title'   => __( 'Change the navigation menu', 'cedar-hintwise' ),
		'screens' => array( 'id:site-editor' ),
		'body'    =>
			Hintwise_Blocks::p( __( 'The menu at the top of the site is part of the site-wide design, which you edit in the <strong>Site Editor</strong>.', 'cedar-hintwise' ) )
			. Hintwise_Blocks::steps(
				array(
					/* translators: %s: link to the Site Editor navigation screen */
					sprintf( __( 'Go to %s.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'site-editor.php?p=%2Fnavigation', __( 'Appearance → Editor → Navigation', 'cedar-hintwise' ) ) ),
					__( 'Choose the menu, then click the pencil icon (<strong>Edit</strong>).', 'cedar-hintwise' ),
					__( 'To add a page, click the <strong>+</strong> button inside the menu, then choose <strong>Page Link</strong> and search for the page.', 'cedar-hintwise' ),
					__( 'Drag items to reorder them. To rename an item, click it and type. To remove one, select it and choose <strong>Remove</strong> from its three-dots menu.', 'cedar-hintwise' ),
					__( 'Click <strong>Save</strong>.', 'cedar-hintwise' ),
				)
			)
			. Hintwise_Blocks::warn( __( 'The Site Editor also changes headers, footers and templates used by every page. Stick to the menu unless you are sure, and ask {{contact}} if in doubt.', 'cedar-hintwise' ) ),
	);
} else {
	$hintwise_guides[] = array(
		'id'      => 'core/menus',
		'section' => 'site',
		'title'   => __( 'Change the navigation menu', 'cedar-hintwise' ),
		'screens' => array( 'id:nav-menus' ),
		'body'    =>
			Hintwise_Blocks::steps(
				array(
					/* translators: %s: link to Appearance → Menus */
					sprintf( __( 'Go to %s and choose the menu to edit from the drop-down at the top (if there is more than one).', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'nav-menus.php', __( 'Appearance → Menus', 'cedar-hintwise' ) ) ),
					__( 'To add a page, tick it in the <strong>Pages</strong> box on the left and click <strong>Add to Menu</strong>.', 'cedar-hintwise' ),
					__( 'Drag items up and down to reorder them. Drag an item slightly to the right to make it a sub-item of the one above.', 'cedar-hintwise' ),
					__( 'To rename or remove an item, click the small arrow on the right of the item.', 'cedar-hintwise' ),
					__( 'Click <strong>Save Menu</strong>.', 'cedar-hintwise' ),
				)
			)
			. Hintwise_Blocks::tip( __( 'New pages are not added to the menu automatically. Publish the page first, then add it here.', 'cedar-hintwise' ) ),
	);
}

$hintwise_guides[] = array(
	'id'      => 'core/revisions',
	'section' => 'content',
	'title'   => __( 'Undo changes with revisions', 'cedar-hintwise' ),
	'screens' => array( 'edit:page', 'edit:post' ),
	'body'    =>
		Hintwise_Blocks::p( __( 'Every time a page or post is saved, WordPress keeps a copy of the previous version. You can compare versions and bring back an old one at any time.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::steps(
			array(
				__( 'Open the page or post in the editor.', 'cedar-hintwise' ),
				__( 'In the sidebar, under <strong>Page</strong> or <strong>Post</strong>, click <strong>Revisions</strong> (it shows how many there are).', 'cedar-hintwise' ),
				__( 'Drag the slider to move between versions. Removed text is shown in red and added text in green.', 'cedar-hintwise' ),
				__( 'When you find the version you want, click <strong>Restore This Revision</strong>.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::tip( __( 'Restoring is safe: the version you replace is kept as a revision too, so you can always go back.', 'cedar-hintwise' ) ),
);

$hintwise_guides[] = array(
	'id'      => 'core/users',
	'section' => 'users',
	'title'   => __( 'Add a user and choose their role', 'cedar-hintwise' ),
	'screens' => array( 'id:users', 'id:user-new' ),
	'roles'   => array( 'administrator' ),
	'body'    =>
		Hintwise_Blocks::p( __( 'Give every person their own login instead of sharing one. That way you can see who changed what, and remove access when someone leaves.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::steps(
			array(
				/* translators: %s: link to the new user screen */
				sprintf( __( 'Go to %s.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'user-new.php', __( 'Users → Add New', 'cedar-hintwise' ) ) ),
				__( 'Enter a username and their email address. Leave <strong>Send User Notification</strong> ticked so they receive a link to set their own password.', 'cedar-hintwise' ),
				__( 'Choose a <strong>Role</strong> (see below) and click <strong>Add New User</strong>.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::h( __( 'Which role?', 'cedar-hintwise' ) )
		. Hintwise_Blocks::bullets(
			array(
				__( '<strong>Editor</strong> can write, edit and publish all pages and posts. This is the right choice for most staff.', 'cedar-hintwise' ),
				__( '<strong>Author</strong> can write and publish only their own posts.', 'cedar-hintwise' ),
				__( '<strong>Contributor</strong> can write posts, but someone else has to publish them.', 'cedar-hintwise' ),
				__( '<strong>Administrator</strong> can change everything, including plugins and users. Keep administrators to a minimum.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::p( __( 'To remove someone, hover over their name in the Users list and click <strong>Delete</strong>. WordPress asks who should take over their content, so nothing is lost.', 'cedar-hintwise' ) ),
);

$hintwise_guides[] = array(
	'id'      => 'core/profile',
	'section' => 'users',
	'title'   => __( 'Change your password and email', 'cedar-hintwise' ),
	'screens' => array( 'id:profile' ),
	'body'    =>
		Hintwise_Blocks::steps(
			array(
				/* translators: %s: link to the profile screen */
				sprintf( __( 'Go to %s.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'profile.php', __( 'your profile', 'cedar-hintwise' ) ) ),
				__( 'To change your email, edit <strong>Email</strong>. WordPress sends a confirmation link to the new address, and the change takes effect once you click it.', 'cedar-hintwise' ),
				__( 'To change your password, click <strong>Set New Password</strong>. Use the suggested strong password or type your own, then click <strong>Update Profile</strong>.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::tip( __( 'Use a password manager and a unique password for this site. If you ever think your password is known to someone else, change it and click <strong>Log Out Everywhere Else</strong> at the bottom of the profile page.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::p( __( 'Forgotten your password? On the login page click <strong>Lost your password?</strong> and a reset link is emailed to you.', 'cedar-hintwise' ) ),
);

$hintwise_guides[] = array(
	'id'      => 'core/comments',
	'section' => 'content',
	'title'   => __( 'Moderate comments', 'cedar-hintwise' ),
	'screens' => array( 'id:edit-comments' ),
	'body'    =>
		Hintwise_Blocks::p( __( 'New comments from visitors wait for approval before they appear on the site.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::steps(
			array(
				/* translators: %s: link to the comments screen */
				sprintf( __( 'Go to %s and click <strong>Pending</strong>.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'edit-comments.php', __( 'Comments', 'cedar-hintwise' ) ) ),
				__( 'Hover over a comment and choose <strong>Approve</strong>, <strong>Reply</strong>, <strong>Spam</strong> or <strong>Trash</strong>.', 'cedar-hintwise' ),
				__( 'To handle many at once, tick them, choose an action from <strong>Bulk actions</strong> and click <strong>Apply</strong>.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::tip( __( 'Marking junk as <strong>Spam</strong> (rather than deleting it) teaches the spam filter to catch similar comments.', 'cedar-hintwise' ) ),
);

$hintwise_guides[] = array(
	'id'      => 'core/dont-touch',
	'section' => 'care',
	'title'   => __( 'Before you change plugins, themes or settings', 'cedar-hintwise' ),
	'screens' => array( 'id:plugins', 'id:themes', 'id:update-core', 'id:options-general' ),
	'roles'   => array( 'administrator' ),
	'body'    =>
		Hintwise_Blocks::p( __( 'Plugins, the theme and the settings screens control how the whole site works. A wrong click here can take the site offline or break its design, so please check with {{contact}} first.', 'cedar-hintwise' ) )
		. Hintwise_Blocks::bullets(
			array(
				__( '<strong>Updates</strong>: ask before running updates yourself. Updates are tested and applied as part of looking after the site.', 'cedar-hintwise' ),
				__( '<strong>New plugins</strong>: each plugin adds code to the site. Ask before installing one. There may already be a way to do what you need.', 'cedar-hintwise' ),
				__( '<strong>Theme</strong>: switching or editing the theme changes the design of every page.', 'cedar-hintwise' ),
				__( '<strong>Settings → General</strong>: changing the WordPress Address or Site Address fields can lock everyone out.', 'cedar-hintwise' ),
			)
		)
		. Hintwise_Blocks::tip( __( 'Everyday work (pages, posts, media, menus) is safe to do yourself. The guides in this handbook cover it.', 'cedar-hintwise' ) ),
);

return $hintwise_guides;
