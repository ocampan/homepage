require "minitest/autorun"
require "nokogiri"
require "json"
require "uri"
require "yaml"
require "date"
require "pathname"

class SiteTest < Minitest::Test
  ROOT = File.expand_path("..", __dir__)
  DESTINATION = File.expand_path(ENV.fetch("SITE_DESTINATION", "_site"), ROOT)
  BASEURL = ENV.fetch("SITE_BASEURL", "")
  CONFIG = YAML.safe_load_file(File.join(ROOT, "_config.yml"))

  def html(name)
    Nokogiri::HTML5(File.read(File.join(DESTINATION, name)))
  end

  def test_only_intended_static_files_are_published
    expected = %w[404.html assets/css/main.css assets/images/mark.svg index.html robots.txt sitemap.xml]
    actual = Dir.glob(File.join(DESTINATION, "**", "*"), File::FNM_DOTMATCH)
      .select { |path| File.file?(path) }
      .map { |path| Pathname.new(path).relative_path_from(Pathname.new(DESTINATION)).to_s }
    assert_equal expected.sort, actual.sort, "Publish only the isolated Jekyll source, never legacy PHP or repository files"
  end

  def test_homepage_structure_and_contact
    page = html("index.html")
    assert_empty page.errors, "Homepage should be valid HTML"
    assert_equal CONFIG.fetch("lang"), page.at_css("html")["lang"]
    assert_equal 1, page.css("h1").size
    assert_equal 1, page.css("main").size
    assert_equal "-1", page.at_css("main")["tabindex"], "The skip link must move keyboard focus to main"
    assert_equal CONFIG.fetch("title"), page.at_css("title").text
    assert page.at_css('a[href="#main"]'), "Provide a skip link"
    assert page.at_css('nav[aria-label]'), "Label navigation"
    assert page.at_css('a[href="mailto:hello@ocampan.com"]'), "Keep email contact available without JavaScript"
    assert_empty page.css("form, iframe, script[src]"), "No forms, tracking, or external runtime dependencies"
    headings = page.css("h1, h2, h3").map { |node| node.name[1].to_i }
    headings.each_cons(2) { |previous, current| assert_operator current, :<=, previous + 1 }
    ids = page.css("[id]").map { |node| node["id"] }
    assert_equal ids.uniq, ids, "IDs must be unique"
  end

  def test_local_links_assets_and_fragments
    %w[index.html 404.html].each do |filename|
      page = html(filename)
      page.css("[href], [src]").each do |node|
        link = node["href"] || node["src"]
        uri = URI.parse(link)
        next if uri.scheme || uri.host

        path = uri.path
        if path.empty?
          target = File.join(DESTINATION, filename)
        else
          assert path.start_with?("#{BASEURL}/"), "Link #{link} must respect baseurl #{BASEURL.inspect}"
          relative = path.delete_prefix(BASEURL).delete_prefix("/")
          target = File.join(DESTINATION, relative)
          target = File.join(target, "index.html") if File.directory?(target)
        end
        assert File.file?(target), "Missing local target for #{link} in #{filename}"
        next unless uri.fragment

        target_page = Nokogiri::HTML5(File.read(target))
        assert target_page.css("[id]").any? { |element| element["id"] == uri.fragment },
          "Missing fragment #{link} in #{filename}"
      end
    end
  end

  def test_metadata_and_discovery
    page = html("index.html")
    canonical = "#{CONFIG.fetch('url')}#{BASEURL}/"
    assert_equal canonical, page.at_css('link[rel="canonical"]')["href"]
    assert_equal canonical, page.at_css('meta[property="og:url"]')["content"]
    assert_equal CONFIG.fetch("description"), page.at_css('meta[name="description"]')["content"]
    organization = JSON.parse(page.at_css('script[type="application/ld+json"]').text)
    assert_equal "Organization", organization.fetch("@type")
    assert_equal CONFIG.fetch("legal_name"), organization.fetch("name")
    assert_equal CONFIG.fetch("email"), organization.fetch("email")
    assert_equal canonical, organization.fetch("url")
    sitemap = Nokogiri::XML(File.read(File.join(DESTINATION, "sitemap.xml"))) { |config| config.strict }
    assert_equal [canonical], sitemap.xpath("//*[local-name()='loc']").map(&:text)
    assert_includes File.read(File.join(DESTINATION, "robots.txt")), "Sitemap: #{CONFIG.fetch('url')}#{BASEURL}/sitemap.xml"
    assert_includes page.at_css("footer").text, Date.today.year.to_s
  end

  def test_not_found_page
    page = html("404.html")
    assert_empty page.errors
    assert_equal "noindex", page.at_css('meta[name="robots"]')["content"]
    assert page.at_css("h1")
    assert page.at_css("main a.button")
  end

  def test_css_and_markup_stay_lightweight
    assert_operator File.size(File.join(DESTINATION, "assets/css/main.css")), :<, 20_000
    assert_operator File.size(File.join(DESTINATION, "index.html")), :<, 20_000
    css = File.read(File.join(DESTINATION, "assets/css/main.css"))
    assert_includes css, "prefers-reduced-motion"
    assert_includes css, ":focus-visible"
    refute_match(/@import|https?:\/\//, css, "Styles must not request third-party assets")
  end

  def test_deployment_is_restricted_to_main
    workflow = YAML.safe_load_file(File.join(ROOT, ".github/workflows/pages.yml"))
    triggers = workflow.fetch("on", workflow[true])
    assert_equal ["main"], triggers.fetch("push").fetch("branches")
    assert_equal ["main"], triggers.fetch("pull_request").fetch("branches")
    assert triggers.key?("workflow_dispatch")
    assert_equal({ "contents" => "read" }, workflow.fetch("permissions"))

    guard = "github.event_name != 'pull_request' && github.ref == 'refs/heads/main'"
    jobs = workflow.fetch("jobs")
    upload = jobs.fetch("build").fetch("steps").find { |step| step["uses"] == "actions/upload-pages-artifact@v4" }
    refute_nil upload
    assert_equal guard, upload.fetch("if")
    assert_equal "_site", upload.fetch("with").fetch("path")
    deploy = jobs.fetch("deploy")
    assert_equal guard, deploy.fetch("if")
    assert_equal "build", deploy.fetch("needs")
    assert_equal "github-pages", deploy.fetch("environment").fetch("name")
    assert_equal({ "pages" => "write", "id-token" => "write" }, deploy.fetch("permissions"))
  end
end
